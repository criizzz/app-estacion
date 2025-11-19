<?php

require_once 'BaseController.php';

/**
 * Landing Controller
 * Controlador para la página de inicio
 * Extiende BaseController siguiendo el patrón MVC
 */

class LandingController extends BaseController {
    
    public function __construct() {
        parent::__construct("landing");
    }
    
    /**
     * Método principal para mostrar la página de inicio
     */
    public function index() {
        // Configurar variables específicas del landing
        $this->setViewData([
            "APP_SECTION" => "Bienvenido"
        ]);
        
        // Cargar recursos CSS específicos del landing
        $this->loadCSS(['landing']);
        
        // Renderizar la vista
        $this->render();
    }
}

// Instanciar y ejecutar el controlador
$landingController = new LandingController();
$landingController->index();

?>