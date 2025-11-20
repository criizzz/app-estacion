<?php

require_once 'BaseController.php';
require_once dirname(__DIR__) . '/models/Usuarios.php';

class loginController extends BaseController {
    
    public function __construct() {
        parent::__construct("loginView");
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
            "TITULO" => "Iniciar Sesión - " . APP_NAME,
            "MENSAJE" => $mensaje,
            "ERRNO" => $errno
        ]);
        
        $this->loadCSS(['base', 'login']);
        $this->render();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?slug=login');
            exit;
        }
        
        $usuarios = new Usuarios();
        $result = $usuarios->login($_POST);
        
        if ($result['errno'] === 202) {
            if (isset($result['redirect'])) {
                header('Location: ?slug=' . $result['redirect']);
            } else {
                header('Location: ?slug=panel');
            }
            exit;
        } else {
            header('Location: ?slug=login&error=' . urlencode($result['error']));
            exit;
        }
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

if(isset($_POST["btn_login"])){
    $result = $usuario->login($_POST); 
    if($result["errno"] == 202){
        header("Location: ?slug=panel");
        exit;
    } else if($result["errno"] == 203){
        header("Location: ?slug=administrator");
        exit;
    }
    $error = $result["error"];
    $errno = $result["errno"];
}

$tpl = new Enano("login");
$tpl->assignVar(["APP_SECTION" => "Login", "ERRNO" => $errno, "ERROR" => $error, "CSS_FILES" => '<link rel="stylesheet" href="./static/css/login.css">']);
$tpl->printToScreen();

?>