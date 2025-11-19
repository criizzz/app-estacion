<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - {{ APP_NAME }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #1a1a1a;
            color: #fff;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        h1 {
            color: #4CAF50;
        }
        
        .logout-btn {
            background: #f44336;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .logout-btn:hover {
            background: #d32f2f;
        }
        
        .admin-panel {
            background: #2d2d2d;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }
        
        .map-btn {
            background: #2196F3;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 30px;
            font-size: 16px;
        }
        
        .map-btn:hover {
            background: #1976D2;
        }
        
        .counters {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .counter {
            background: #3d3d3d;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
        }
        
        .counter h3 {
            color: #4CAF50;
            margin-bottom: 10px;
        }
        
        .counter .number {
            font-size: 2em;
            font-weight: bold;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Panel de Administración</h1>
            <a href="?slug=logout" class="logout-btn">Cerrar Sesión</a>
        </div>
        
        <div class="admin-panel">
            <a href="?slug=map" class="map-btn">Mapa de Clientes</a>
            
            <div class="counters">
                <div class="counter">
                    <h3>Usuarios Registrados</h3>
                    <div class="number">{{ USER_COUNT }}</div>
                </div>
                
                <div class="counter">
                    <h3>Cantidad de Clientes</h3>
                    <div class="number">{{ CLIENT_COUNT }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>