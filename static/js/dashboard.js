// Dashboard JavaScript for weather data
let weatherData = {
    temperature: [],
    humidity: [],
    wind: [],
    pressure: [],
    fireRisk: [],
    timestamps: []
};

let charts = {};
let selectedStation = null;
let dataUpdateInterval = null;

// Initialize dashboard
document.addEventListener('DOMContentLoaded', function() {
    loadStations();
    initializeCharts();
});

// Load stations from API
async function loadStations() {
    // Use mock stations data
    const mockStations = [
        {chipid: "713630", apodo: "MattLab I", ubicacion: "Buenos Aires, Tortuguitas", visitas: "3493", dias_inactivo: "0"},
        {chipid: "1726113", apodo: "Villa Giardino", ubicacion: "Córdoba, Villa Giardino", visitas: "559", dias_inactivo: "517"},
        {chipid: "3099001", apodo: "Expotécnica E.E.S.T. N°3", ubicacion: "Buenos Aires, Tortuguitas", visitas: "619", dias_inactivo: "1"},
        {chipid: "3973796", apodo: "MattLab II", ubicacion: "Buenos Aires, Tortuguitas", visitas: "631", dias_inactivo: "0"},
        {chipid: "11214452", apodo: "AEROCLUB LA CUMBRE", ubicacion: "Córdoba, Aeroclub La Cumbre", visitas: "7933", dias_inactivo: "0"}
    ];
    displayStations(mockStations);
}

// Show disconnected message
function showDisconnectedMessage() {
    const grid = document.getElementById('stations-grid');
    grid.innerHTML = `
        <div class="error-message">
            <div class="icon">⚠️</div>
            <div>Sistema desconectado</div>
            <div style="font-size: 14px; margin-top: 10px;">No se puede conectar con el servidor</div>
        </div>
    `;
}

// Display stations in selection grid
function displayStations(stations) {
    const grid = document.getElementById('stations-grid');
    grid.innerHTML = '';
    
    stations.forEach(station => {
        const stationCard = document.createElement('div');
        stationCard.className = `station-card ${station.dias_inactivo > 0 ? 'station-inactive' : ''}`;
        stationCard.onclick = () => selectStation(station);
        
        stationCard.innerHTML = `
            <div class="station-name">${station.apodo}</div>
            <div class="station-location">📍 ${station.ubicacion}</div>
            <div class="station-visits">${station.visitas} visitas</div>
        `;
        
        grid.appendChild(stationCard);
    });
}

// Select a station and load its data
function selectStation(station) {
    selectedStation = station;
    document.getElementById('selected-station-name').textContent = `${station.apodo} - ${station.ubicacion}`;
    
    // Hide station selection, show dashboard
    document.getElementById('station-selection').style.display = 'none';
    document.getElementById('dashboard-content').style.display = 'block';
    document.getElementById('charts-section').style.display = 'grid';
    document.getElementById('bottom-charts-section').style.display = 'grid';
    document.getElementById('back-to-stations').style.display = 'block';
    
    // Load weather data for selected station
    loadWeatherData();
    
    // Set up auto-refresh
    if (dataUpdateInterval) clearInterval(dataUpdateInterval);
    dataUpdateInterval = setInterval(loadWeatherData, 60000);
}

// Show station selection again
function showStationSelection() {
    document.getElementById('station-selection').style.display = 'block';
    document.getElementById('dashboard-content').style.display = 'none';
    document.getElementById('charts-section').style.display = 'none';
    document.getElementById('bottom-charts-section').style.display = 'none';
    document.getElementById('back-to-stations').style.display = 'none';
    
    if (dataUpdateInterval) {
        clearInterval(dataUpdateInterval);
        dataUpdateInterval = null;
    }
}

// Load weather data from API
async function loadWeatherData() {
    if (!selectedStation) return;
    
    try {
        const response = await fetch(`https://mattprofe.com.ar/proyectos/app-estacion/datos.php?chipid=${selectedStation.chipid}&cant=7`);
        const data = await response.json();
        
        if (data && data.length > 0) {
            processWeatherData(data);
            updateDashboard(data[0]); // Latest data
            updateCharts();
        }
    } catch (error) {
        console.error('Error loading weather data:', error);
        // Use mock data for demonstration
        loadMockData();
    }
}

// Process API data
function processWeatherData(data) {
    weatherData.temperature = [];
    weatherData.humidity = [];
    weatherData.wind = [];
    weatherData.pressure = [];
    weatherData.fireRisk = [];
    weatherData.timestamps = [];

    data.reverse().forEach(item => {
        const time = item.fecha.split(' ')[1].substring(0, 5);
        weatherData.timestamps.push(time);
        weatherData.temperature.push(parseFloat(item.temperatura));
        weatherData.humidity.push(parseFloat(item.humedad));
        weatherData.wind.push(parseFloat(item.viento));
        weatherData.pressure.push(parseFloat(item.presion));
        weatherData.fireRisk.push(parseFloat(item.fwi));
    });
}

// Update dashboard values
function updateDashboard(latestData) {
    document.getElementById('temp-overview').textContent = Math.round(latestData.temperatura) + '°C';
    document.getElementById('temp-value').textContent = Math.round(latestData.temperatura) + '°C';
    
    document.getElementById('hum-overview').textContent = Math.round(latestData.humedad) + '%';
    document.getElementById('hum-value').textContent = Math.round(latestData.humedad) + '%';
    
    document.getElementById('wind-overview').textContent = Math.round(latestData.viento) + ' km/h';
    document.getElementById('wind-value').textContent = Math.round(latestData.viento) + ' km/h';
    
    document.getElementById('press-overview').textContent = Math.round(latestData.presion) + ' hPa';
    document.getElementById('press-value').textContent = Math.round(latestData.presion) + ' hPa';
    
    const fireRisk = getFireRiskLevel(latestData.fwi);
    document.getElementById('fire-overview').textContent = fireRisk;
}

// Get fire risk level
function getFireRiskLevel(fwi) {
    const fwiFloat = parseFloat(fwi);
    if (fwiFloat >= 50) return "Extremo";
    if (fwiFloat >= 38) return "Muy alto";
    if (fwiFloat >= 21.3) return "Alto";
    if (fwiFloat >= 11.2) return "Moderado";
    if (fwiFloat >= 5.2) return "Bajo";
    return "Muy bajo";
}

// Load mock data for demonstration
function loadMockData() {
    weatherData = {
        temperature: [22, 24, 26, 25, 27, 26, 25],
        humidity: [65, 62, 58, 60, 55, 62, 64],
        wind: [8, 12, 15, 10, 18, 12, 14],
        pressure: [1013, 1015, 1012, 1018, 1016, 1015, 1017],
        fireRisk: [5, 8, 12, 10, 15, 11, 9],
        timestamps: ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00']
    };
    
    // Update dashboard with latest mock data
    const latest = weatherData.temperature.length - 1;
    document.getElementById('temp-overview').textContent = weatherData.temperature[latest] + '°C';
    document.getElementById('temp-value').textContent = weatherData.temperature[latest] + '°C';
    document.getElementById('hum-overview').textContent = weatherData.humidity[latest] + '%';
    document.getElementById('hum-value').textContent = weatherData.humidity[latest] + '%';
    document.getElementById('wind-overview').textContent = weatherData.wind[latest] + ' km/h';
    document.getElementById('wind-value').textContent = weatherData.wind[latest] + ' km/h';
    document.getElementById('press-overview').textContent = weatherData.pressure[latest] + ' hPa';
    document.getElementById('press-value').textContent = weatherData.pressure[latest] + ' hPa';
    document.getElementById('fire-overview').textContent = getFireRiskLevel(weatherData.fireRisk[latest]);
    
    updateCharts();
}

// Initialize all charts
function initializeCharts() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    const isDark = savedTheme === 'dark';
    const textColor = isDark ? '#ffffff' : '#000000';
    
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { color: textColor }
            },
            y: {
                grid: { color: 'rgba(0,0,0,0.1)' },
                ticks: { color: textColor }
            }
        },
        elements: {
            line: { tension: 0.4 },
            point: { radius: 4, hoverRadius: 6 }
        }
    };

    // Temperature Chart
    charts.temperature = new Chart(document.getElementById('temperatureChart'), {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                data: [],
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                fill: true
            }]
        },
        options: chartOptions
    });

    // Humidity Chart
    charts.humidity = new Chart(document.getElementById('humidityChart'), {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                data: [],
                borderColor: '#06B6D4',
                backgroundColor: 'rgba(6, 182, 212, 0.1)',
                fill: true
            }]
        },
        options: chartOptions
    });

    // Wind Chart
    charts.wind = new Chart(document.getElementById('windChart'), {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                data: [],
                borderColor: '#38BDF8',
                backgroundColor: 'rgba(56, 189, 248, 0.1)',
                fill: true
            }]
        },
        options: chartOptions
    });

    // Pressure Chart
    charts.pressure = new Chart(document.getElementById('pressureChart'), {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                data: [],
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true
            }]
        },
        options: chartOptions
    });

    // Fire Risk Chart
    charts.fireRisk = new Chart(document.getElementById('fireRiskChart'), {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                data: [],
                backgroundColor: '#F59E0B',
                borderRadius: 4
            }]
        },
        options: {
            ...chartOptions,
            scales: {
                ...chartOptions.scales,
                y: {
                    ...chartOptions.scales.y,
                    beginAtZero: true
                }
            }
        }
    });
}

// Update all charts with current data
function updateCharts() {
    charts.temperature.data.labels = weatherData.timestamps;
    charts.temperature.data.datasets[0].data = weatherData.temperature;
    charts.temperature.update();

    charts.humidity.data.labels = weatherData.timestamps;
    charts.humidity.data.datasets[0].data = weatherData.humidity;
    charts.humidity.update();

    charts.wind.data.labels = weatherData.timestamps;
    charts.wind.data.datasets[0].data = weatherData.wind;
    charts.wind.update();

    charts.pressure.data.labels = weatherData.timestamps;
    charts.pressure.data.datasets[0].data = weatherData.pressure;
    charts.pressure.update();

    charts.fireRisk.data.labels = weatherData.timestamps;
    charts.fireRisk.data.datasets[0].data = weatherData.fireRisk;
    charts.fireRisk.update();
}

// Theme toggle
function toggleTheme() {
    const body = document.body;
    const currentTheme = body.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    body.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    // Update button emoji
    const button = document.querySelector('.theme-toggle');
    button.textContent = newTheme === 'dark' ? '☀️' : '🌙';
    
    // Destroy and recreate charts with new theme
    setTimeout(() => {
        Object.values(charts).forEach(chart => {
            if (chart) chart.destroy();
        });
        initializeCharts();
        if (selectedStation) {
            updateCharts();
        }
    }, 100);
}

// Load saved theme
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.body.setAttribute('data-theme', savedTheme);
    
    const button = document.querySelector('.theme-toggle');
    if (button) {
        button.textContent = savedTheme === 'dark' ? '☀️' : '🌙';
    }
});

// Modal functionality
function openModal(title, chartType) {
    const modal = document.getElementById('chartModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalChart = document.getElementById('modalChart');
    
    modalTitle.textContent = title;
    modal.style.display = 'block';
    
    // Create enlarged chart in modal
    setTimeout(() => {
        createModalChart(chartType, modalChart);
    }, 100);
}

function createModalChart(chartType, canvas) {
    const ctx = canvas.getContext('2d');
    const savedTheme = localStorage.getItem('theme') || 'light';
    const isDark = savedTheme === 'dark';
    const textColor = isDark ? '#ffffff' : '#000000';
    
    // Clear any existing chart
    if (window.modalChartInstance) {
        window.modalChartInstance.destroy();
    }
    
    let data, color;
    
    switch(chartType) {
        case 'temperatureChart':
            data = weatherData.temperature;
            color = '#2563EB';
            break;
        case 'humidityChart':
            data = weatherData.humidity;
            color = '#06B6D4';
            break;
        case 'windChart':
            data = weatherData.wind;
            color = '#38BDF8';
            break;
        case 'pressureChart':
            data = weatherData.pressure;
            color = '#10B981';
            break;
        case 'fireRiskChart':
            data = weatherData.fireRisk;
            color = '#F59E0B';
            break;
    }
    
    window.modalChartInstance = new Chart(ctx, {
        type: chartType === 'fireRiskChart' ? 'bar' : 'line',
        data: {
            labels: weatherData.timestamps,
            datasets: [{
                data: data,
                borderColor: color,
                backgroundColor: color + '20',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: textColor }
                },
                y: {
                    grid: { color: 'rgba(0,0,0,0.1)' },
                    ticks: { color: textColor },
                    beginAtZero: chartType === 'fireRiskChart'
                }
            }
        }
    });
}

// Close modal
document.querySelector('.close').onclick = function() {
    document.getElementById('chartModal').style.display = 'none';
    if (window.modalChartInstance) {
        window.modalChartInstance.destroy();
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('chartModal');
    if (event.target === modal) {
        modal.style.display = 'none';
        if (window.modalChartInstance) {
            window.modalChartInstance.destroy();
        }
    }
}