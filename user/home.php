<?php
session_start();  // Start the session
// Include the header
require_once '../includes/header.php'; 
require_once '../includes/db.php';

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../public/loginForm.php');
    exit; 
}

?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Home Page</title>
		<link href="style.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
	</head>
	<body class="loggedin">
		<div class="home-content">
			<h2>Welcome to Dashboard</h2>
			<div class="welcome-box">
				<p class="welcome-text"><strong>Welcome back, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES) ?>!</strong></p>
        		<p>This is Lovejoy's Antique website.</br>You can request an evaluation of your antique items in the Evaluation tab found in the navigation bar.
        		</br>After you have made an evaluation you can view the details you have provided in the Profile tab. (Available in the navigation bar)</p>
   			</div>
		</div>
	</body>
</html>
