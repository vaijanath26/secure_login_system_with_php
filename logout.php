<?php 
// Include configuration file 
require_once 'config.php'; 
 
// clear session 
$_SESSION = []; 
if (ini_get('session.use_cookies')) { 
    $params = session_get_cookie_params(); 
    setcookie(session_name(), '', time() - 42000, 
        $params['path'], $params['domain'], $params['secure'], $params['httponly'] 
    ); 
} 
session_destroy(); 
 
// redirect to homepage 
header('Location: ' . BASE_URL); 
exit; 
?>