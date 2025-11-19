<?php 

if (isset($_SESSION['user'])) {
    header("Location: ?slug=panel");    
}

require_once 'models/Usuarios.php';

$error = "";
$errno = "";

$usuario = new Usuarios();

if(isset($_POST["btn_login"])){
    $result = $usuario->login($_POST); 
    if($result["errno"] == 202){
        $redirect = isset($result["redirect"]) ? $result["redirect"] : "panel";
        header("Location: ?slug=".$redirect);
    }
    $error = $result["error"];
    $errno = $result["errno"];
}

$tpl = new Enano("login");
$tpl->assignVar(["APP_SECTION" => "Login", "ERRNO" => $errno, "ERROR" => $error, "CSS_FILES" => '<link rel="stylesheet" href="./static/css/login.css">']);
$tpl->printToScreen();

?>