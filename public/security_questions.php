<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['security_question'])) {
    $_SESSION['errors'][] = "Session expired. Please try again.";
    header("Location: ../public/password_reset_request.php");
    exit();
}

$security_question = $_SESSION['security_question'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Security Question Verification</title>
    <link href="../css/style.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="loggedin">
<div class="security-questions">
    <h2>Answer Security Question</h2>
    <form action="../verify/security_questions_check.php" method="POST" class="security-form">
        <div class="question-box">
            <p class="question"><?php echo htmlspecialchars($security_question); ?></p>
            <input type="text" name="security_answer" required placeholder="Your answer" class="answer-input">
        </div>
        <?php 
            if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                foreach ($_SESSION['errors'] as $error) {
                    echo "<p class='error-message'>$error</p>";
                }
                unset($_SESSION['errors']); 
            }
        ?>
        <input type="submit" value="Submit" class="submit-btn">
    </form>
</div>
</body>
</html>
