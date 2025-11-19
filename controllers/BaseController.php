<?php

require_once dirname(__DIR__) . '/config/config.php';

/**
 * Base Controller
 * Controlador base que contiene funcionalidad común para todos los controladores
 * Implementa el patrón MVC y principios SOLID
 */

abstract class BaseController {
    
    protected $tpl;
    protected $viewName;
    
    public function __construct($viewName) {
        $this->viewName = $viewName;
        $this->tpl = new Enano($viewName);
        $this->initializeCommonVariables();
    }
    
    /**
     * Inicializar variables comunes para todas las vistas
     */
    protected function initializeCommonVariables() {
        // Variables comunes de la aplicación
        $commonVars = [
            "APP_NAME" => APP_NAME,
            "APP_DESCRIPTION" => APP_DESCRIPTION,
            "APP_AUTHOR" => APP_AUTHOR,
            "APP_URL" => APP_URL,
            "APP_VERSION" => APP_VERSION
        ];
        
        // Variables de tema
        $themeVars = getThemeConfig();
        
        // Combinar y asignar todas las variables
        $this->tpl->assignVar(array_merge($commonVars, $themeVars));
    }
    
    /**
     * Cargar archivos CSS específicos
     */
    protected function loadCSS($cssFiles = []) {
        $cssLinks = "";
        foreach ($cssFiles as $cssFile) {
            $cssLinks .= '<link rel="stylesheet" href="./static/css/' . $cssFile . '.css">' . "\n    ";
        }
        $this->tpl->assignVar(["CSS_FILES" => $cssLinks]);
    }
    
    /**
     * Cargar archivos JS específicos
     */
    protected function loadJS($jsFiles = []) {
        $jsLinks = "";
        foreach ($jsFiles as $jsFile) {
            $jsLinks .= '<script src="./static/js/' . $jsFile . '.js"></script>' . "\n    ";
        }
        $this->tpl->assignVar(["JS_FILES" => $jsLinks]);
    }
    
    /**
     * Asignar variables a la vista
     */
    protected function setViewData($data = []) {
        $this->tpl->assignVar($data);
    }
    
    /**
     * Renderizar la vista
     */
    protected function render() {
        $this->tpl->printToScreen();
    }
    
    /**
     * Método abstracto que debe ser implementado por cada controlador
     */
    abstract public function index();
}

?>