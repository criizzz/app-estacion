<?php 

if (isset($_SESSION['user'])) {
    header("Location: ?slug=panel");    
}

require_once 'models/Usuarios.php';

$error = "";
$errno = "";

$usuario = new Usuarios();

if(isset($_POST["btn_register"])){
    $result = $usuario->register($_POST); 
    if($result["errno"] == 202){
        header("Location: ?slug=register&success=" . urlencode($result["error"]));
        exit();
    } else {
        header("Location: ?slug=register&error=" . urlencode($result["error"]));
        exit();
    }
}

$tpl = new Enano("register");
$tpl->assignVar(["APP_SECTION" => "Registro", "ERRNO" => $errno, "ERROR" => $error, "CSS_FILES" => '<link rel="stylesheet" href="./static/css/login.css">']);
$tpl->printToScreen();

?>