<?php
require_once __DIR__ . '/admin/db.php';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    if (empty($username)) {
        $error = 'Please enter your username.';
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Generate token
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Save token to database
            $stmt = $pdo->prepare("INSERT INTO password_resets (username, token, expires) VALUES (?, ?, ?)");
            $stmt->execute([$username, $token, $expires]);
            
            // Create reset link
            $resetLink = "http://" . $_SERVER['HTTP_HOST'] . "/HR1/reset_password.php?token=$token";
            
            // For demo, we'll just show the link (since email might not work)
            $message = "Password reset link: <a href='$resetLink'>$resetLink</a><br>This link will expire in 1 hour.";
            
            // Optional: send email if email column exists (you may need to add email to users table)
            // if (!empty($user['email'])) {
            //     $subject = "Password Reset Request";
            //     $body = "<p>Click this link to reset your password: <a href='$resetLink'>$resetLink</a></p><p>This link expires in 1 hour.</p>";
            //     sendEmail($user['email'], $subject, $body);
            // }
        } else {
            $error = 'Username not found.';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container { max-width: 400px; margin: 80px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .message { color: green; text-align: center; margin-bottom: 10px; }
        input[type=text] { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 10px; background: #0074D9; color: #fff; border: none; border-radius: 4px; font-size: 1em; cursor: pointer; }
        button:hover { background: #005fa3; }
        .back-link { display: block; text-align: center; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($message): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="post">
            <input type="text" name="username" placeholder="Enter your username" required>
            <button type="submit">Reset Password</button>
        </form>
        <a href="login.php" class="back-link">Back to Login</a>
    </div>
</body>
</html>