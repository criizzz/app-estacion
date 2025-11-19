@extends(head)

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Validación de Cuenta</h2>
            </div>

            <div class="alert alert-success" style="display: none;" id="success-alert"></div>
            <div class="alert alert-error" style="display: none;" id="error-alert"></div>
            <div class="alert alert-info" style="display: none;" id="info-alert"></div>

            <script>
                const urlParams = new URLSearchParams(window.location.search);
                
                if (urlParams.has('success')) {
                    document.getElementById('success-alert').textContent = decodeURIComponent(urlParams.get('success'));
                    document.getElementById('success-alert').style.display = 'block';
                } else if (urlParams.has('error')) {
                    document.getElementById('error-alert').textContent = decodeURIComponent(urlParams.get('error'));
                    document.getElementById('error-alert').style.display = 'block';
                } else {
                    <?php if (!empty($MESSAGE)): ?>
                        document.getElementById('info-alert').textContent = '<?php echo addslashes($MESSAGE); ?>';
                        document.getElementById('info-alert').style.display = 'block';
                    <?php endif; ?>
                }
            </script>

            <div class="login-links">
                <p><a href="?slug=login">Ir al login</a></p>
            </div>
        </div>
    </div>

    @extends(footer)
</body>
</html>