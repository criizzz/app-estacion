@extends(head)

<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Iniciar Sesión</h2>
                <p>Accede a tu panel meteorológico</p>
            </div>

            <?php if($errno != ""): ?>
                <div style="background-color: <?php echo ($errno == 202) ? '#d4edda' : '#ffebee'; ?>; color: <?php echo ($errno == 202) ? '#155724' : '#c62828'; ?>; padding: 10px; border-radius: 5px; margin-bottom: 15px; border: 1px solid <?php echo ($errno == 202) ? '#c3e6cb' : '#ef5350'; ?>;">
                    {{ ERROR }}
                    <?php if ($errno == 400 && strpos($error, 'validado') !== false): ?>
                        <br><br><strong>Nota:</strong> Si no recibió el correo de verificación, revise su carpeta de spam o <a href="?slug=register">regístrese nuevamente</a>.
                    <?php endif; ?>
                </div>
            <?php endif; ?>



            <form action="?slug=login" method="POST" class="login-form">
                <div class="form-group">
                    <label for="txt_email">Email</label>
                    <input type="text" name="txt_email" id="txt_email" required>
                </div>

                <div class="form-group">
                    <label for="txt_password">Contraseña</label>
                    <input type="password" name="txt_password" id="txt_password" required>
                </div>

                <button type="submit" name="btn_login" class="btn login-button">Acceder</button>
            </form>

            <div class="login-links">
                <a href="?slug=recovery">¿Olvidaste tu contraseña?</a>
                <p>¿No tienes una cuenta? <a href="?slug=register">Registrarse</a></p>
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
        if (params.has('activated')) {
            document.getElementById('success-alert').textContent = '¡Cuenta activada exitosamente!';
            document.getElementById('success-alert').style.display = 'block';
        }
        if (params.has('reset')) {
            document.getElementById('success-alert').textContent = 'Contraseña restablecida exitosamente.';
            document.getElementById('success-alert').style.display = 'block';
        }
    </script>
</body>
</html>