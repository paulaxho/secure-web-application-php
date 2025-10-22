<?php
session_start();
$_SESSION['csrf_token'] = bin2hex(random_bytes(32)); 

?>

<DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <title>User Registration</title>
    <link href='../css/style.css' rel='stylesheet' type='text/css'>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src='https://www.google.com/recaptcha/api.js' async defer></script> 
</head>
<body>
    <div class='register'>
        <h1>User Registration</h1>
        <form action='../verify/registerCheck.php' method='POST'>
			<input type='hidden' name='csrf_token' value='<?php echo $_SESSION['csrf_token']; ?>'>
            
            <label for='txtForename'>Name</label>
            <input name='txtForename' type='text' required placeholder='Enter your forename' pattern='[A-Za-z\s]+' />

            <label for='txtSurname'>Surname</label>
            <input name='txtSurname' type='text' required placeholder='Enter your surname' pattern='[A-Za-z\s]+' />

            <label for='txtUsername'>Username</label>
            <input name='txtUsername' type='text' required placeholder='Enter your username' pattern='[A-Za-z0-9_]{3,15}' />

            <label for='txtEmail1'>Email</label>
            <input name='txtEmail1' type='email' required placeholder='Enter your email address'/>

            <label for='txtEmail2'>Confirm Email</label>
            <input name='txtEmail2' type='email' required placeholder='Confirm your email address'/>

            <label for='txtPassword1'>Password</label>
            <input name='txtPassword1' type='password' required placeholder='Enter your password' id='password' pattern='.{8,}' />

            <label for='txtPassword2'>Confirm Password</label>
            <input name='txtPassword2' type='password' required placeholder='Confirm your password'/>

            <label for='txtPhoneNumber'>Phone Number</label>
            <input name='txtPhoneNumber' type='tel' required placeholder='e.g., +441234567890 or 01234567890'
            pattern='^(\+44\d{10}|0\d{10})$'
            title='Phone number must be in the format +44 followed by 10 digits or start with 0 followed by 10 digits'/>

            <label for='security_question'>Security Question</label>
            <select name='security_question' required>
                <option value=''>-- Select a security question --</option>
                <option value="What is your mother's maiden name?">What is your mother's maiden name?</option>
                <option value='What was the name of your first pet?'>What was the name of your first pet?</option>
                <option value='What was your first car?'>What was your first car??</option>
            </select>

            <label for='security_answer'>Answer</label>
            <input name='security_answer' type='text' required placeholder='Answer to your selected question' pattern='.{3,}' title='Answer must be at least 3 characters'/>

            <input type='hidden' name='txtRole' value='user'>
            <input type='hidden' name='txtAccountStatus' value='active'>

            <?php
            if (isset($_SESSION['errors']) && !empty($_SESSION['errors'])) {
                foreach ($_SESSION['errors'] as $error) {
                    echo "<p class='error-message'>$error</p>";
                }
                unset($_SESSION['errors']); 
            }
            ?>
            <input type='submit' value='Register'>
        </form>
        <div class="register_user"><a href="../public/loginForm.php">Back to Login</a></div>
    </div>
</body>
</html>
