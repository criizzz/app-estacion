# Sentinel - Sistema de Monitoreo Meteorológico

## Estructura MVC Mejorada

Este proyecto ahora sigue una arquitectura MVC (Model-View-Controller) bien estructurada con las siguientes mejoras:

### 📁 Estructura de Directorios

```
Sentinel/
├── config/                # Configuraciones centralizadas
│   └── config.php         # Configuración principal
├── controllers/           # Controladores (Lógica de aplicación)
│   ├── BaseController.php # Controlador base
│   ├── panelController.php
│   ├── landingController.php
│   ├── loginController.php
│   ├── estacionController.php
│   └── error404Controller.php
├── models/               # Modelos (Lógica de negocio)
│   ├── DBAbstract.php
│   └── Usuarios.php
├── views/                # Vistas (Presentación)
│   ├── extends/
│   │   ├── headExtends.tpl.php
│   │   └── footerExtends.tpl.php
│   └── *.tpl.php
├── static/               # Recursos estáticos
│   ├── css/             # Hojas de estilo separadas
│   │   ├── base.css     # Estilos base comunes
│   │   ├── panel.css    # Estilos específicos del panel
│   │   ├── landing.css  # Estilos del landing
│   │   ├── login.css    # Estilos del login
│   │   └── estaciones.css
│   └── js/              # JavaScript
└── librarys/            # Librerías
```

### 🏗️ Arquitectura MVC

#### **Controladores (Controllers)**
- **BaseController**: Controlador abstracto que implementa funcionalidad común
- **Principios aplicados**: DRY, SOLID, Template Method Pattern
- **Responsabilidades**: 
  - Manejo de vistas
  - Carga de recursos CSS/JS
  - Variables comunes
  - Lógica de aplicación

#### **Modelos (Models)**
- Manejan la lógica de negocio y acceso a datos
- Separados de la lógica de presentación
- Reutilizables entre controladores

#### **Vistas (Views)**
- **Separación completa** de HTML y CSS
- Sistema de plantillas con `@extends`
- CSS modular por página
- Variables dinámicas para temas

### ✨ Mejores Prácticas Implementadas

#### **1. Separación de Responsabilidades**
- ❌ **Antes**: CSS embebido en HTML
- ✅ **Ahora**: CSS en archivos separados por módulo

#### **2. Principio DRY (Don't Repeat Yourself)**
- BaseController elimina código duplicado
- Configuración centralizada
- Estilos base reutilizables

#### **3. Principios SOLID**
- **S**: Cada controlador tiene una responsabilidad específica
- **O**: BaseController es extensible sin modificación
- **L**: Los controladores son intercambiables
- **I**: Interfaces específicas para cada funcionalidad
- **D**: Dependencias inyectadas, no hardcodeadas

#### **4. Organización de CSS**
```css
base.css        → Estilos comunes (reset, variables, layout)
panel.css       → Específico del dashboard
landing.css     → Específico de la página principal
login.css       → Específico del formulario de login
```

#### **5. Sistema de Configuración**
- Variables centralizadas en `config/config.php`
- Temas configurables
- Constantes para rutas y configuraciones

### 🎨 Sistema de Temas

El sistema ahora soporta temas configurables:

```php
// En config.php
$themeConfig = [
    'light' => [
        'FONDO_PAGINA' => '#f8fafc',
        'TEXTO_PRINCIPAL' => '#1e293b',
        // ... más variables
    ]
];
```

### 🚀 Cómo Usar

#### **Crear un Nuevo Controlador**
```php
<?php
require_once 'BaseController.php';

class MiControlador extends BaseController {
    public function __construct() {
        parent::__construct("miVista");
    }
    
    public function index() {
        $this->setViewData(['titulo' => 'Mi Página']);
        $this->loadCSS(['miEstilo']);
        $this->render();
    }
}
```

#### **Agregar CSS Específico**
1. Crear archivo en `static/css/miEstilo.css`
2. Usar `$this->loadCSS(['miEstilo'])` en el controlador
3. El CSS se carga automáticamente en la vista

### 📋 Beneficios de la Nueva Estructura

1. **Mantenibilidad**: Código más fácil de mantener y actualizar
2. **Escalabilidad**: Fácil agregar nuevas funcionalidades
3. **Reutilización**: Componentes reutilizables
4. **Separación**: HTML, CSS y PHP completamente separados
5. **Consistencia**: Estructura uniforme en todos los módulos
6. **Performance**: Carga optimizada de recursos

### 🔧 Próximas Mejoras Sugeridas

- [ ] Implementar autoloader para clases
- [ ] Agregar sistema de routing más robusto
- [ ] Implementar middleware para autenticación
- [ ] Agregar sistema de cache
- [ ] Implementar validación de formularios centralizada
- [ ] Agregar logging system

---

**Versión**: 1.0.0  
**Autor**: Sentinel Team  
**Arquitectura**: MVC con mejores prácticas