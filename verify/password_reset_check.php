<?php
session_start();
require_once '../includes/db.php';

if (isset($_POST['email'])) {
    $email = $_POST['email'];

    // Check if the email exists in the SystemUsers table
    $mysqli = "SELECT user_id, security_question FROM SystemUsers WHERE email = ?";
    $stmt = $conn->prepare($mysqli);
    if (!$stmt) {
        die("Preparation of email query failed: " . $conn->error);
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch user data
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['email'] = $email;
        $_SESSION['security_question'] = $user['security_question'];

        // Redirect to the security question page
        header("Location: ../public/security_questions.php");
        exit();
    } else {
        $_SESSION['errors'][] = "No account found with that email address.";
        header("Location: ../public/password_reset_request.php");
        exit();
    }
}

$stmt->close();
$conn->close();
?>