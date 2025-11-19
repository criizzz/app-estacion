<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa de Clientes - {{ APP_NAME }}</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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
            height: 100vh;
            overflow: hidden;
        }
        
        .header {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1000;
        }
        
        .back-btn {
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .back-btn:hover {
            background: #45a049;
        }
        
        #map {
            height: 100vh;
            width: 100vw;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="?slug=administrator" class="back-btn">Volver</a>
    </div>
    
    <div id="map"></div>
    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([-34.6037, -58.3816], 2);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        fetch('?slug=api&list-clients-location')
            .then(response => response.text())
            .then(text => {
                console.log('Texto recibido:', text);
                let cleanText = text.replace(/&quot;/g, '"');
                cleanText = cleanText.replace(/&#39;/g, "'");
                cleanText = cleanText.replace(/^\|/, '');
                cleanText = cleanText.trim();
                console.log('Texto limpio:', cleanText);
                
                try {
                    const data = JSON.parse(cleanText);
                    console.log('Datos parseados:', data);
                    
                    if (data.length === 0) {
                        alert('No hay datos para mostrar');
                        return;
                    }
                    
                    data.forEach((client, index) => {
                        console.log(`Cliente ${index}:`, client);
                        const lat = parseFloat(client.latitud);
                        const lng = parseFloat(client.longitud);
                        console.log(`Coordenadas: ${lat}, ${lng}`);
                        
                        if (!isNaN(lat) && !isNaN(lng)) {
                            const marker = L.marker([lat, lng]).addTo(map);
                            marker.bindPopup(`
                                <b>IP:</b> ${client.ip}<br>
                                <b>Accesos:</b> ${client.cantidad_accesos}
                            `);
                            console.log('Marcador agregado');
                        } else {
                            console.log('Coordenadas inválidas');
                        }
                    });
                    
                    setTimeout(() => {
                        map.setView([-34.47509, -58.753746], 10);
                    }, 1000);
                    
                } catch (e) {
                    console.error('Error parseando JSON:', e);
                    alert('Error parseando datos: ' + e.message);
                }
            })
            .catch(error => {
                console.error('Error cargando datos:', error);
                alert('Error de red: ' + error.message);
            });
    </script>
</body>
</html>