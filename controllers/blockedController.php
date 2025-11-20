<?php

require_once 'BaseController.php';
require_once dirname(__DIR__) . '/models/Usuarios.php';

class blockedController extends BaseController {
    
    public function __construct() {
        parent::__construct("blockedView");
    }
    
    public function index() {
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $this->setViewData([
                "TITULO" => "Bloqueo de Cuenta - " . APP_NAME,
                "MENSAJE" => "Token no proporcionado",
                "ERRNO" => "400"
            ]);
        } else {
            $usuarios = new Usuarios();
            $result = $usuarios->blockUser($token);
            
            $this->setViewData([
                "TITULO" => "Bloqueo de Cuenta - " . APP_NAME,
                "MENSAJE" => $result['error'],
                "ERRNO" => $result['errno']
            ]);
        }
        
        $this->loadCSS(['base', 'login']);
        $this->render();
    }
}

// Mantener compatibilidad con el código existente
$token = $_GET['token'] ?? '';
$error = "";
$errno = "";

if (empty($token)) {
    $error = "Token no proporcionado";
    $errno = "400";
} else {
    $usuario = new Usuarios();
    $result = $usuario->blockUser($token);
    
    // Destruir sesión si está activa
    if (isset($_SESSION['user'])) {
        session_destroy();
    }
    
    $error = $result['error'];
    $errno = $result['errno'];
}

$tpl = new Enano("blocked");
$tpl->assignVar(["APP_SECTION" => "Cuenta Bloqueada", "ERRNO" => $errno, "ERROR" => $error, "CSS_FILES" => '<link rel="stylesheet" href="./static/css/login.css">']);
$tpl->printToScreen();

?>