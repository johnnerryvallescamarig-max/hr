<?php
session_start();
require_once __DIR__ . '/admin/db.php';

$applicantCount = $pdo->query("SELECT COUNT(*) FROM applicants")->fetchColumn();
$employeeCount = $pdo->query("SELECT COUNT(*) FROM onboarding")->fetchColumn();
$performanceAvg = $pdo->query("SELECT AVG(score) FROM performance_reviews")->fetchColumn();
$newHires = $pdo->query("SELECT COUNT(*) FROM onboarding WHERE status = 'Completed'")->fetchColumn();

$recentApplicants = $pdo->query("SELECT name, email, position, created_at FROM applicants ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>
<html>
<head>
    <title>HR1 Dashboard</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', Arial, sans-serif; background: #f5f6fa; }
        .sidebar { position: fixed; left: 0; top: 0; width: 220px; height: 100vh; background: #222e3c; color: #fff; padding-top: 30px; box-shadow: 2px 0 8px #eaeaea; }
        .sidebar h2 { margin: 0 0 30px 0; text-align: center; font-size: 1.3em; letter-spacing: 1px; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar li { margin: 18px 0; }
        .sidebar a { color: #fff; text-decoration: none; font-size: 1.1em; padding: 10px 30px; display: block; border-radius: 4px; transition: background 0.2s; }
        .sidebar a:hover { background: #31415a; }
        .topbar { margin-left: 220px; height: 60px; background: #fff; box-shadow: 0 2px 8px #eaeaea; display: flex; align-items: center; justify-content: space-between; padding: 0 40px; }
        .topbar .search { flex: 1; }
        .topbar input[type=text] { width: 300px; padding: 8px; border-radius: 4px; border: 1px solid #ccc; }
        .topbar .user { color: #222e3c; font-weight: bold; }
        .dashboard { margin-left: 220px; padding: 40px 40px 0 40px; }
        .widgets { display: flex; gap: 30px; margin-bottom: 40px; }
        .widget { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #eaeaea; padding: 24px; flex: 1; min-width: 180px; }
        .widget-title { font-size: 1.1em; color: #888; margin-bottom: 10px; }
        .widget-value { font-size: 2em; color: #222e3c; font-weight: bold; }
        .charts { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px #eaeaea; padding: 24px; margin-bottom: 40px; }
        .section-title { font-size: 1.2em; color: #222e3c; margin-bottom: 18px; }
        .table { width: 100%; border-collapse: collapse; background: #fff; margin-bottom: 40px; }
        .table th, .table td { padding: 12px 8px; border-bottom: 1px solid #eee; text-align: left; }
        .table th { background: #f5f6fa; color: #222e3c; }
        .table tr:hover { background: #f0f4fa; }
        @media (max-width: 900px) {
            .dashboard, .topbar { margin-left: 0; padding: 10px; }
            .sidebar { position: static; width: 100%; height: auto; }
            .widgets { flex-direction: column; gap: 10px; }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>HR1 System</h2>
        <ul>
            <li><a href="admin/applicantManagement/applicantManagement.php">Applicant Management</a></li>
            <li><a href="admin/recruitmentManagement/recruitmentManagement.php">Recruitment Management</a></li>
            <li><a href="admin/newHireOnboarding.php">New Hire Onboarding</a></li>
            <li><a href="admin/performanceManagement.php">Performance Management</a></li>
            <li><a href="admin/socialRecognition.php">Social Recognition</a></li>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <li><a href="admin/userManagement.php">User Management</a></li>
            <?php endif; ?>
        </ul>
    </div>
    <div class="topbar">
        <div class="search">
            <input type="text" placeholder="Search anything...">
        </div>
        <div class="user">
            <?php if (!isset($_SESSION['user'])): ?>
                <a href="login.php" style="color:#222e3c;text-decoration:underline;">Login</a>
            <?php else: ?>
                Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?> (<?php echo $_SESSION['role']; ?>) | <a href="logout.php" style="color:#222e3c;text-decoration:underline;">Logout</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="dashboard">
        <div class="widgets">
            <div class="widget">
                <div class="widget-title">Applicants</div>
                <div class="widget-value"><?php echo $applicantCount; ?></div>
                <div style="color:#888;font-size:0.95em;">Recent: <?php echo isset($recentApplicants[0]['name']) ? $recentApplicants[0]['name'] : 'None'; ?></div>
            </div>
            <div class="widget">
                <div class="widget-title">Total Employees</div>
                <div class="widget-value"><?php echo $employeeCount; ?></div>
                <div style="color:#888;font-size:0.95em;">New Hires: <?php echo $newHires; ?></div>
            </div>
            
        <div class="charts">
            <div class="section-title">Performance Chart</div>
            <canvas id="performanceChart" width="600" height="200"></canvas>
        </div>
        <div class="section-title">Recent Applicants</div>
        <table class="table">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Position</th>
                <th>Applied</th>
            </tr>
            <?php foreach ($recentApplicants as $app): ?>
            <tr>
                <td><?php echo htmlspecialchars($app['name']); ?></td>
                <td><?php echo htmlspecialchars($app['email']); ?></td>
                <td><?php echo htmlspecialchars($app['position']); ?></td>
                <td><?php echo htmlspecialchars($app['created_at']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('performanceChart').getContext('2d');
    const performanceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Performance',
                data: [80, 85, 90, 95, 92, 98],
                borderColor: '#0074D9',
                backgroundColor: 'rgba(0,116,217,0.1)',
                fill: true,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
    </script>
</body>
</html>