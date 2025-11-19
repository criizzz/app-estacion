@extends(head)
<script>
function toggleTheme() {
    const body = document.body;
    const currentTheme = body.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    body.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    const button = document.querySelector('.theme-toggle');
    button.textContent = newTheme === 'dark' ? '☀️' : '🌙';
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
</script>
<body class="landing-v2">
    <div class="landing-v2-root">
        <div class="landing-v2-frame">
            <div class="landing-v2-content">


                <main class="landing-v2-main">
                    <section class="landing-v2-hero">
                        <div class="landing-v2-hero-copy">
                            <p class="landing-v2-eyebrow">Datos renovados cada minuto</p>
                            <h1>{{ APP_NAME }}</h1>
                            <p>{{ APP_DESCRIPTION }} Obten pronosticos precisos y visualizaciones claras para tomar decisiones informadas.</p>
                            <a class="landing-v2-button primary" href="?slug=panel">Acceder al panel</a>
                        </div>
                        <div class="landing-v2-hero-visual" role="img" aria-label="Cielo con degradado azul y violeta" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuDdwkVJK7VPMUz1mEapdOmMSy89py4up33CWh2-DjyQyi9bcDQIohLC_9wCE3RTH9CaJKGa75V1LvzRrXX5wRsZoLQyutkBCIfoaVhORsnZZdcxTPtZBSI0SitkFmlaIrXQJUp7HIBaqbq9mgHJ3rlDFKhAJxatZb6sBbNTnYMHtbOIRUmeCuGrfh6U5HPoD4AZNOlFY6fhg7suQ1M4txUHr7u9-5h0QsXQYZwCW8coRksL2nIRgRp5JQFE3POxlmH5oMiKszDckk6_');"></div>
                    </section>

                    <section class="landing-v2-section">
                        <div class="landing-v2-section-heading">
                            <h2>Que es {{ APP_NAME }}?</h2>
                            <p>Sentinel es la suite meteorologica que combina sensores, pronosticos y reportes en un solo tablero listo para operar.</p>
                        </div>
                        <div class="landing-v2-feature-grid">
                            <article class="landing-v2-card">
                                <span class="material-symbols-outlined" aria-hidden="true">wifi</span>
                                <h3>Datos en tiempo real</h3>
                                <p>Temperatura, viento, humedad y lluvia llegan a tu panel cada 60 segundos para anticipar cambios.</p>
                            </article>
                            <article class="landing-v2-card">
                                <span class="material-symbols-outlined" aria-hidden="true">trending_up</span>
                                <h3>Pronosticos certeros</h3>
                                <p>Modelos predictivos contrastan historicos y variables locales para brindar confianza en cada decision.</p>
                            </article>
                            <article class="landing-v2-card">
                                <span class="material-symbols-outlined" aria-hidden="true">bar_chart</span>
                                <h3>Visualizaciones claras</h3>
                                <p>Convierte datos complejos en graficos, mapas y alertas entendibles para todo el equipo.</p>
                            </article>
                        </div>
                    </section>

                    <section class="landing-v2-section">
                        <div class="landing-v2-section-heading">
                            <h2>Interfaz clara</h2>
                            <p>Personaliza alertas, revisa historicos y descubre patrones con paneles optimizados para cualquier dispositivo.</p>
                        </div>
                        <div class="landing-v2-visual-grid">
                            <article class="landing-v2-visual-card">
                                <div class="landing-v2-visual-cover" role="img" aria-label="Tablero con graficos meteorologicos" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCi6D2wJOJSGI2vEL1lo7iIXqKa-cXPh2QxVqIcdebKxxVOxPdhGMDCbC1m6CcAItGw-tR5QRpR0UK3zuK1YdB3DoSmjbnxx1H_M0bisXn2wPMnLmtp2bvWEjw85AhRNjsSs_SZ9P3c98PkZhx9BCuiz5Qbcv4hlkrCGJ3b80D37mq7jCi5KKBX4DdjF0FtlhAYi198r-231TEZMP5dPcUubQRso2KjBkBs4u74SRfQLMsUlsYNfhfvqCzfeH7JJZZR7XeCethVSqOH');"></div>
                                <div>
                                    <h3>Dashboard intuitivo</h3>
                                    <p>Organiza widgets, comparte reportes y contrasta estaciones con filtros simples.</p>
                                </div>
                            </article>
                            <article class="landing-v2-visual-card">
                                <div class="landing-v2-visual-cover" role="img" aria-label="Alerta meteorologica en dispositivo movil" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBs6PMrPPb3Gtq3rQaBvAcrfbO2VIwZ3neTMuwY6NWbStssTbc5A5LiY-6htTldqCnILO9hD_lyPyV8uanAsayEVGeSlhhBA03vzhK3_lhFg-E7oLLXhC9MjjYFTbBlt9-CG0Q4ugPNqUB4GYA_eNDyeoLxj-SlL9ZDhyyIhkg8Y4BzP42pKR45rQ0gZNd9bgjlDDhRZvkKWjywq1II4ll7ayFMDJQSyvfMknoU7p87yfkq5O4i53_y1NG1Ah1l5hbCvM6CKimZIPAC');"></div>
                                <div>
                                    <h3>Alertas personalizadas</h3>
                                    <p>Define umbrales por variable y recibe notificaciones instantaneas en web o movil.</p>
                                </div>
                            </article>
                        </div>
                    </section>

                    <section class="landing-v2-cta">
                        <h2>Explora los datos en tiempo real</h2>
                        <p>Mide riesgos, planifica campanas y comparte hallazgos desde un unico lugar.</p>
                        <a class="landing-v2-button primary" href="?slug=panel">Accede al panel</a>
                    </section>
                </main>

                @extends(footer)

            </div>
        </div>
    </div>

</body>
</html>
