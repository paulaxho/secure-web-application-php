<?php
// Start the session only if it has not already been started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Admin Home Page</title>
		<link href="../css/style.css" rel="stylesheet" type="text/css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
	</head>
	<body class="loggedin">
		<nav class="navtop">
			<div>
				<h1></strong>Lovejoy's Antiques</strong></h1>
				<a href="../admin/home_admin.php"><i class="fas fa-home"></i> Home</a>
            	<a href="../admin/adminEvaluation.php"><i class="fas fa-list-alt"></i> Evaluation</a>
            	<a href="../admin/profile_admin.php"><i class="fas fa-user-circle"></i> Profile</a>
            	<a href="../includes/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
			</div>
		</nav>
	</body>
</html>
