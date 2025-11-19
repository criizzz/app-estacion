<?php

require_once 'BaseController.php';
require_once 'models/Auth.php';
require_once 'librarys/Mailer.php';

class RecoveryController extends BaseController {
    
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
        
        parent::__construct("recovery");
    }
    
    public function index() {
        $error = '';
        $success = '';
        
        if (isset($_POST["btn_recovery"])) {
            $email = $_POST["txt_email"] ?? '';
            
            if (empty($email)) {
                $error = "El email es requerido";
            } else {
                $user = $this->auth->getUserByEmail($email);
                
                if (!$user) {
                    header("Location: ?slug=recovery&error=" . urlencode("El email no se encuentra registrado"));
                    exit();
                } else {
                    $result = $this->auth->initiateRecovery($email);
                    
                    if ($result['success']) {
                        // Send recovery email
                        $this->mailer->sendPasswordRecovery($email, $result['token_action']);
                        header("Location: ?slug=recovery&success=" . urlencode("Se ha enviado un correo con instrucciones para restablecer tu contraseña."));
                        exit();
                    } else {
                        header("Location: ?slug=recovery&error=" . urlencode("Error al procesar la solicitud. Intenta nuevamente."));
                        exit();
                    }
                }
            }
        }
        
        $this->setViewData([
            "APP_SECTION" => "Recuperar Contraseña",
            "ERROR_MESSAGE" => $error,
            "SUCCESS_MESSAGE" => $success
        ]);
        
        $this->loadCSS(['login']);
        $this->render();
    }
}

$recoveryController = new RecoveryController();
$recoveryController->index();

?>