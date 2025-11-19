<?php

require_once 'BaseController.php';

/**
 * Estacion Controller
 * Controlador para mostrar datos de una estación específica
 * Extiende BaseController siguiendo el patrón MVC
 */

class EstacionController extends BaseController {
    
    public function __construct() {
        parent::__construct("estacion");
    }
    
    /**
     * Método principal para mostrar la estación
     */
    public function index() {
        // Obtener y validar el ID de la estación
        $chipId = $this->getChipId();
        
        // Configurar variables específicas de la estación
        $this->setViewData([
            "APP_SECTION" => "Estación",
            "CHIP_ID" => $chipId
        ]);
        
        // Cargar recursos CSS específicos de estaciones
        $this->loadCSS(['estaciones']);
        
        // Renderizar la vista
        $this->render();
    }
    
    /**
     * Obtener y validar el ID del chip
     */
    private function getChipId() {
        if (!isset($_GET['chipid'])) {
            // Redirigir al panel si no hay chipid
            header("Location: ?slug=panel");
            exit();
        }
        
        $chipId = filter_var($_GET['chipid'], FILTER_SANITIZE_STRING);
        
        if (empty($chipId)) {
            header("Location: ?slug=panel");
            exit();
        }
        
        return $chipId;
    }
}

// Instanciar y ejecutar el controlador
$estacionController = new EstacionController();
$estacionController->index();

?>