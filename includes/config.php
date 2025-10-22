<?php 
// Database connection details 
$mysql_host = 'localhost';  
$mysql_name = 'AntiqueDb';  
$mysql_user = 'root';      
$mysql_password = '';       

$site_name = 'Lovejoy\'s Antiques'; // Name of the site
$base_url = 'http://localhost/Compsec/coursework/';

// Session settings
$session_lifetime = 3600;  // Session lifetime in seconds (1 hour)
$session_name = 'user_session';  // Session name for security

// CSRF Token settings
$csrf_token_length = 64;  
$csrf_name = 'csrf_token';  

?>
