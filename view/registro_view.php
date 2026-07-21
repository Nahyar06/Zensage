<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZenSage - Registro de Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="card p-4 shadow border-warning-subtle my-4" style="max-width: 480px; width: 100%; background: #ffffff;">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-warning bg-dark py-2 rounded shadow-sm d-inline-block px-4">ZenSage</h2>
            <h4 class="fw-bold text-dark mt-3">Crear Cuenta Universitaria</h4>
            <p class="text-muted small">Al registrarte, iniciarás automáticamente el Inventario de Ansiedad de Beck.</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger small py-2 text-center shadow-sm">
                Error al registrarse. El correo ya está institucionalizado o los datos son inválidos.
            </div>
        <?php endif; ?>

        <form action="index.php?c=usuario&a=RegistrarAlumno" method="POST">
            
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Nombres y Apellidos</label>
                <input type="text" name="nombres" class="form-control border-warning-subtle" required placeholder="Ej. Rayhan Bisconti">
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Correo Electrónico UCV</label>
                <input type="email" name="correo" class="form-control border-warning-subtle" required placeholder="alumno@ucvvirtual.edu.pe">
            </div>
            
            <div class="mb-3">
                <label class="form-label small fw-semibold text-secondary">Contraseña del Sistema</label>
                <div class="input-group">
                    <input type="password" name="password" id="password_registro" class="form-control border-warning-subtle border-end-0" required placeholder="Mínimo 6 caracteres">
                    <button class="btn btn-outline-secondary border-warning-subtle border-start-0" type="button" id="btn_toggle_pass_reg" onclick="togglePasswordRegistro()" style="background: transparent;">
                        👁️
                    </button>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-semibold text-secondary">Ciclo de Estudios</label>
                    <select name="ciclo" class="form-select border-warning-subtle" required>
                        <option value="Ciclo I" selected>Ciclo I</option>
                        <option value="Ciclo II">Ciclo II</option>
                        <option value="Ciclo III">Ciclo III</option>
                        <option value="Ciclo IV">Ciclo IV</option>
                        <option value="Ciclo V">Ciclo V</option>
                        <option value="Ciclo VI">Ciclo VI</option>
                        <option value="Ciclo VII">Ciclo VII</option>
                        <option value="Ciclo VIII">Ciclo VIII</option>
                        <option value="Ciclo IX">Ciclo IX</option>
                        <option value="Ciclo X">Ciclo X</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-semibold text-secondary">Género</label>
                    <select name="genero" class="form-select border-warning-subtle" required>
                        <option value="Masculino" selected>Masculino</option>
                        <option value="Femenino">Femenino</option>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="btn btn-warning text-dark fw-bold w-100 shadow-sm mt-3 py-2">
                Registrarse e Iniciar Evaluación →
            </button>
        </form>

        <div class="text-center mt-4 border-top pt-3">
            <p class="small text-muted mb-1">¿Ya tienes una cuenta registrada?</p>
            <a href="index.php?c=usuario" class="text-dark fw-bold text-decoration-none small">Inicia sesión desde aquí</a>
            <br>
            <a href="index.php?c=inicio" class="text-secondary text-decoration-none small d-inline-block mt-2">← Regresar a la Página Principal</a>
        </div>
    </div>

    <script>
    function togglePasswordRegistro() {
        var inputPass = document.getElementById("password_registro");
        var btnToggle = document.getElementById("btn_toggle_pass_reg");
        
        if (inputPass.type === "password") {
            inputPass.type = "text";
            btnToggle.textContent = "✖️";
        } else {
            inputPass.type = "password";
            btnToggle.textContent = "👁️";
        }
    }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>