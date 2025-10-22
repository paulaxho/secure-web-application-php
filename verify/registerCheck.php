<?php
session_start();
require_once '../includes/db.php';
require __DIR__ . '/../vendor/autoload.php';

// CSRF token check
if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    $_SESSION['errors'][] = "Invalid CSRF token.";
    header("Location: ../public/registerForm.php");
    exit;
}
unset($_SESSION['csrf_token']);


// Clear previous errors
$_SESSION['errors'] = [];

// Sanitize inputs
$forename = htmlspecialchars(trim($_POST['txtForename']), ENT_QUOTES, 'UTF-8');
$surname = htmlspecialchars(trim($_POST['txtSurname']), ENT_QUOTES, 'UTF-8');
$username = htmlspecialchars(trim($_POST['txtUsername']), ENT_QUOTES, 'UTF-8');
$email1 = trim($_POST['txtEmail1']);
$email2 = trim($_POST['txtEmail2']); 
$password1 = trim($_POST['txtPassword1']);
$password2 = trim($_POST['txtPassword2']);
$phoneNumber = trim($_POST['txtPhoneNumber']);
$security_question = $_POST['security_question'];
$security_answer = htmlspecialchars(trim($_POST['security_answer']), ENT_QUOTES, 'UTF-8');
$role = 'user';
$account_status = 'active';

// Validation checks
if ($email1 !== $email2) {
    $_SESSION['errors'][] = "Email addresses do not match.";
}
if ($password1 !== $password2) {
    $_SESSION['errors'][] = "Passwords do not match.";
}

// Check if password contains at a minimum of 8 characters and at least one uppercase letter, one number, and one special character
if (strlen($password1) < 8 ||!preg_match('/[A-Z]/', $password1) || !preg_match('/[0-9]/', $password1) || !preg_match('/[\W]/', $password1)) {
    $_SESSION['errors'][] = "Password must be at least 8 characters, contain one uppercase letter, one number, and one special character.";
}


// Validate email format
if (!filter_var($email1, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['errors'][] = "Invalid email format.";
}

// Check if username or email exists
$mysqli = "SELECT * FROM SystemUsers WHERE Username = ? OR Email = ?";
$stmt = $conn->prepare($mysqli);
$stmt->bind_param("ss", $username, $email1);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['errors'][] = "Username or email already taken.";
}

// If errors, redirect to registration form
if (!empty($_SESSION['errors'])) {
    header("Location: ../public/registerForm.php");
    exit;
}


// Hash the password and security answer
$hashedPassword = password_hash($password1, PASSWORD_DEFAULT);
$hashedAnswer = password_hash($security_answer, PASSWORD_DEFAULT);
$verification_token = bin2hex(random_bytes(16)); // Generates a 32-character random token

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Insert user data
try {
    $conn->begin_transaction();
    $mysqli = "INSERT INTO SystemUsers (username, email, password, forename, surname, phone_number, role, account_status, security_question, security_answer, verification_token, email_verified) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0)";
    $stmt = $conn->prepare($mysqli);
    $stmt->bind_param("sssssssssss", $username, $email1, $hashedPassword, $forename, $surname, $phoneNumber, $role, $account_status, $security_question, $hashedAnswer, $verification_token);

    if ($stmt->execute()) {
        $conn->commit();

        // verification email 
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->SMTPAuth = true;
            $mail->Host = 'smtp.gmail.com';
            $mail->Username = 'lovejoyantique8@gmail.com';
            $mail->Password = 'cmkz ithp jsyx skle';  // Use app-specific password here
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom('lovejoyantique8@gmail.com', 'Lovejoy Antique');
            $mail->addAddress($email1);
            $mail->isHTML(true);
            $mail->Subject = 'Email Verification';
            $resetLink = "http://localhost/Compsec/coursework/verify/verify_email.php?token=$verification_token";
            $mail->Body = "Please click on the following link to verify your email: <a href=\"$resetLink\">$resetLink</a>";

            $mail->send();
            $_SESSION['success_message'] = "A verification link has been sent to your email.";
            header("Location: ../success_email.php");
            exit();

        } catch (Exception $e) {
            $_SESSION['errors'][] = "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
            $conn->rollback();
            header("Location: ../public/registerForm.php");
            exit();
        }
    } else {
        $_SESSION['errors'][] = "Database insertion failed.";
        $conn->rollback();
        header("Location: ../public/registerForm.php");
        exit();
    }
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['errors'][] = "An error occurred: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    header("Location: ../public/registerForm.php");
    exit();
} finally {
    $conn->close();
}
?>