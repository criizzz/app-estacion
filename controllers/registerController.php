<?php

require_once 'BaseController.php';
require_once dirname(__DIR__) . '/models/Usuarios.php';

class registerController extends BaseController {
    
    public function __construct() {
        parent::__construct("registerView");
    }
    
    public function index() {
        // Verificar si ya está logueado
        if (isset($_SESSION['user'])) {
            header('Location: ?slug=panel');
            exit;
        }
        
        $mensaje = "";
        $errno = "";
        
        if (isset($_GET['error'])) {
            $mensaje = $_GET['error'];
            $errno = "400";
        } elseif (isset($_GET['success'])) {
            $mensaje = $_GET['success'];
            $errno = "202";
        }
        
        $this->setViewData([
            "TITULO" => "Registrarse - " . APP_NAME,
            "MENSAJE" => $mensaje,
            "ERRNO" => $errno
        ]);
        
        $this->loadCSS(['base', 'login']);
        $this->render();
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?slug=register');
            exit;
        }
        
        $usuarios = new Usuarios();
        $result = $usuarios->register($_POST);
        
        if ($result['errno'] === 202) {
            header('Location: ?slug=register&success=' . urlencode($result['error']));
        } else {
            header('Location: ?slug=register&error=' . urlencode($result['error']));
        }
        exit;
    }
}

// Mantener compatibilidad con el código existente
if (isset($_SESSION['user'])) {
    header("Location: ?slug=panel");    
    exit;
}

$error = "";
$errno = "";

$usuario = new Usuarios();

if(isset($_POST["btn_register"])){
    $result = $usuario->register($_POST); 
    $error = $result["error"];
    $errno = $result["errno"];
}

$tpl = new Enano("register");
$tpl->assignVar(["APP_SECTION" => "Register", "ERRNO" => $errno, "ERROR" => $error, "CSS_FILES" => '<link rel="stylesheet" href="./static/css/login.css">']);
$tpl->printToScreen();

?>