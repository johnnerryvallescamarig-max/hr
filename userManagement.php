<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        $id = $_POST['delete'];
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND username != 'admin'");
        $stmt->execute([$id]);
    } elseif (isset($_POST['id']) && $_POST['id']) {
        $id = $_POST['id'];
        $username = $_POST['username'];
        $role = $_POST['role'];
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
            $stmt->execute([$username, $password, $role, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username=?, role=? WHERE id=?");
            $stmt->execute([$username, $role, $id]);
        }
    } else {
        $username = $_POST['username'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, $role]);
    }
    header('Location: userManagement.php');
    exit();
}

$users = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();

$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f5f6fa; margin: 20px; }
        .container { max-width: 800px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        h1, h2 { color: #222e3c; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        .btn { background: #0074D9; color: #fff; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; margin-right: 5px; }
        .btn-danger { background: #FF4136; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
<div class="container">
    <h1>User Management</h1>
    <a href="../index.php" class="btn">← Dashboard</a>

    <h2><?= $editUser ? 'Edit' : 'Add' ?> User</h2>
    <form method="post">
        <?php if ($editUser): ?>
            <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
        <?php endif; ?>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= $editUser ? htmlspecialchars($editUser['username']) : '' ?>" required>
        </div>
        <div class="form-group">
            <label>Password <?= $editUser ? '(leave blank to keep current)' : '' ?></label>
            <input type="password" name="password" <?= $editUser ? '' : 'required' ?>>
        </div>
        <div class="form-group">
            <label>Role</label>
            <select name="role">
                <option value="admin" <?= $editUser && $editUser['role']=='admin'?'selected':'' ?>>Admin</option>
                <option value="hr" <?= $editUser && $editUser['role']=='hr'?'selected':'' ?>>HR</option>
                <option value="manager" <?= $editUser && $editUser['role']=='manager'?'selected':'' ?>>Manager</option>
            </select>
        </div>
        <button type="submit" class="btn"><?= $editUser ? 'Update' : 'Add' ?> User</button>
        <?php if ($editUser): ?>
            <a href="userManagement.php" class="btn">Cancel</a>
        <?php endif; ?>
    </form>

    <h2>Existing Users</h2>
    <table>
        <tr><th>ID</th><th>Username</th><th>Role</th><th>Created</th><th>Actions</th></tr>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= $u['role'] ?></td>
            <td><?= $u['created_at'] ?></td>
            <td>
                <a href="?edit=<?= $u['id'] ?>" class="btn">Edit</a>
                <?php if ($u['username'] !== 'admin'): ?>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete user?');">
                    <input type="hidden" name="delete" value="<?= $u['id'] ?>">
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>