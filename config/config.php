<?php

/**
 * Archivo de configuración principal
 * Centraliza todas las configuraciones de la aplicación
 */

// Configuración de la aplicación
if (!defined('APP_NAME')) define('APP_NAME', $_ENV['APP_NAME'] ?? 'Sentinel');
if (!defined('APP_DESCRIPTION')) define('APP_DESCRIPTION', $_ENV['APP_DESCRIPTION'] ?? 'Sistema de Monitoreo Meteorológico');
if (!defined('APP_AUTHOR')) define('APP_AUTHOR', $_ENV['APP_AUTHOR'] ?? 'Sentinel Team');
if (!defined('APP_VERSION')) define('APP_VERSION', '1.0.0');
if (!defined('APP_URL')) define('APP_URL', $_ENV['APP_URL'] ?? 'https://mattprofe.com.ar/alumno/9900/Sentinel/');

// Configuración de rutas
define('BASE_PATH', dirname(__DIR__));
define('CONTROLLERS_PATH', BASE_PATH . '/controllers/');
define('MODELS_PATH', BASE_PATH . '/models/');
define('VIEWS_PATH', BASE_PATH . '/views/');
define('STATIC_PATH', BASE_PATH . '/static/');

// Configuración de CSS por defecto
define('DEFAULT_CSS_FILES', ['base']);

// Configuración de temas
$themeConfig = [
    'light' => [
        'FONDO_PAGINA' => '#f8fafc',
        'TEXTO_PRINCIPAL' => '#1e293b',
        'FONDO_HEADER_GRADIENTE_INICIO' => '#3b82f6',
        'FONDO_HEADER_GRADIENTE_FIN' => '#1d4ed8',
        'TEXTO_INVERTIDO' => '#ffffff',
        'TEXTO_HOVER_NAV' => '#60a5fa',
        'FONDO_BOTON' => '#3b82f6',
        'FONDO_BOTON_HOVER' => '#2563eb',
        'FONDO_SECCION_CLARA' => '#f1f5f9',
        'FONDO_TARJETA' => '#ffffff',
        'TITULO_TARJETA' => '#1e293b',
        'FONDO_FOOTER' => '#1e293b',
        'SOMBRA_SUAVE' => 'rgba(0, 0, 0, 0.1)',
        'SOMBRA_MUY_SUAVE' => 'rgba(0, 0, 0, 0.05)'
    ]
];

// Función para obtener configuración de tema
function getThemeConfig($theme = 'light') {
    global $themeConfig;
    return $themeConfig[$theme] ?? $themeConfig['light'];
}

?>