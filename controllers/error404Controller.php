<?php

require_once 'BaseController.php';

/**
 * Error404 Controller
 * Controlador para manejar errores 404
 * Extiende BaseController siguiendo el patrón MVC
 */

class Error404Controller extends BaseController {
    
    public function __construct() {
        parent::__construct("error404");
        // Establecer el código de respuesta HTTP 404
        http_response_code(404);
    }
    
    /**
     * Método principal para mostrar el error 404
     */
    public function index() {
        // Configurar variables específicas del error 404
        $this->setViewData([
            "APP_SECTION" => "Página no encontrada",
            "ERROR_CODE" => "404",
            "ERROR_MESSAGE" => "La página que buscas no existe"
        ]);
        
        // Cargar recursos CSS básicos (usar base.css)
        $this->loadCSS([]);
        
        // Renderizar la vista
        $this->render();
    }
}

// Instanciar y ejecutar el controlador
$error404Controller = new Error404Controller();
$error404Controller->index();

?>