<?php

require_once 'BaseController.php';
require_once 'models/Auth.php';
require_once 'librarys/Mailer.php';

class ValidateController extends BaseController {
    
    private $auth;
    private $mailer;
    
    public function __construct() {
        session_start();
        $this->auth = new Auth();
        $this->mailer = new Mailer();
        
        // Redirect if already logged in
        if ($this->auth->isLoggedIn()) {
            header("Location: ?slug=panel");
            exit();
        }
        
        parent::__construct("validate");
    }
    
    public function index() {
        $message = '';
        $tokenAction = $_GET['token_action'] ?? '';
        
        if (empty($tokenAction)) {
            $message = "Token de activación no válido";
        } else {
            $user = $this->auth->getUserByTokenAction($tokenAction);
            
            if (!$user || $user['activo'] == 1) {
                $message = "El token no corresponde a un usuario";
            } else {
                if ($this->auth->activateUser($tokenAction)) {
                    // Send activation confirmation email
                    $this->mailer->sendAccountActivated($user['email']);
                    header("Location: ?slug=login&activated=1");
                    exit();
                } else {
                    $message = "Error al activar la cuenta";
                }
            }
        }
        
        $this->setViewData([
            "APP_SECTION" => "Validación",
            "MESSAGE" => $message
        ]);
        
        $this->loadCSS(['login']);
        $this->render();
    }
}

$validateController = new ValidateController();
$validateController->index();

?>