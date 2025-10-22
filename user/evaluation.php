<?php
session_start();
require_once '../includes/header.php'; 
require_once '../includes/db.php';

// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../public/loginForm.php');
    exit; 
}

// Generate CSRF token 
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Request Evaluation</title>
    <link href="style.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer">
</head>
<body class="loggedin">
    <div class="request_evaluation">
        <h1>Request Evaluation</h1>

        <form method="POST" action="../verify/evaluation_check.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <label for="itemName">Item Name</label>
            <input name="itemName" type="text" required>

            <label for="itemDescription">Description of Item</label>
            <textarea name="itemDescription" type="text" required></textarea>
            
            <label for="contact">Preferred Contact Method</label>
            <select name="contact" id="contact" required>
                <option value="email">Email</option>
                <option value="phone">Phone</option>
            </select>

            <label for="photo">Select a Photo of the Item</label>
            <input name="photo" type="file" accept="image/*" required>

            <?php
            // Display error messages
            if (isset($_SESSION['error_message'])) {
                echo "<p class='error-message'>" . htmlspecialchars($_SESSION['error_message']) . "</p>";
                unset($_SESSION['error_message']);
            }

            if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                foreach ($_SESSION['errors'] as $error) {
                    echo "<p class='error-message'>" . htmlspecialchars($error) . "</p>";
                }
                unset($_SESSION['errors']); // Clear errors after displaying
            }
            ?>

            <input type="submit" value="Submit Evaluation">
        </form> 
    </div> 
</body> 
</html>