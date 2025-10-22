<?php
session_start();
require_once '../includes/db.php';
require '../vendor/autoload.php';

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


// Check if the user is coming from the form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['security_answer'])) {
    $security_answer = $_POST['security_answer'];
    
    // Check if user_id is stored in the session
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['errors'][] = "Session expired. Please try again.";
        header("Location: ../public/password_reset_request.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];

    // Fetch the hashed security answer from the database for verification
    $stmt = $conn->prepare("SELECT security_answer FROM SystemUsers WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        $_SESSION['errors'][] = "No user found with that ID.";
        header("Location: ../public/password_reset_request.php");
        exit();
    }

    // Verify the provided answer with the stored hashed answer
    if (password_verify($security_answer, $user['security_answer'])) {
        // Security answer is correct, generate a reset token and send an email
        $reset_token = bin2hex(random_bytes(32));
        $token_expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));
        $created_at = date("Y-m-d H:i:s");

        // Insert the reset token into PasswordResets table
        $insertQuery = "INSERT INTO PasswordResets (user_id, reset_token, token_expiry, created_at, used) VALUES (?, ?, ?, ?, 0)";
        $stmt = $conn->prepare($insertQuery);
        $stmt->bind_param("isss", $user_id, $reset_token, $token_expiry, $created_at);
        
        if ($stmt->execute()) {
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
                $mail->addAddress($_SESSION['email']);
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset Request';
                $resetLink = "http://localhost/Compsec/coursework/public/reset_password.php?token=$reset_token";
                $mail->Body = "Click the link to reset your password: <a href='$resetLink'>$resetLink</a>";

                $mail->send();

                $_SESSION['success_message'] = "A password reset link has been sent to your email.";
                header("Location: ../success_page.php");
                exit();
            } catch (Exception $e) {
                $_SESSION['errors'][] = "Error sending email: {$mail->ErrorInfo}";
                header("Location: ../public/password_reset_request.php");
                exit();
            }
        } else {
            $_SESSION['errors'][] = "Could not initiate password reset.";
            include '../security_questions.php';
        }
    } else {
        // Security answer is incorrect
        $_SESSION['errors'][] = "Incorrect answer to the security question.";
        include '../public/security_questions.php';
    }
} else {
    // Invalid request
    $_SESSION['errors'][] = "Invalid request. Please try again.";
    include '../public/security_questions.php';
}

// Close the database connection
$conn->close();
?>