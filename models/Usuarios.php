<?php 

require_once dirname(__DIR__) . '/librarys/MailSender.php';

class Usuarios extends DBAbstract
{
    private $mailSender;
    
    function __construct()
    {
        parent::__construct();
        $this->mailSender = new MailSender();
    }

    public function login($form){
        if(empty($form["txt_email"])){
            return ["errno" => 400, "error" => "Falta email"];
        }

        if(empty($form["txt_password"])){
            return ["errno" => 400, "error" => "Falta contraseña"];
        }

        if($form["txt_email"] == "admin-estacion" && $form["txt_password"] == "admin1234"){
            $_SESSION['user'] = [
                'email' => 'admin-estacion',
                'nombres' => 'Administrador',
                'id' => 0,
                'token' => 'admin-token'
            ];
            return ["errno" => 202, "error" => "Acceso valido", "redirect" => "administrator"];
        }

        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `email` = '".$form["txt_email"]."'");

        if(count($response) == 0){
            return ["errno" => 404, "error" => "Credenciales no válidas"];
        }

        $usuario = $response[0];

        if(!password_verify($form["txt_password"], $usuario["password"])){
            $this->enviarAlertaPasswordInvalida($usuario);
            return ["errno" => 403, "error" => "Credenciales no válidas"];
        }
        
        if ($usuario["activo"] == 0) {
            return ["errno" => 401, "error" => "Su usuario aún no se ha validado, revise su casilla de correo"];
        }

        if ($usuario["bloqueado"] == 1 || $usuario["recupero"] == 1) {
            return ["errno" => 402, "error" => "Su usuario está bloqueado, revise su casilla de correo"];
        }
        
        $_SESSION['user'] = [
            'email' => $usuario['email'],
            'nombres' => $usuario['nombres'],
            'id' => $usuario['id'],
            'token' => $usuario['token']
        ];
        
        $this->enviarNotificacionLogin($usuario);
        
        return ["errno" => 202, "error" => "Acceso valido"];
    }

    public function register($form){
        if(empty($form["txt_email"])){
            return ["errno" => 400, "error" => "Falta email"];
        }

        if(empty($form["txt_password"])){
            return ["errno" => 400, "error" => "Falta contraseña"];
        }

        if(empty($form["txt_confirm_password"])){
            return ["errno" => 400, "error" => "Debe repetir la contraseña"];
        }

        if($form["txt_password"] != $form["txt_confirm_password"]){
            return ["errno" => 400, "error" => "Las contraseñas no coinciden"];
        }

        if (!filter_var($form["txt_email"], FILTER_VALIDATE_EMAIL)) {
            return ["errno" => 400, "error" => "Email inválido"];
        }

        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `email` = '".$form["txt_email"]."'");

        if(count($response) > 0){
            return ["errno" => 409, "error" => "El email ya está registrado"];
        }

        $token = hash('sha256', uniqid() . $form["txt_email"] . time());
        $token_action = hash('sha256', uniqid() . $form["txt_email"] . time() . 'action');
        $password_hash = password_hash($form["txt_password"], PASSWORD_DEFAULT);

        $sql = "INSERT INTO `usuariosEstacion` (`email`, `password`, `activo`, `bloqueado`, `recupero`, `token`, `token_action`, `nombres`, `add_date`) VALUES ('".$form["txt_email"]."', '".$password_hash."', 0, 0, 0, '".$token."', '".$token_action."', '".$form["txt_email"]."', NOW())";
        
        $this->query($sql);
        $this->enviarEmailActivacion($form["txt_email"], $token_action);

        return ["errno" => 202, "error" => "Usuario registrado exitosamente. Hemos enviado un correo de verificacion. Por favor, revise su bandeja de entrada y haga clic en el enlace para activar su cuenta."];
    }

    public function validateUser($token_action) {
        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `token_action` = '$token_action' AND `activo` = 0");
        
        if(count($response) == 0){
            return ["errno" => 404, "error" => "El token no corresponde a un usuario"];
        }
        
        $usuario = $response[0];
        $this->query("UPDATE `usuariosEstacion` SET `activo` = 1, `token_action` = NULL, `active_date` = NOW() WHERE `id` = ".$usuario['id']);
        
        $this->enviarEmailUsuarioActivo($usuario['email']);
        
        return ["errno" => 202, "error" => "Usuario activado exitosamente"];
    }

    public function blockUser($token) {
        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `token` = '$token'");
        
        if(count($response) == 0){
            return ["errno" => 404, "error" => "El token no corresponde a un usuario"];
        }
        
        $usuario = $response[0];
        $token_action = hash('sha256', uniqid() . $usuario['email'] . time() . 'block');
        
        $this->query("UPDATE `usuariosEstacion` SET `bloqueado` = 1, `token_action` = '$token_action', `blocked_date` = NOW() WHERE `id` = ".$usuario['id']);
        
        // Cerrar sesión si está activa
        if (isset($_SESSION['user']) && $_SESSION['user']['token'] == $token) {
            session_destroy();
        }
        
        $this->enviarEmailUsuarioBloqueado($usuario['email'], $token_action);
        
        return ["errno" => 202, "error" => "Cuenta bloqueada exitosamente. Se ha cerrado la sesión activa."];
    }

    public function initiateRecovery($email) {
        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `email` = '$email'");
        
        if(count($response) == 0){
            return ["errno" => 404, "error" => "El email no se encuentra registrado"];
        }
        
        $usuario = $response[0];
        $token_action = hash('sha256', uniqid() . $email . time() . 'recovery');
        
        $this->query("UPDATE `usuariosEstacion` SET `recupero` = 1, `token_action` = '$token_action', `recover_date` = NOW() WHERE `id` = ".$usuario['id']);
        
        $this->enviarEmailRecuperacion($email, $token_action);
        
        return ["errno" => 202, "error" => "Se ha enviado un correo para restablecer su contraseña"];
    }

    public function resetPassword($token_action, $form) {
        /* Validar contraseña */
        if(empty($form["txt_password"])){
            return ["errno" => 400, "error" => "Falta contraseña"];
        }

        /* Validar repetir contraseña */
        if(empty($form["txt_password2"])){
            return ["errno" => 400, "error" => "Debe repetir la contraseña"];
        }

        /* Verificar que las contraseñas coincidan */
        if($form["txt_password"] != $form["txt_password2"]){
            return ["errno" => 400, "error" => "Las contraseñas no coinciden"];
        }

        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `token_action` = '".$token_action."'");
        
        if(count($response) == 0){
            return ["errno" => 404, "error" => "Token inválido"];
        }

        /* Hashear nueva contraseña */
        $password_hash = password_hash($form["txt_password"], PASSWORD_DEFAULT);
        
        /* Restablecer contraseña y ajustar estados según corresponda */
        if($response[0]["bloqueado"] == 1){
            $sql = "UPDATE `usuariosEstacion` SET `password` = '".$password_hash."', `token_action` = NULL, `bloqueado` = 0 WHERE `token_action` = '".$token_action."'";
        } else if($response[0]["recupero"] == 1){
            $sql = "UPDATE `usuariosEstacion` SET `password` = '".$password_hash."', `token_action` = NULL, `recupero` = 0 WHERE `token_action` = '".$token_action."'";
        }
        $this->query($sql);

        /* Enviar email de confirmación */
        $this->enviarEmailPasswordRestablecida($response[0]);

        return ["errno" => 202, "error" => "Contraseña restablecida exitosamente"];
    }

    public function getUserByTokenAction($token_action) {
        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `token_action` = '$token_action'");
        return count($response) > 0 ? $response[0] : null;
    }

    public function validateResetToken($token_action) {
        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `token_action` = '".$token_action."' AND (`bloqueado` = 1 OR `recupero` = 1)");
        
        if(count($response) == 0){
            return ["errno" => 404, "error" => "Token inválido o expirado"];
        }

        return ["errno" => 202, "error" => "Token válido"];
    }

    private function enviarEmailActivacion($email, $token_action) {
        $contenido = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #2563eb;">Bienvenido a Sentinel</h2>
            <p>Gracias por registrarte. Para activar tu cuenta, haz clic en el siguiente boton:</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="https://mattprofe.com.ar/alumno/9900/Sentinel/?slug=validate&token_action=' . $token_action . '" 
                   style="background-color: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                   Click aqui para activar tu usuario
                </a>
            </div>
            <p style="color: #666; font-size: 14px;">Si no puedes hacer clic en el boton, copia y pega este enlace en tu navegador:<br>
            https://mattprofe.com.ar/alumno/9900/Sentinel/?slug=validate&token_action=' . $token_action . '</p>
        </div>';
        
        $this->mailSender->send($email, 'Bienvenido a Sentinel - Activa tu cuenta', $contenido);
    }

    private function enviarNotificacionLogin($usuario) {
        $clientInfo = $this->mailSender->getClientInfo();
        
        $contenido = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #16a34a;">Acceso Exitoso</h2>
            <p>Se ha iniciado sesion en tu cuenta con los siguientes detalles:</p>
            <ul>
                <li><strong>IP:</strong> ' . $clientInfo['ip'] . '</li>
                <li><strong>Sistema Operativo:</strong> ' . $clientInfo['os'] . '</li>
                <li><strong>Navegador:</strong> ' . $clientInfo['browser'] . '</li>
                <li><strong>Fecha:</strong> ' . date('d/m/Y H:i:s') . '</li>
            </ul>
            <p>Si no fuiste tu quien inicio sesion, haz clic en el siguiente boton:</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="https://mattprofe.com.ar/alumno/9900/Sentinel/?slug=blocked&token=' . $usuario['token'] . '" 
                   style="background-color: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                   No fui yo, bloquear cuenta
                </a>
            </div>
        </div>';
        
        $this->mailSender->send($usuario['email'], 'Acceso a tu cuenta de Sentinel', $contenido);
    }

    private function enviarAlertaPasswordInvalida($usuario) {
        $clientInfo = $this->mailSender->getClientInfo();
        
        $contenido = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #dc2626;">Alerta de Seguridad</h2>
            <p>Se detecto un intento fallido de acceso a tu cuenta con los siguientes detalles:</p>
            <ul>
                <li><strong>IP:</strong> ' . $clientInfo['ip'] . '</li>
                <li><strong>Sistema Operativo:</strong> ' . $clientInfo['os'] . '</li>
                <li><strong>Navegador:</strong> ' . $clientInfo['browser'] . '</li>
                <li><strong>Fecha:</strong> ' . date('d/m/Y H:i:s') . '</li>
            </ul>
            <p>Si no fuiste tu quien intento acceder, haz clic en el siguiente boton:</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="https://mattprofe.com.ar/alumno/9900/Sentinel/?slug=blocked&token=' . $usuario['token'] . '" 
                   style="background-color: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                   No fui yo, bloquear cuenta
                </a>
            </div>
        </div>';
        
        $this->mailSender->send($usuario['email'], 'Alerta de Seguridad - Sentinel', $contenido);
    }

    private function enviarEmailUsuarioActivo($email) {
        $contenido = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #16a34a;">Cuenta Activada</h2>
            <p>Tu cuenta ha sido activada exitosamente. Ya puedes iniciar sesion en Sentinel.</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="https://mattprofe.com.ar/alumno/9900/Sentinel/?slug=login" 
                   style="background-color: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                   Iniciar Sesion
                </a>
            </div>
        </div>';
        
        $this->mailSender->send($email, 'Cuenta activada - Sentinel', $contenido);
    }

    private function enviarEmailUsuarioBloqueado($email, $token_action) {
        $contenido = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #dc2626;">Cuenta Bloqueada</h2>
            <p>Tu cuenta ha sido bloqueada por seguridad. Para cambiar tu contrasena y desbloquear tu cuenta, haz clic en el siguiente boton:</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="https://mattprofe.com.ar/alumno/9900/Sentinel/?slug=reset&token_action=' . $token_action . '" 
                   style="background-color: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                   Click aqui para cambiar contrasena
                </a>
            </div>
        </div>';
        
        $this->mailSender->send($email, 'Cuenta bloqueada - Sentinel', $contenido);
    }

    private function enviarEmailRecuperacion($email, $token_action) {
        $contenido = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #2563eb;">Restablecimiento de Contrasena</h2>
            <p>Has solicitado restablecer tu contrasena. Haz clic en el siguiente boton para continuar:</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="https://mattprofe.com.ar/alumno/9900/Sentinel/?slug=reset&token_action=' . $token_action . '" 
                   style="background-color: #2563eb; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                   Click aqui para restablecer contrasena
                </a>
            </div>
            <p style="color: #666; font-size: 14px;">Si no solicitaste este cambio, ignora este correo.</p>
        </div>';
        
        $this->mailSender->send($email, 'Restablecimiento de contrasena - Sentinel', $contenido);
    }

    private function enviarEmailPasswordRestablecida($usuario) {
        $clientInfo = $this->mailSender->getClientInfo();
        
        $contenido = '
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;">
            <h2 style="color: #16a34a;">Contrasena Restablecida</h2>
            <p>Tu contrasena ha sido restablecida exitosamente con los siguientes detalles:</p>
            <ul>
                <li><strong>IP:</strong> ' . $clientInfo['ip'] . '</li>
                <li><strong>Sistema Operativo:</strong> ' . $clientInfo['os'] . '</li>
                <li><strong>Navegador:</strong> ' . $clientInfo['browser'] . '</li>
                <li><strong>Fecha:</strong> ' . date('d/m/Y H:i:s') . '</li>
            </ul>
            <p>Si no fuiste tu quien cambio la contrasena, haz clic en el siguiente boton:</p>
            <div style="text-align: center; margin: 30px 0;">
                <a href="https://mattprofe.com.ar/alumno/9900/Sentinel/?slug=blocked&token=' . $usuario['token'] . '" 
                   style="background-color: #dc2626; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;">
                   No fui yo, bloquear cuenta
                </a>
            </div>
        </div>';
        
        $this->mailSender->send($usuario['email'], 'Contrasena restablecida - Sentinel', $contenido);
    }
}

?>