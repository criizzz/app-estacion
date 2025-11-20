@extends(head)

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Recuperar Contraseña</h2>
                <p>Ingresa tu email para recuperar tu contraseña</p>
            </div>

            <?php if (!empty($MENSAJE)): ?>
                <div class="alert <?php echo ($ERRNO == 202) ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo htmlspecialchars($MENSAJE); ?>
                    <?php if ($ERRNO == 404): ?>
                        <br><br><a href="?slug=register">¿No tienes cuenta? Registrarse</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form action="?slug=recovery" method="POST" class="login-form">
                <div class="form-group">
                    <label for="txt_email">Email</label>
                    <input type="email" name="txt_email" id="txt_email" required>
                </div>

                <button type="submit" name="btn_recovery" class="btn login-button">Enviar Enlace de Recuperación</button>
            </form>

            <div class="login-links">
                <a href="?slug=login">Volver al Login</a>
            </div>
        </div>
    </div>

    @extends(footer)
</body>
</html>