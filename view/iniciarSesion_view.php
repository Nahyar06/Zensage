<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZenSage - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card p-4 shadow border-warning-subtle my-4" style="max-width: 480px; width: 100%; background: #ffffff;">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-warning bg-dark py-2 rounded shadow-sm d-inline-block px-4">ZenSage</h2>
            <h4 class="fw-bold text-dark mt-3">Ingresar al Sistema</h4>
            <p class="text-muted small">Identifícate con tus credenciales universitarias locales para continuar.</p>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'registrado'): ?>
            <div class="alert alert-success small py-2 text-center shadow-sm">
                ¡Registro completado! Por favor, inicia sesión.
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['error']) && $_GET['error'] == 'auth'): ?>
            <div class="alert alert-danger small py-2 text-center shadow-sm">
                El correo o la contraseña son incorrectos. Intentar de nuevo.
            </div>
        <?php endif; ?>

        <form action="index.php?c=usuario&a=Autenticar" method="POST">
            
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Correo Electrónico UCV</label>
                <input type="email" name="correo" class="form-control border-warning-subtle" required placeholder="ejemplo@ucvvirtual.edu.pe">
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Contraseña del Sistema</label>
                <div class="input-group">
                    <input type="password" name="password" id="password_login" class="form-control border-warning-subtle border-end-0" required placeholder="••••••••">
                    
                    <button class="btn btn-outline-secondary border-warning-subtle border-start-0" type="button" id="btn_toggle_pass" onclick="togglePasswordLogin()" style="background: transparent;">
                        👁️
                    </button>
                </div>
            </div>
            
            <button type="submit" class="btn btn-warning text-dark fw-bold w-100 shadow-sm mt-3 py-2">Ingresar de forma segura</button>
        </form>

        <div class="text-center mt-4 border-top pt-3">
            <p class="small text-muted mb-1">¿Aún no tienes una cuenta creada?</p>
            <a href="index.php?c=usuario&a=RegistroVista" class="text-dark fw-bold text-decoration-none small">Regístrate como alumno aquí</a>
            <br>
            <a href="index.php?c=inicio" class="text-secondary text-decoration-none small d-inline-block mt-2">← Regresar a la Página Principal</a>
        </div>
    </div>

    <script>
    function togglePasswordLogin() {
        var inputPass = document.getElementById("password_login");
        var btnToggle = document.getElementById("btn_toggle_pass");
        
        if (inputPass.type === "password") {
            inputPass.type = "text";
            btnToggle.textContent = "✖️"; 
        } else {
            inputPass.type = "password";
            btnToggle.textContent = "👁️"; 
        }
    }
    </script>

    <!-- JS de Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>