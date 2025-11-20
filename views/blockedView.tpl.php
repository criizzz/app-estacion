@extends(head)

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Cuenta Bloqueada</h2>
                <p>Seguridad de la cuenta</p>
            </div>

            <?php if (!empty($MENSAJE)): ?>
                <div class="alert <?php echo ($ERRNO == 202) ? 'alert-success' : 'alert-error'; ?>">
                    <?php echo htmlspecialchars($MENSAJE); ?>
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