<?php

require_once 'BaseController.php';
require_once 'models/Auth.php';
require_once 'librarys/Mailer.php';

class ResetController extends BaseController {
    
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
        
        parent::__construct("reset");
    }
    
    public function index() {
        $error = '';
        $success = '';
        $tokenAction = $_GET['token_action'] ?? '';
        $validToken = false;
        
        if (empty($tokenAction)) {
            $error = "Token de restablecimiento no válido";
        } else {
            $user = $this->auth->getUserByTokenAction($tokenAction);
            
            if (!$user) {
                $error = "El token no corresponde a un usuario";
            } else {
                $validToken = true;
                
                if (isset($_POST["btn_reset"])) {
                    $password = $_POST["txt_password"] ?? '';
                    $confirmPassword = $_POST["txt_confirm_password"] ?? '';
                    
                    if (empty($password) || empty($confirmPassword)) {
                        $error = "Todos los campos son requeridos";
                    } elseif ($password !== $confirmPassword) {
                        $error = "Las contraseñas no coinciden";
                    } else {
                        if ($this->auth->resetPassword($tokenAction, $password)) {
                            // Send password reset confirmation email
                            $clientInfo = $this->auth->getClientInfo();
                            $this->mailer->sendPasswordReset(
                                $user['email'],
                                $clientInfo['ip'],
                                $clientInfo['user_agent'],
                                $user['token']
                            );
                            
                            header("Location: ?slug=login&reset=1");
                            exit();
                        } else {
                            $error = "Error al restablecer la contraseña";
                        }
                    }
                }
            }
        }
        
        $this->setViewData([
            "APP_SECTION" => "Restablecer Contraseña",
            "ERROR_MESSAGE" => $error,
            "SUCCESS_MESSAGE" => $success,
            "VALID_TOKEN" => $validToken,
            "TOKEN_ACTION" => $tokenAction
        ]);
        
        $this->loadCSS(['login']);
        $this->render();
    }
}

$resetController = new ResetController();
$resetController->index();

?>