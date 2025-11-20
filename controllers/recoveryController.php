<?php

require_once 'BaseController.php';
require_once dirname(__DIR__) . '/models/Usuarios.php';

class recoveryController extends BaseController {
    
    public function __construct() {
        parent::__construct("recoveryView");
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
            "TITULO" => "Recuperar Contraseña - " . APP_NAME,
            "MENSAJE" => $mensaje,
            "ERRNO" => $errno
        ]);
        
        $this->loadCSS(['base', 'login']);
        $this->render();
    }
    
    public function recovery() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ?slug=recovery');
            exit;
        }
        
        $usuarios = new Usuarios();
        $result = $usuarios->initiateRecovery($_POST['txt_email'] ?? '');
        
        if ($result['errno'] === 202) {
            header('Location: ?slug=recovery&success=' . urlencode($result['error']));
        } else {
            header('Location: ?slug=recovery&error=' . urlencode($result['error']));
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

if(isset($_POST["btn_recovery"])){
    $result = $usuario->initiateRecovery($_POST['txt_email'] ?? ''); 
    $error = $result["error"];
    $errno = $result["errno"];
}

$tpl = new Enano("recovery");
$tpl->assignVar(["APP_SECTION" => "Recuperar Contraseña", "ERRNO" => $errno, "ERROR" => $error, "CSS_FILES" => '<link rel="stylesheet" href="./static/css/login.css">']);
$tpl->printToScreen();

?>