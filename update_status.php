<?php
session_start();
if (!isset($_SESSION['user'])) { exit(); }
require_once 'db.php';
$id = $_POST['id'] ?? 0;
$status = $_POST['status'] ?? '';
$allowed = ['Pending','For Interview','Hired','Rejected'];
if (in_array($status, $allowed)) {
    $stmt = $pdo->prepare("UPDATE applicants SET status = ? WHERE id = ?");
    $success = $stmt->execute([$status, $id]);
    if ($status == 'Hired') {
        $stmt2 = $pdo->prepare("SELECT email, name FROM applicants WHERE id = ?");
        $stmt2->execute([$id]);
        $app = $stmt2->fetch();
        if ($app && $app['email']) {
            $subject = "Congratulations! You've been hired";
            $message = "<p>Dear " . htmlspecialchars($app['name']) . ",</p>
                        <p>We are pleased to inform you that you have been selected for the position.</p>
                        <p>Welcome to the team!</p>";
            sendEmail($app['email'], $subject, $message);
        }
    }
    echo json_encode(['success' => $success]);
} else {
    echo json_encode(['success' => false]);
}
?>