@extends(head)

<body>

    <div class="container">

        <div class="center">
            <div class="header-content">
                <h1 class="header-title center">Panel de Inteligencia Meteorológica</h1>
                <p class="header-subtitle center">Monitorea las condiciones ambientales en tiempo real con precisión.</p>
            </div>
        </div>

        <!-- Station Selection -->
        <section id="station-selection" class="quick-overview">
            <div class="card">
                <h3 class="chart-title" style="text-align: center; margin-bottom: 20px;">Seleccionar Estación</h3>
                <div id="stations-grid" class="overview-grid">
                    <!-- Stations will be loaded here -->
                </div>
            </div>
        </section>

        <section id="dashboard-content" class="quick-overview" style="display: none;">
            <div class="card">
                <h3 id="selected-station-name" class="chart-title" style="text-align: center; margin-bottom: 20px;"></h3>
                <div class="overview-grid">
                    <div class="overview-item">
                        <div class="overview-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--color-principal)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 4v10.54a4 4 0 1 1-4 0V4a2 2 0 0 1 4 0Z"></path>
                            </svg>
                        </div>
                        <div class="overview-value" id="temp-overview">--°C</div>
                        <div class="overview-label">Temperatura</div>
                    </div>
                    <div class="overview-item">
                        <div class="overview-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--color-principal)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"></path>
                                <path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"></path>
                            </svg>
                        </div>
                        <div class="overview-value" id="hum-overview">--%</div>
                        <div class="overview-label">Humedad</div>
                    </div>
                    <div class="overview-item">
                        <div class="overview-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--color-secundario)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12.8 19.6A2 2 0 1 0 14 16H2"></path>
                                <path d="M17.5 8a2.5 2.5 0 1 1 2 4H2"></path>
                                <path d="M9.8 4.4A2 2 0 1 1 11 8H2"></path>
                            </svg>
                        </div>
                        <div class="overview-value" id="wind-overview">-- km/h</div>
                        <div class="overview-label">Viento</div>
                    </div>
                    <div class="overview-item">
                        <div class="overview-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--color-principal)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m12 14 4-4"></path>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"></path>
                            </svg>
                        </div>
                        <div class="overview-value" id="press-overview">-- hPa</div>
                        <div class="overview-label">Presión</div>
                    </div>
                    <div class="overview-item">
                        <div class="overview-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="var(--color-resaltar)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path>
                            </svg>
                        </div>
                        <div class="overview-value" id="fire-overview">--</div>
                        <div class="overview-label">Riesgo de Incendio</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="charts-section" class="main-grid" style="display: none;">
            <div class="card chart-card" onclick="openModal('Temperatura', 'temperatureChart')">
                <div class="chart-header">
                    <h3 class="chart-title">Temperatura</h3>
                    <span class="chart-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-principal)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 4v10.54a4 4 0 1 1-4 0V4a2 2 0 0 1 4 0Z"></path>
                        </svg>
                    </span>
                </div>
                <div class="chart-value" id="temp-value">--°C</div>
                <div class="chart-container">
                    <canvas id="temperatureChart"></canvas>
                </div>
            </div>

            <div class="card chart-card" onclick="openModal('Humedad', 'humidityChart')">
                <div class="chart-header">
                    <h3 class="chart-title">Humedad</h3>
                    <span class="chart-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-principal)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"></path>
                            <path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"></path>
                        </svg>
                    </span>
                </div>
                <div class="chart-value" id="hum-value">--%</div>
                <div class="chart-container">
                    <canvas id="humidityChart"></canvas>
                </div>
            </div>

            <div class="card chart-card" onclick="openModal('Viento', 'windChart')">
                <div class="chart-header">
                    <h3 class="chart-title">Viento</h3>
                    <span class="chart-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-secundario)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12.8 19.6A2 2 0 1 0 14 16H2"></path>
                            <path d="M17.5 8a2.5 2.5 0 1 1 2 4H2"></path>
                            <path d="M9.8 4.4A2 2 0 1 1 11 8H2"></path>
                        </svg>
                    </span>
                </div>
                <div class="chart-value" id="wind-value">-- km/h</div>
                <div class="chart-container">
                    <canvas id="windChart"></canvas>
                </div>
            </div>
        </section>

        <section id="bottom-charts-section" class="bottom-grid" style="display: none;">
            <div class="card chart-card" onclick="openModal('Presión', 'pressureChart')">
                <div class="chart-header">
                    <h3 class="chart-title">Presión</h3>
                    <span class="chart-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-principal)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m12 14 4-4"></path>
                            <path d="M3.34 19a10 10 0 1 1 17.32 0"></path>
                        </svg>
                    </span>
                </div>
                <div class="chart-value" id="press-value">-- hPa</div>
                <div class="chart-container">
                    <canvas id="pressureChart"></canvas>
                </div>
            </div>

            <div class="card chart-card" onclick="openModal('Riesgo de Incendio', 'fireRiskChart')">
                <div class="chart-header">
                    <h3 class="chart-title">Riesgo de Incendio</h3>
                    <span class="chart-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--color-resaltar)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path>
                        </svg>
                    </span>
                </div>
                <div class="chart-container">
                    <canvas id="fireRiskChart"></canvas>
                </div>
                <div class="fire-risk-legend">
                    <div class="legend-item">
                        <div class="legend-color legend-low"></div>
                        <span>Bajo</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color legend-moderate"></div>
                        <span>Riesgo</span>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div id="chartModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div class="modal-header">
                <h2 id="modalTitle"></h2>
                <span id="modalIcon"></span>
            </div>
            <div class="modal-chart">
                <canvas id="modalChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="./static/js/dashboard.js"></script>

    @extends(footer)
</body>
</html>