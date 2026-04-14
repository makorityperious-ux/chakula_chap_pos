<?php
// logout.php
require_once 'config.php';
require_once 'classes/User.php';

$user = new User($pdo);
$user->logout();

header('Location: login.php');
exit;
?>
