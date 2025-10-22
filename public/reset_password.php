<?php
session_start();
require_once '../includes/db.php';

// Check if the reset token is provided
if (isset($_GET['token'])) {
    $reset_token = $_GET['token'];

    // Validate the reset token from the database
    $mysqli = "SELECT * FROM PasswordResets WHERE reset_token = ? AND used = 0 AND token_expiry > NOW()";
    $stmt = $conn->prepare($mysqli);
    if (!$stmt) {
        $_SESSION['errors'][] = "Database error: " . $conn->error;
        header("Location: ../public/password_reset_request.php");
        exit();
    }
    $stmt->bind_param("s", $reset_token);
    if (!$stmt->execute()) {
        $_SESSION['errors'][] = "Database error: " . $stmt->error;
        header("Location: ../public/password_reset_request.php");
        exit();
    }
    $result = $stmt->get_result();

    // If no valid token is found, redirect with an error
    if ($result->num_rows === 0) {
        $_SESSION['errors'][] = "Invalid or expired token.";
        header("Location: ../public/password_reset_request.php");
        exit();
    }

    // Token is valid, display the form
} else {
    $_SESSION['errors'][] = "No token provided.";
    header("Location: ../public/password_reset_request.php"); // Redirect back to the password reset request page
    exit();
}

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
    <div class="reset_password">
        <h1>Reset Password</h1>
        <form method="POST" action="../verify/reset_password_check.php">
            <input type="hidden" name="reset_token" value="<?php echo htmlspecialchars($reset_token); ?>">
            
            <label for="new_password">New Password:</label>
            <input type="password" name="new_password" required placeholder="Enter your new password" id='password' pattern='.{8,}'>

            <label for="confirm_password">Confirm Password:</label>
            <input type="password" name="confirm_password" required placeholder="Confirm your new password">

            <?php
            if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                foreach ($_SESSION['errors'] as $error) {
                    echo "<p class='error-message'>$error</p>";
                }
                unset($_SESSION['errors']); 
            }            
            ?>
            
            <input type="submit" value="Reset Password">
        </form>
    </div>
</body>
</html>
