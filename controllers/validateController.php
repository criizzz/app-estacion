<?php

require_once 'BaseController.php';
require_once dirname(__DIR__) . '/models/Usuarios.php';

class validateController extends BaseController {
    
    public function __construct() {
        parent::__construct("validateView");
    }
    
    public function index() {
        // Verificar si ya está logueado
        if (isset($_SESSION['user'])) {
            header('Location: ?slug=panel');
            exit;
        }
        
        $token_action = html_entity_decode($_GET['token_action'] ?? '');
        
        if (empty($token_action)) {
            $this->setViewData([
                "TITULO" => "Validación - " . APP_NAME,
                "MENSAJE" => "Token no proporcionado",
                "ERRNO" => "400"
            ]);
        } else {
            $usuarios = new Usuarios();
            $result = $usuarios->validateUser($token_action);
            
            $this->setViewData([
                "TITULO" => "Validación - " . APP_NAME,
                "MENSAJE" => $result['error'],
                "ERRNO" => $result['errno']
            ]);
            
            if ($result['errno'] === 202) {
                // Redirigir a login después de 3 segundos
                header("refresh:3;url=?slug=login");
            }
        }
        
        $this->loadCSS(['base', 'login']);
        $this->render();
    }
}

// Mantener compatibilidad con el código existente
if (isset($_SESSION['user'])) {
    header("Location: ?slug=panel");    
    exit;
}

$token_action = html_entity_decode($_GET['token_action'] ?? '');
$error = "";
$errno = "";

if (empty($token_action)) {
    $error = "Token no proporcionado";
    $errno = "400";
} else {
    $usuario = new Usuarios();
    $result = $usuario->validateUser($token_action);
    $error = $result['error'];
    $errno = $result['errno'];
    
    if ($result['errno'] === 202) {
        header("refresh:3;url=?slug=login");
    }
}

$tpl = new Enano("validate");
$tpl->assignVar(["APP_SECTION" => "Validación", "ERRNO" => $errno, "ERROR" => $error, "CSS_FILES" => '<link rel="stylesheet" href="./static/css/login.css">']);
$tpl->printToScreen();

?>