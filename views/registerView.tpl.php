@extends(head)

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Registrarse</h2>
                <p>Crea tu cuenta en Sentinel</p>
            </div>

            <?php if($errno != ""): ?>
                <div style="background-color: <?php echo ($errno == 202) ? '#d4edda' : '#ffebee'; ?>; color: <?php echo ($errno == 202) ? '#155724' : '#c62828'; ?>; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid <?php echo ($errno == 202) ? '#c3e6cb' : '#ef5350'; ?>;">
                    {{ ERROR }}
                </div>
            <?php endif; ?>

            <form action="?slug=register" method="POST" class="login-form">
                <div class="form-group">
                    <label for="txt_email">Email</label>
                    <input type="email" name="txt_email" id="txt_email" required>
                </div>

                <div class="form-group">
                    <label for="txt_password">Contraseña</label>
                    <input type="password" name="txt_password" id="txt_password" required>
                </div>

                <div class="form-group">
                    <label for="txt_confirm_password">Repetir Contraseña</label>
                    <input type="password" name="txt_confirm_password" id="txt_confirm_password" required>
                </div>

                <button type="submit" name="btn_register" class="btn login-button">Registrarse</button>
            </form>

            <div class="login-links">
                <p>¿Ya tienes una cuenta? <a href="?slug=login">Iniciar sesión</a></p>
            </div>
        </div>
    </div>

    @extends(footer)
    
    <script>
        const params = new URLSearchParams(window.location.search);
        if (params.get('error')) {
            document.getElementById('error-alert').textContent = params.get('error');
            document.getElementById('error-alert').style.display = 'block';
        }
        if (params.get('success')) {
            document.getElementById('success-alert').textContent = params.get('success');
            document.getElementById('success-alert').style.display = 'block';
        }
    </script>
</body>
</html>