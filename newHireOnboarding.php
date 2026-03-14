<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit();
}
require_once 'db.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM onboarding WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: newHireOnboarding.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_employee'])) {
    $name = $_POST['employee_name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $department = $_POST['department'];
    $start_date = $_POST['start_date'];
    $notes = $_POST['notes'];

    $stmt = $pdo->prepare("INSERT INTO onboarding (employee_name, email, position, department, start_date, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $email, $position, $department, $start_date, $notes]);
    $onboarding_id = $pdo->lastInsertId();

    if (!empty($_FILES['documents']['name'][0])) {
        $targetDir = "uploads/onboarding/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        foreach ($_FILES['documents']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['documents']['error'][$key] === 0) {
                $filename = time() . '_' . basename($_FILES['documents']['name'][$key]);
                $filepath = $targetDir . $filename;
                if (move_uploaded_file($tmp_name, $filepath)) {
                    $stmt = $pdo->prepare("INSERT INTO onboarding_documents (onboarding_id, filename, file_path) VALUES (?, ?, ?)");
                    $stmt->execute([$onboarding_id, $_FILES['documents']['name'][$key], 'admin/uploads/onboarding/' . $filename]);
                }
            }
        }
    }
    header('Location: newHireOnboarding.php');
    exit();
}

$onboardings = $pdo->query("SELECT * FROM onboarding ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Hire Onboarding</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f5f6fa; margin: 20px; }
        .container { max-width: 1200px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        h1, h2 { color: #222e3c; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { background: #0074D9; color: #fff; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin-right: 5px; }
        .btn-danger { background: #FF4136; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
<div class="container">
    <h1>New Hire Onboarding</h1>
    <a href="../index.php" class="btn">← Dashboard</a>

    <h2>Add New Employee</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="add_employee" value="1">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="employee_name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email">
        </div>
        <div class="form-group">
            <label>Position</label>
            <input type="text" name="position">
        </div>
        <div class="form-group">
            <label>Department</label>
            <input type="text" name="department">
        </div>
        <div class="form-group">
            <label>Start Date</label>
            <input type="date" name="start_date">
        </div>
        <div class="form-group">
            <label>Notes</label>
            <textarea name="notes"></textarea>
        </div>
        <div class="form-group">
            <label>Upload Documents (ID, contracts, etc.)</label>
            <input type="file" name="documents[]" multiple>
        </div>
        <button type="submit" class="btn">Add Employee</button>
    </form>

    <h2>Onboarding List</h2>
    <table>
        <tr><th>Name</th><th>Position</th><th>Start Date</th><th>Status</th><th>Documents</th><th>Actions</th></tr>
        <?php foreach ($onboardings as $o): ?>
        <tr>
            <td><?= htmlspecialchars($o['employee_name']) ?></td>
            <td><?= htmlspecialchars($o['position']) ?></td>
            <td><?= $o['start_date'] ?></td>
            <td><?= $o['status'] ?></td>
            <td>
                <?php
                $docs = $pdo->prepare("SELECT * FROM onboarding_documents WHERE onboarding_id = ?");
                $docs->execute([$o['id']]);
                while ($doc = $docs->fetch()) {
                    echo '<a href="../' . $doc['file_path'] . '" target="_blank">' . htmlspecialchars($doc['filename']) . '</a><br>';
                }
                ?>
            </td>
            <td>
                <a href="edit_onboarding.php?id=<?= $o['id'] ?>" class="btn">Edit</a>
                <a href="?delete=<?= $o['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this employee?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>