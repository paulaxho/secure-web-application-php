<?php
session_start();
$_SESSION['csrf_token'] = bin2hex(random_bytes(32)); 
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <title>Login</title>
    <link href='../css/style.css' rel='stylesheet' type='text/css'>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src='https://www.google.com/recaptcha/api.js' async defer></script> 
</head>
<body>
    <div class='login'>
        <h1>Log In</h1>
        <form action='../verify/loginCheck.php' method='post'>
            <input type='hidden' name='csrf_token' value='<?php echo $_SESSION['csrf_token']; ?>'>
                
            <label for='username'>Username</label>
            <input type='username' name='username' placeholder='Username' id='username' required>
            <label for='password'>Password</label>
            <input type='password' name='password' placeholder='Password' id='password' required>
            
            <?php
            if (isset($_SESSION['login_error'])) {
                    echo "<p class='error-message'>" . $_SESSION['login_error'] . "</p>";
                    unset($_SESSION['login_error']);
            }
            ?>
            <div class='g-recaptcha' align='center' data-sitekey='6LdEdoYqAAAAADgipWoiLkvVR72-_4vH6TjUthOV'></div>
                
            <input type='submit' value='Login'>
        </form>
            
        <p style='color: white;'></br>Don't have an account? <a href='../public/registerForm.php' class='sign-up-link' style='color: white;'>Sign up here</a></p>

        <p style='color: white;'></br>Forgot your password? <a href='../public/password_reset_request.php' class='password-reset-link' style='color: white;'>Reset password</a></p>
</div>
</body>
<script> 
    $(document).on('submit', 'form', function(event){
        var response = grecaptcha.getResponse();
        console.log(response);  // Check if response is being captured
        if(response.length == 0){  
            alert("Please verify you are not a robot");
            event.preventDefault(); // Prevent form submission if reCAPTCHA is not completed
            return false;
        }
    });
</script>
</html>
