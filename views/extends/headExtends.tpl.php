<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ APP_SECTION }} - {{ APP_NAME }}</title>

    <meta property="og:description" content="{{ APP_DESCRIPTION }}">


	<!-- Primary Meta Tags -->
	<meta name="title" content="{{ APP_NAME }}">
	<meta name="description" content="{{ APP_DESCRIPTION }}">
	
	<meta name="author" content="{{ APP_AUTHOR }}">
	<!-- <meta name="reply-to" content="elmattprofe@gmail.com">
	<link rev="made" href="mailto:elmattprofe@gmail.com">
	<meta name="keywords" content="Matias Baez,matias baez,mattprofe,MattProfe,Matt Profe,matt profe,programación,programacion,robotica,robótica,informática,informatica,desarrollo,web"> -->
	<meta name="Resource-type" content="Document">
	<meta name="DateCreated" content="Thu, 22 September 2020 00:00:00 GMT+3">

	<!-- Open Graph / Facebook -->
	<meta property="og:type" content="website">
	<meta property="og:url" content="{{ APP_URL }}">
	<meta property="og:title" content="{{ APP_NAME }}">
	<meta property="og:description" content="{{ APP_DESCRIPTION }}">
	<meta property="og:image" content="{{ APP_URL }}/img/hero.jpeg">


    <!-- CSS Base -->
    <link rel="stylesheet" href="./static/css/base.css">
    
    <!-- CSS específico por página -->
    {{ CSS_FILES }}
    
    <!-- Variables dinámicas -->
    <style>
        :root {
            --fondo-pagina: {{ FONDO_PAGINA }};
            --texto-principal: {{ TEXTO_PRINCIPAL }};
            --color-texto: {{ TEXTO_PRINCIPAL }};
            --fondo-header-gradiente-inicio: {{ FONDO_HEADER_GRADIENTE_INICIO }};
            --fondo-header-gradiente-fin: {{ FONDO_HEADER_GRADIENTE_FIN }};
            --texto-invertido: {{ TEXTO_INVERTIDO }};
            --texto-hover-nav: {{ TEXTO_HOVER_NAV }};
            --fondo-boton: {{ FONDO_BOTON }};
            --fondo-boton-hover: {{ FONDO_BOTON_HOVER }};
            --fondo-seccion-clara: {{ FONDO_SECCION_CLARA }};
            --fondo-tarjeta: {{ FONDO_TARJETA }};
            --titulo-tarjeta: {{ TITULO_TARJETA }};
            --fondo-footer: {{ FONDO_FOOTER }};
            --sombra-suave: {{ SOMBRA_SUAVE }};
            --sombra-muy-suave: {{ SOMBRA_MUY_SUAVE }};
        }
    </style>
</head>

<header class="header">
    <div>
        <div class="header-content-wrapper">
            <a href="http://mattprofe.com.ar/alumno/9900/Sentinel/"  class="logo">
                <svg width="40" height="40" viewBox="0 0 108 108" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="108" height="108" rx="20" fill="#C9E5FF"/>
                    <rect y="53.9209" width="76.2558" height="76.2558" transform="rotate(-45 0 53.9209)" fill="#0874DE"/>
                    <path d="M14 54.1711L54.171 14.0002L54.171 52.7818L54.171 94.3421L14 54.1711Z" fill="#E6F6FF"/>
                </svg>
                <span class="logo-text">{{ APP_NAME }}</span>
            </a>
            <div class="header-actions">
                <button id="back-to-stations" onclick="showStationSelection()" style="display: none; margin-right: 10px; padding: 8px 16px; border: none; border-radius: 8px; background: var(--fondo-boton); color: var(--texto-invertido); cursor: pointer;">← Cambiar Estación</button>
                <?php if (isset($_SESSION['user_id'])): ?>
                <a href="?slug=logout" style="margin-right: 10px; padding: 8px 16px; border: none; border-radius: 8px; background: var(--fondo-boton); color: var(--texto-invertido); text-decoration: none;">Cerrar Sesión</a>
                <?php endif; ?>
                <button class="theme-toggle" onclick="toggleTheme()">🌙</button>
            </div>
        </div>
    </div>
</header>