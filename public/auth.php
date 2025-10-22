<?php 
session_start();
require_once '../includes/db.php';  
require '../vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleQrUrl; 

// secret key
$secret = 'XVQ2UIGO75XRUKJO';

// Creating the QR code URL using the secret key
$link = GoogleQrUrl::generate('lovejoys', $secret, 'lovejoy-app');
// Initialize Google Authenticator 
$g = new \Sonata\GoogleAuthenticator\GoogleAuthenticator();

if (isset($_POST['submit'])) {
    // Sanitize and retrieve the submitted code
    $code = $_POST['fa_code'];

    if ($g->checkCode($secret, $code)) {
        // Check user's role and redirect accordingly
        header("Location: ../user/home.php");
        exit(); 
    } else {
        // Invalid code error message
        $error_message = "Invalid code. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two Factor Authentication Setup</title>
    <link href='../css/style.css' rel='stylesheet' type='text/css'>
</head>
<body>
<div class="auth-con">
    <h1>Two Factor Authentication Setup</h1>
    <?php
        echo "<p>Please install <strong>Google Authenticator App</strong> on your phone and scan the QR code below.</p>";
        echo "<p>Once you scan the QR code, enter the 2FA code shown in the Authenticator app.</p>";
        echo "<div class='qr-code-container'>";
        echo "<img src='$link' alt='QR Code'>";
        echo "</div>";

        if (isset($error_message)) {
            echo "<div class='error-message'>$error_message</p>";
        }
    ?>
    
    <form method="POST" action="">
        <label for="fa_code">
            <i class="fas fa-lock"></i>
        </label>
        <input type="text" name="fa_code" placeholder="Enter Code" id="fa_code" required>
        <input type="submit" name="submit" value="Verify Code">
    </form>
</div>
</body>
</html>
