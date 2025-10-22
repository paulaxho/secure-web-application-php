<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="../css/style.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="request_password">
        <h1>Forgot Password</h1>

        <!-- Password reset form -->
        <form method="POST" action="../verify/password_reset_check.php">
            <label for="email">Enter your email address to reset password:</label>
            <input type="email" name="email" required placeholder="Your email address">
            <?php
            if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                foreach ($_SESSION['errors'] as $error) {
                    echo "<p class='error-message'>$error</p>";
                }
                unset($_SESSION['errors']); 
            }
            ?>
            <input type="submit" value="Send Reset Link">
        </form>

        <div class="back-login">
            <a href="../public/loginForm.php">Back to Login</a>
        </div>
    </div>
</body>
</html>