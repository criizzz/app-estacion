<?php

if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['email'] != 'admin-estacion') {
    header("Location: ?slug=panel");
    exit();
}

$tpl = new Enano("map");
$tpl->printToScreen();

?>