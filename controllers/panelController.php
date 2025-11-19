<?php

require_once 'BaseController.php';

/**
 * Panel Controller
 * Controlador para el panel de inteligencia meteorológica
 * Extiende BaseController siguiendo el patrón MVC
 */

class PanelController extends BaseController {
    
    public function __construct() {
        parent::__construct("panel");
    }
    
    /**
     * Método principal para mostrar el panel
     */
    public function index() {
        // Configurar variables específicas del panel
        $this->setViewData([
            "APP_SECTION" => "Panel de Inteligencia Meteorológica"
        ]);
        
        // Cargar recursos CSS específicos del panel
        $this->loadCSS(['panel']);
        
        // Renderizar la vista
        $this->render();
    }
}

// Instanciar y ejecutar el controlador
$panelController = new PanelController();
$panelController->index();

?>