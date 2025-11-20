@extends(head)

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Validación de Cuenta</h2>
                <p>Activación de usuario</p>
            </div>

            <?php if (!empty($MENSAJE)): ?>
                <div class="alert <?php echo ($ERRNO == 202) ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo htmlspecialchars($MENSAJE); ?>
                    <?php if ($ERRNO == 202): ?>
                        <br><br>Serás redirigido al login en unos segundos...
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="login-links">
                <a href="?slug=login">Ir al Login</a>
            </div>
        </div>
    </div>

    @extends(footer)
</body>
</html>