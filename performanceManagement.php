<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit();
}
require_once 'db.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM performance_reviews WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: performanceManagement.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id']) && $_POST['id']) {
        $id = $_POST['id'];
        $employee_name = $_POST['employee_name'];
        $review_period = $_POST['review_period'];
        $score = $_POST['score'];
        $comments = $_POST['comments'];
        $stmt = $pdo->prepare("UPDATE performance_reviews SET employee_name=?, review_period=?, score=?, comments=? WHERE id=?");
        $stmt->execute([$employee_name, $review_period, $score, $comments, $id]);
    } else {
        $employee_name = $_POST['employee_name'];
        $review_period = $_POST['review_period'];
        $score = $_POST['score'];
        $comments = $_POST['comments'];
        $stmt = $pdo->prepare("INSERT INTO performance_reviews (employee_name, review_period, score, comments) VALUES (?, ?, ?, ?)");
        $stmt->execute([$employee_name, $review_period, $score, $comments]);
    }
    header('Location: performanceManagement.php');
    exit();
}

$reviews = $pdo->query("SELECT * FROM performance_reviews ORDER BY created_at DESC")->fetchAll();

$editReview = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM performance_reviews WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editReview = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Performance Management</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f5f6fa; margin: 20px; }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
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
    <h1>Performance Management</h1>
    <a href="../index.php" class="btn">← Dashboard</a>

    <h2><?= $editReview ? 'Edit' : 'Add' ?> Performance Review</h2>
    <form method="post">
        <?php if ($editReview): ?>
            <input type="hidden" name="id" value="<?= $editReview['id'] ?>">
        <?php endif; ?>
        <div class="form-group">
            <label>Employee Name</label>
            <input type="text" name="employee_name" value="<?= $editReview ? htmlspecialchars($editReview['employee_name']) : '' ?>" required>
        </div>
        <div class="form-group">
            <label>Review Period (e.g., Q1 2025)</label>
            <input type="text" name="review_period" value="<?= $editReview ? htmlspecialchars($editReview['review_period']) : '' ?>">
        </div>
        <div class="form-group">
            <label>Score (0-100)</label>
            <input type="number" name="score" min="0" max="100" value="<?= $editReview ? $editReview['score'] : '' ?>">
        </div>
        <div class="form-group">
            <label>Comments</label>
            <textarea name="comments"><?= $editReview ? htmlspecialchars($editReview['comments']) : '' ?></textarea>
        </div>
        <button type="submit" class="btn"><?= $editReview ? 'Update' : 'Save' ?> Review</button>
        <?php if ($editReview): ?>
            <a href="performanceManagement.php" class="btn">Cancel</a>
        <?php endif; ?>
    </form>

    <h2>Past Reviews</h2>
    <table>
        <tr><th>Employee</th><th>Period</th><th>Score</th><th>Comments</th><th>Date</th><th>Actions</th></tr>
        <?php foreach ($reviews as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['employee_name']) ?></td>
            <td><?= htmlspecialchars($r['review_period']) ?></td>
            <td><?= $r['score'] ?></td>
            <td><?= nl2br(htmlspecialchars($r['comments'])) ?></td>
            <td><?= $r['created_at'] ?></td>
            <td>
                <a href="?edit=<?= $r['id'] ?>" class="btn">Edit</a>
                <a href="?delete=<?= $r['id'] ?>" class="btn btn-danger" onclick="return confirm('Delete this review?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>