<?php
require __DIR__ . '/auth.php';
// auth.php verifies the POST token. Clear the cookie and server record.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirectTo('login.php');
$_SESSION = [];
setcookie(session_name(), '', time() - 3600, '/');
session_destroy();
redirectTo('login.php');
