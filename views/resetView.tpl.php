@extends(head)

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Restablecer Contraseña</h2>
                <p>Ingresa tu nueva contraseña</p>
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
            </script>

            <?php if ($VALID_TOKEN): ?>
            <form action="?slug=reset&token_action=<?php echo $TOKEN_ACTION; ?>" method="POST" class="login-form">
                <div class="form-group">
                    <label for="txt_password">Nueva Contraseña</label>
                    <input type="password" name="txt_password" id="txt_password" required>
                </div>

                <div class="form-group">
                    <label for="txt_confirm_password">Repetir Contraseña</label>
                    <input type="password" name="txt_confirm_password" id="txt_confirm_password" required>
                </div>

                <button type="submit" name="btn_reset" class="btn login-button">Restablecer Contraseña</button>
            </form>
            <?php endif; ?>

            <div class="login-links">
                <p><a href="?slug=login">Volver al login</a></p>
            </div>
        </div>
    </div>

    @extends(footer)
</body>
</html>