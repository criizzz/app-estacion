@extends(head)

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Recuperar Contraseña</h2>
                <p>Ingresa tu email para restablecer tu contraseña</p>
            </div>

            <div class="alert alert-success" style="display: none;" id="success-alert"></div>
            <div class="alert alert-error" style="display: none;" id="error-alert"></div>

            <script>
                const urlParams = new URLSearchParams(window.location.search);
                
                if (urlParams.has('success')) {
                    document.getElementById('success-alert').textContent = decodeURIComponent(urlParams.get('success'));
                    document.getElementById('success-alert').style.display = 'block';
                }
                
                if (urlParams.has('error')) {
                    document.getElementById('error-alert').textContent = decodeURIComponent(urlParams.get('error'));
                    document.getElementById('error-alert').style.display = 'block';
                }
                
                <?php if (!empty($ERROR_MESSAGE)): ?>
                    document.getElementById('error-alert').textContent = '<?php echo addslashes($ERROR_MESSAGE); ?>';
                    document.getElementById('error-alert').style.display = 'block';
                <?php endif; ?>
                
                <?php if (!empty($SUCCESS_MESSAGE)): ?>
                    document.getElementById('success-alert').textContent = '<?php echo addslashes($SUCCESS_MESSAGE); ?>';
                    document.getElementById('success-alert').style.display = 'block';
                <?php endif; ?>
            </script>

            <?php if (empty($SUCCESS_MESSAGE)): ?>

            <form action="?slug=recovery" method="POST" class="login-form">
                <div class="form-group">
                    <label for="txt_email">Email</label>
                    <input type="email" name="txt_email" id="txt_email" required>
                </div>

                <button type="submit" name="btn_recovery" class="btn login-button">Enviar instrucciones</button>
            </form>

            <?php endif; ?>

            <div class="login-links">
                <p><a href="?slug=login">Volver al login</a></p>
                <p>¿No tienes una cuenta? <a href="?slug=register">Registrarse</a></p>
            </div>
        </div>
    </div>

    @extends(footer)
</body>
</html>