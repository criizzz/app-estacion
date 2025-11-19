<?php

require_once 'MailSender.php';

class Mailer {
    private $mailSender;
    
    public function __construct() {
        // Cargar configuración de correo
        $config = require __DIR__ . '/../config/mail.php';
        $this->mailSender = new MailSender($config);
    }
    
    public function sendEmail($to, $subject, $body) {
        try {
            $result = $this->mailSender->send($to, $subject, $body, true);
            return $result['errno'] === 0;
        } catch (Exception $e) {
            error_log("Mailer Error: " . $e->getMessage());
            return false;
        }
    }
    
    public function sendLoginNotification($email, $ip, $userAgent, $token) {
        $subject = "Nuevo inicio de sesión - Sentinel";
        $body = "
        <h2>Nuevo inicio de sesión detectado</h2>
        <p>Se ha iniciado sesión en tu cuenta desde:</p>
        <ul>
            <li><strong>IP:</strong> {$ip}</li>
            <li><strong>Navegador:</strong> {$userAgent}</li>
            <li><strong>Fecha:</strong> " . date('Y-m-d H:i:s') . "</li>
        </ul>
        <p>Si no fuiste tú, haz clic en el siguiente botón:</p>
        <a href='" . APP_URL . "?slug=blocked&token={$token}' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>No fui yo, bloquear cuenta</a>
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
    
    public function sendInvalidPasswordAlert($email, $ip, $userAgent, $token) {
        $subject = "Intento de acceso con contraseña inválida - Sentinel";
        $body = "
        <h2>Intento de acceso detectado</h2>
        <p>Se intentó acceder a tu cuenta con una contraseña incorrecta desde:</p>
        <ul>
            <li><strong>IP:</strong> {$ip}</li>
            <li><strong>Navegador:</strong> {$userAgent}</li>
            <li><strong>Fecha:</strong> " . date('Y-m-d H:i:s') . "</li>
        </ul>
        <p>Si no fuiste tú, haz clic en el siguiente botón:</p>
        <a href='" . APP_URL . "?slug=blocked&token={$token}' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>No fui yo, bloquear cuenta</a>
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
    
    public function sendWelcomeEmail($email, $tokenAction) {
        $subject = "Bienvenido a Sentinel - Activa tu cuenta";
        $body = "
        <h2>¡Bienvenido a Sentinel!</h2>
        <p>Gracias por registrarte en nuestro sistema de monitoreo meteorológico.</p>
        <p>Para activar tu cuenta, haz clic en el siguiente botón:</p>
        <a href='" . APP_URL . "?slug=validate&token_action={$tokenAction}' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Click aquí para activar tu usuario</a>
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
    
    public function sendAccountActivated($email) {
        $subject = "Cuenta activada - Sentinel";
        $body = "
        <h2>¡Tu cuenta ha sido activada!</h2>
        <p>Ya puedes iniciar sesión en Sentinel con tu email y contraseña.</p>
        <a href='" . APP_URL . "?slug=login' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Iniciar sesión</a>
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
    
    public function sendPasswordRecovery($email, $tokenAction) {
        $subject = "Recuperación de contraseña - Sentinel";
        $body = "
        <h2>Recuperación de contraseña</h2>
        <p>Has solicitado restablecer tu contraseña.</p>
        <p>Haz clic en el siguiente botón para continuar:</p>
        <a href='" . APP_URL . "?slug=reset&token_action={$tokenAction}' style='background: #ffc107; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Click aquí para restablecer contraseña</a>
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
    
    public function sendAccountBlocked($email, $tokenAction) {
        $subject = "Cuenta bloqueada - Sentinel";
        $body = "
        <h2>Tu cuenta ha sido bloqueada</h2>
        <p>Tu cuenta ha sido bloqueada por seguridad.</p>
        <p>Para cambiar tu contraseña y desbloquear tu cuenta, haz clic en el siguiente botón:</p>
        <a href='" . APP_URL . "?slug=reset&token_action={$tokenAction}' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Click aquí para cambiar contraseña</a>
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
    
    public function sendPasswordReset($email, $ip, $userAgent, $token) {
        $subject = "Contraseña restablecida - Sentinel";
        $body = "
        <h2>Contraseña restablecida</h2>
        <p>Tu contraseña ha sido restablecida desde:</p>
        <ul>
            <li><strong>IP:</strong> {$ip}</li>
            <li><strong>Navegador:</strong> {$userAgent}</li>
            <li><strong>Fecha:</strong> " . date('Y-m-d H:i:s') . "</li>
        </ul>
        <p>Si no fuiste tú, haz clic en el siguiente botón:</p>
        <a href='" . APP_URL . "?slug=blocked&token={$token}' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>No fui yo, bloquear cuenta</a>
        ";
        
        return $this->sendEmail($email, $subject, $body);
    }
}

?>