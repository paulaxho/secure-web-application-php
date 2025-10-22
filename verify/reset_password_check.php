<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the reset token and new password
    $reset_token = $_POST['reset_token'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Initialize an array to store validation errors
    $errors = [];

    // Check if password meets the complexity requirements
    if (strlen($new_password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }
    if (!preg_match('/[A-Z]/', $new_password)) {
        $errors[] = "Password must contain at least one uppercase letter.";
    }
    if (!preg_match('/[0-9]/', $new_password)) {
        $errors[] = "Password must contain at least one number.";
    }
    if (!preg_match('/[\W]/', $new_password)) {
        $errors[] = "Password must contain at least one special character.";
    }

    // Check if the passwords match
    if ($new_password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If there are errors, store them in the session and redirect back
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../public/reset_password.php?token=$reset_token");
        exit();
    }

    // Hash the new password
    $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

    // Validate the reset token and get user_id
    $query = "SELECT user_id FROM PasswordResets WHERE reset_token = ? AND used = 0 AND token_expiry > NOW()";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $reset_token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $_SESSION['errors'][] = "Invalid or expired token.";
        header("Location: ../public/password_reset_request.php");
        exit();
    }

    $user = $result->fetch_assoc();
    $user_id = $user['user_id'];

    // Update the password in the SystemUsers table
    $updateQuery = "UPDATE SystemUsers SET password = ? WHERE user_id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param("ss", $hashed_password, $user_id); // Use appropriate data types

    if (!$stmt->execute()) {
        $_SESSION['errors'][] = "Could not update password.";
        header("Location: ../public/reset_password.php?token=$reset_token");
        exit();
    }

    // Mark the token as used
    $updateTokenQuery = "UPDATE PasswordResets SET used = 1 WHERE reset_token = ?";
    $stmt = $conn->prepare($updateTokenQuery);
    $stmt->bind_param("s", $reset_token);
    $stmt->execute();

    $_SESSION['success_message'] = "Your password has been successfully reset.";
    header("Location: ../public/loginForm.php");  // Redirect to the login page
    exit();
}
?>
