<?php 

class Usuarios extends DBAbstract
{
    public $email;
    
    function __construct()
    {
        parent::__construct();
        $this->email = "";
    }

    public function login($form){
        if($form["txt_email"]==""){
            return ["errno" => 400, "error" => "Falta email"];
        }

        if($form["txt_password"]==""){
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

        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `email` LIKE '".$form["txt_email"]."'");

        if(count($response) == 0){
            return ["errno" => 404, "error" => "Credenciales no válidas"];
        }

        if(!password_verify($form["txt_password"], $response[0]["password"])){
            $this->enviarAlertaPasswordInvalida($response[0]);
            return ["errno" => 403, "error" => "Credenciales no válidas"];
        }
        


        if ($response[0]["bloqueado"] == 1 || $response[0]["recupero"] == 1) {
            return ["errno" => 400, "error" => "Su usuario está bloqueado, revise su casilla de correo"];
        }

        $this->email = $form["txt_email"];
        
        $_SESSION['user'] = [
            'email' => $response[0]['email'],
            'nombres' => $response[0]['nombres'],
            'id' => $response[0]['id'],
            'token' => $response[0]['token']
        ];
        
        $this->enviarNotificacionLogin($response[0]);
        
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

        $response = $this->query("SELECT * FROM `usuariosEstacion` WHERE `email` LIKE '".$form["txt_email"]."'");

        if(count($response) > 0){
            return ["errno" => 409, "error" => "El email ya está registrado"];
        }

        $token = hash('sha256', uniqid() . $form["txt_email"] . time());
        $token_action = hash('sha256', uniqid() . $form["txt_email"] . time() . 'action');
        $password_hash = password_hash($form["txt_password"], PASSWORD_DEFAULT);

        $sql = "INSERT INTO `usuariosEstacion` (`email`, `password`, `activo`, `bloqueado`, `recupero`, `token`, `token_action`, `nombres`, `add_date`) VALUES ('".$form["txt_email"]."', '".$password_hash."', 1, 0, 0, '".$token."', '".$token_action."', '".$form["txt_email"]."', NOW())";
        
        $this->query($sql);

        return ["errno" => 202, "error" => "Usuario registrado exitosamente."];
    }

    private function enviarEmailActivacion($email, $token_action) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, 'https://mattprofe.com.ar/alumno/9900/mp-mailer-master/sendmail.php');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'destinatario' => $email,
            'motivo' => 'Bienvenido a ' . APP_NAME . ' - Activa tu cuenta',
            'contenido' => '<h2>¡Bienvenido a ' . APP_NAME . '!</h2><p>Para activar tu cuenta, haz clic <a href="' . APP_URL . '?slug=validate&token_action=' . $token_action . '">aquí</a></p>',
            'send' => 'mail'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        curl_exec($ch);
        curl_close($ch);
    }

    private function enviarNotificacionLogin($usuario) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, 'https://mattprofe.com.ar/alumno/9900/mp-mailer-master/sendmail.php');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'destinatario' => $usuario['email'],
            'motivo' => 'Acceso a tu cuenta de ' . APP_NAME,
            'contenido' => '<h2>Acceso Exitoso</h2><p>Se ha iniciado sesión en tu cuenta. Si no fuiste tú, <a href="' . APP_URL . '?slug=blocked&token=' . $usuario['token'] . '">bloquea tu cuenta</a></p>',
            'send' => 'mail'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        curl_exec($ch);
        curl_close($ch);
    }

    private function enviarAlertaPasswordInvalida($usuario) {
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, 'https://mattprofe.com.ar/alumno/9900/mp-mailer-master/sendmail.php');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'destinatario' => $usuario['email'],
            'motivo' => 'Alerta de Seguridad - ' . APP_NAME,
            'contenido' => '<h2>Intento de Acceso Detectado</h2><p>Se detectó un intento fallido de acceso. Si no fuiste tú, <a href="' . APP_URL . '?slug=blocked&token=' . $usuario['token'] . '">bloquea tu cuenta</a></p>',
            'send' => 'mail'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        curl_exec($ch);
        curl_close($ch);
    }
}

?>