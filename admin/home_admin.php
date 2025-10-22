<?php
session_start();
session_regenerate_id(true);

require_once '../includes/header_admin.php'; 
require_once '../includes/db.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header('Location: ../public/loginForm.php');
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Home Page</title>
    <link href="style.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="loggedin">
    <div class="admin-home-content">
        <h2>Welcome, <?=htmlspecialchars($_SESSION['username'], ENT_QUOTES)?>!</h2>
        <div class="admin-dashboard">
            <div class="admin-box">
                <i class="fas fa-user-shield fa-2x"></i>
                <p>Manage User Profiles</p>
                <a href="profile_admin.php">View Profiles</a>
            </div>
            <div class="admin-box">
                <i class="fas fa-file-alt fa-2x"></i>
                <p>Review Evaluations</p>
                <a href="adminEvaluation.php">Go to Evaluations</a>
            </div>
        </div>
    </div>
</body>
</html>
