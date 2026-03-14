<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit();
}
require_once 'db.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM social_recognition WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: socialRecognition.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id']) && $_POST['id']) {
        $id = $_POST['id'];
        $employee_name = $_POST['employee_name'];
        $recognition_type = $_POST['recognition_type'];
        $message = $_POST['message'];
        $stmt = $pdo->prepare("UPDATE social_recognition SET employee_name=?, recognition_type=?, message=? WHERE id=?");
        $stmt->execute([$employee_name, $recognition_type, $message, $id]);
    } else {
        $employee_name = $_POST['employee_name'];
        $recognition_type = $_POST['recognition_type'];
        $message = $_POST['message'];
        $stmt = $pdo->prepare("INSERT INTO social_recognition (employee_name, recognition_type, message) VALUES (?, ?, ?)");
        $stmt->execute([$employee_name, $recognition_type, $message]);
    }
    header('Location: socialRecognition.php');
    exit();
}

$recognitions = $pdo->query("SELECT * FROM social_recognition ORDER BY created_at DESC")->fetchAll();

$editRec = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM social_recognition WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editRec = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Social Recognition</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f5f6fa; margin: 20px; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        h1 { color: #222e3c; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { background: #0074D9; color: #fff; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin-right: 5px; }
        .btn-danger { background: #FF4136; }
        .recognition-card { background: #f9f9f9; border-left: 4px solid #0074D9; padding: 15px; margin: 15px 0; border-radius: 4px; position: relative; }
        .recognition-header { font-weight: bold; }
        .recognition-date { color: #888; font-size: 0.9em; }
        .actions { position: absolute; top: 10px; right: 10px; }
        .actions a { margin-left: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Social Recognition</h1>
    <a href="../index.php" class="btn">← Dashboard</a>

    <h2><?= $editRec ? 'Edit' : 'Post' ?> Recognition</h2>
    <form method="post">
        <?php if ($editRec): ?>
            <input type="hidden" name="id" value="<?= $editRec['id'] ?>">
        <?php endif; ?>
        <div class="form-group">
            <label>Employee Name</label>
            <input type="text" name="employee_name" value="<?= $editRec ? htmlspecialchars($editRec['employee_name']) : '' ?>" required>
        </div>
        <div class="form-group">
            <label>Recognition Type (e.g., Employee of the Month, Achievement)</label>
            <input type="text" name="recognition_type" value="<?= $editRec ? htmlspecialchars($editRec['recognition_type']) : '' ?>">
        </div>
        <div class="form-group">
            <label>Message</label>
            <textarea name="message" rows="3"><?= $editRec ? htmlspecialchars($editRec['message']) : '' ?></textarea>
        </div>
        <button type="submit" class="btn"><?= $editRec ? 'Update' : 'Post' ?></button>
        <?php if ($editRec): ?>
            <a href="socialRecognition.php" class="btn">Cancel</a>
        <?php endif; ?>
    </form>

    <h2>Recognition Wall</h2>
    <?php foreach ($recognitions as $r): ?>
    <div class="recognition-card">
        <div class="actions">
            <a href="?edit=<?= $r['id'] ?>" class="btn">Edit</a>
            <a href="?delete=<?= $r['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this recognition?')">Delete</a>
        </div>
        <div class="recognition-header"><?= htmlspecialchars($r['employee_name']) ?> – <?= htmlspecialchars($r['recognition_type']) ?></div>
        <div class="recognition-date">Posted on <?= $r['created_at'] ?></div>
        <p><?= nl2br(htmlspecialchars($r['message'])) ?></p>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>