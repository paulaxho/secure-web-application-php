<?php
session_start();
require_once '../includes/db.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $conn->prepare("SELECT * FROM SystemUsers WHERE verification_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user) {
        // Update to mark email as verified
        $update_stmt = $conn->prepare("UPDATE SystemUsers SET email_verified = 1, verification_token = NULL WHERE verification_token = ?");
        $update_stmt->bind_param("s", $token);
        $update_stmt->execute();
        
        $_SESSION['success_message'] = "Email verified! You can now log in.";
        header("Location: ../public/loginForm.php");
        exit;
    } else {
        $_SESSION['errors'][] = "Invalid or expired verification link.";
        header("Location: ../public/loginForm.php");
        exit;
    }
} else {
    $_SESSION['errors'][] = "Verification token missing.";
    header("Location: ../public/loginForm.php");
    exit;
}
?>