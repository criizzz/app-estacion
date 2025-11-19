<?php

require_once 'BaseController.php';
require_once 'models/Auth.php';
require_once 'librarys/Mailer.php';

class BlockedController extends BaseController {
    
    private $auth;
    private $mailer;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->mailer = new Mailer();
        parent::__construct("blocked");
    }
    
    public function index() {
        $message = '';
        $token = $_GET['token'] ?? '';
        
        if (empty($token)) {
            $message = "Token no válido";
        } else {
            $user = $this->auth->getUserByToken($token);
            
            if (!$user) {
                $message = "El token no corresponde a un usuario";
            } else {
                $result = $this->auth->blockUser($token);
                
                if ($result['success']) {
                    // Send account blocked email
                    $this->mailer->sendAccountBlocked($user['email'], $result['token_action']);
                    $message = "Usuario bloqueado, revise su correo electrónico";
                } else {
                    $message = "Error al bloquear la cuenta";
                }
            }
        }
        
        $this->setViewData([
            "APP_SECTION" => "Cuenta Bloqueada",
            "MESSAGE" => $message
        ]);
        
        $this->loadCSS(['login']);
        $this->render();
    }
}

$blockedController = new BlockedController();
$blockedController->index();

?>