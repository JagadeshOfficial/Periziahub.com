<?php
session_start();

// Unset only admin related sessions
unset($_SESSION['admin_email']);
unset($_SESSION['admin_username']);
unset($_SESSION['admin_type']);
unset($_SESSION['admin_loggedin']);

// Optionally check if we should clear everything or just admin
// If only admin sessions are cleared, the user can stay logged in on the frontend
// session_destroy(); // Uncomment if you want to log out from everywhere

header('Location: admin_login.php');
exit();
?>