<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit();
}
require_once 'db.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM onboarding WHERE id = ?");
$stmt->execute([$id]);
$onboarding = $stmt->fetch();
if (!$onboarding) {
    die("Onboarding not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['employee_name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $department = $_POST['department'];
    $start_date = $_POST['start_date'];
    $status = $_POST['status'];
    $notes = $_POST['notes'];

    $stmt = $pdo->prepare("UPDATE onboarding SET employee_name=?, email=?, position=?, department=?, start_date=?, status=?, notes=? WHERE id=?");
    $stmt->execute([$name, $email, $position, $department, $start_date, $status, $notes, $id]);
    header('Location: newHireOnboarding.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Onboarding</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f5f6fa; margin: 20px; }
        .container { max-width: 600px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        label { display: block; margin-top: 10px; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #0074D9; color: #fff; padding: 10px 20px; border: none; border-radius: 4px; margin-top: 15px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Edit Onboarding</h1>
    <form method="post">
        <label>Employee Name</label>
        <input type="text" name="employee_name" value="<?= htmlspecialchars($onboarding['employee_name']) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($onboarding['email']) ?>">
        <label>Position</label>
        <input type="text" name="position" value="<?= htmlspecialchars($onboarding['position']) ?>">
        <label>Department</label>
        <input type="text" name="department" value="<?= htmlspecialchars($onboarding['department']) ?>">
        <label>Start Date</label>
        <input type="date" name="start_date" value="<?= $onboarding['start_date'] ?>">
        <label>Status</label>
        <select name="status">
            <option value="Pending" <?= $onboarding['status']=='Pending'?'selected':'' ?>>Pending</option>
            <option value="Completed" <?= $onboarding['status']=='Completed'?'selected':'' ?>>Completed</option>
        </select>
        <label>Notes</label>
        <textarea name="notes"><?= htmlspecialchars($onboarding['notes']) ?></textarea>
        <button type="submit">Update</button>
        <a href="newHireOnboarding.php" style="margin-left:10px;">Cancel</a>
    </form>
</div>
</body>
</html>