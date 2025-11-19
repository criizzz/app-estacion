<?php

require_once 'models/Auth.php';

session_start();
$auth = new Auth();
$auth->logout();

header("Location: ?slug=login");
exit();

?>