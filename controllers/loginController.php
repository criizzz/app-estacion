<?php

require_once 'BaseController.php';
require_once 'models/Usuarios.php';

/**
 * Login Controller
 * Controlador para el sistema de autenticación
 * Extiende BaseController siguiendo el patrón MVC
 */

class LoginController extends BaseController {
    
    private $usuarioModel;
    
    public function __construct() {
        parent::__construct("login");
        $this->usuarioModel = new Usuarios();
    }
    
    /**
     * Método principal para mostrar el login
     */
    public function index() {
        // Procesar login si se envía el formulario
        $this->processLogin();
        
        // Configurar variables específicas del login
        $this->setViewData([
            "APP_SECTION" => "Login",
            "CANT_USER" => $this->usuarioModel->getCant()
        ]);
        
        // Generar componente de tabla (ejemplo)
        $this->generateTableComponent();
        
        // Cargar recursos CSS específicos del login
        $this->loadCSS(['login']);
        
        // Renderizar la vista
        $this->render();
    }
    
    /**
     * Procesar intento de login
     */
    private function processLogin() {
        if (isset($_POST["btn_login"])) {
            $loginResult = $this->usuarioModel->login($_POST);
            
            if ($loginResult["errno"] == 202) {
                header("Location: ?slug=panel");
                exit();
            }
        }
    }
    
    /**
     * Generar componente de tabla (ejemplo de cómo manejar componentes)
     */
    private function generateTableComponent() {
        $tableTemplate = "<table border='1'>{{ ROWS }}</table>";
        
        $buffer_row = "";
        for ($i = 0; $i < 10; $i++) {
            $buffer_row .= "<tr><td>Fila $i</td></tr>";
        }
        
        $this->setViewData([
            "COMPONENT-TABLE" => $tableTemplate,
            "ROWS" => $buffer_row
        ]);
    }
}

// Instanciar y ejecutar el controlador
$loginController = new LoginController();
$loginController->index();

?>