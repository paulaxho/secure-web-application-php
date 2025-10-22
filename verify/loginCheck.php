<?php
session_start();

// Include the database connection file 
require_once '../includes/db.php';

// CSRF token validation
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    $_SESSION['login_error'] = "Invalid request.";
    header('Location: ../public/loginForm.php');
    exit;
}
unset($_SESSION['csrf_token']);

$recaptchaSecret = '6LdEdoYqAAAAAG6wKBGBpyjW8_napjAldgHBjxtT';
$recaptchaResponse = $_POST['g-recaptcha-response'];

// Verify reCAPTCHA
$recaptchaUrl = 'https://www.google.com/recaptcha/api/siteverify';
$response = file_get_contents($recaptchaUrl . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaResponse);
$responseKeys = json_decode($response, true);

if (intval($responseKeys["success"]) !== 1) {
    $_SESSION['login_error'] = "Please verify that you are not a robot.";
    header('Location: ../public/loginForm.php');
    exit;
}

// Input validation
$username = filter_var(trim($_POST['username']), FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$password = trim($_POST['password']);

// Ensure both fields are filled
if (empty($username) || empty($password)) {
    $_SESSION['login_error'] = "Please enter both username and password.";
    header('Location: ../public/loginForm.php');
    exit;
}

// Fetch user data
$stmt = $conn->prepare("SELECT user_id, username, password, role, failed_attempts, account_locked_until, email_verified FROM SystemUsers WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($userId, $storedUsername, $storedPassword, $role, $failedAttempts, $accountLockedUntil, $emailVerified);

// Check if the user exists
if ($stmt->num_rows == 1) {
    $stmt->fetch();

    // Check if the account is locked
    if ($accountLockedUntil && strtotime($accountLockedUntil) > time()) {
        $remainingTime = ceil((strtotime($accountLockedUntil) - time()) / 60); // Calculate remaining lockout time in minutes
        $_SESSION['login_error'] = "Your account is locked. Please try again in $remainingTime minutes.";
        header('Location: ../public/loginForm.php');
        exit;
    }

    // Check if the email is verified
    if ($emailVerified == 0) {
        $_SESSION['login_error'] = "Your email has not been verified yet. Please check your inbox.";
        header('Location: ../public/loginForm.php');
        exit;
    }

    // Check if the entered password matches the stored hash
    if (password_verify($password, $storedPassword)) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $storedUsername;
        $_SESSION['loggedin'] = true; 
        $_SESSION['role'] = $role; 
        
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);
        
        // Reset failed attempts on successful login
        $stmt = $conn->prepare("UPDATE SystemUsers SET failed_attempts = 0, account_locked_until = NULL WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        header('Location: ' . ($role == 'admin' ? '../admin/home_admin.php' : '../public/auth.php'));
        exit;
    } else {
        // Wrong password, increment failed attempts
        $failedAttempts++;
        $lockUntil = ($failedAttempts >= 5) ? date('Y-m-d H:i:s', time() + 300) : null;

        // Increment failed attempts in the table
        $stmt = $conn->prepare("UPDATE SystemUsers SET failed_attempts = ?, account_locked_until = ? WHERE user_id = ?");
        $stmt->bind_param("isi", $failedAttempts, $lockUntil, $userId);
        $stmt->execute();

        $_SESSION['login_error'] = "Invalid login credentials.";
    }
} else {
    // Username not found
    $_SESSION['login_error'] = "Invalid login credentials.";
}

$stmt->close();
$conn->close();

// Redirect back to the login form page
header('Location: ../public/loginForm.php');
exit;
?>
