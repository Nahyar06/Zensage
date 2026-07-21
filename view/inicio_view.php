<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página principal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-warning" href="#inicio">ZenSage</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto text-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#proposito">Propósito</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#inventario">Inventario de Beck</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contacto">Contacto</a>
                    </li>
                </ul>
                
              
                <div class="d-flex justify-content-center">
                    <a href="index.php?c=usuario&a=RegistroVista" class="btn btn-warning fw-bold text-dark px-4 py-2 shadow-sm">Registro</a>
                </div>
            </div>
        </div>
    </nav>

    <header id="inicio" class="bg-warning text-dark py-5 mt-5">
        <div class="container py-5 text-center">
            <h1 class="display-3 fw-bold mb-3">Bienvenido a ZenSage</h1>
            <p class="lead fs-4 max-width-auto mb-4">Tu aliado inteligente basado en Terapia Cognitivo Conductual para la gestión del estrés y la ansiedad académica.</p>
            <a href="index.php?c=usuario&a=RegistroVista" class="btn btn-dark text-warning fw-bold btn-lg px-5 py-3 shadow">Iniciar Evaluación</a>
        </div>
    </header>

    <section id="proposito" class="py-5 bg-white border-bottom">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-7 mb-4 mb-md-0">
                    <span class="badge bg-warning text-dark mb-2 fw-bold px-3 py-2">NUESTRO OBJETIVO</span>
                    <h2 class="display-5 fw-bold mb-4">Propósito del Programa</h2>
                    <p class="lead text-muted justify-content-center">
                        ZenSage nace alineado con el Objetivo de Desarrollo Sostenible de Salud y Bienestar (ODS 3). Nuestro propósito es proporcionar a los estudiantes de instituciones educativas superiores una herramienta web de alerta temprana para mitigar el impacto de la ansiedad universitaria.
                    </p>
                    <p class="text-secondary">
                        A través del uso de la tecnología y entornos interactivos, buscamos reducir la deserción escolar, optimizar el rendimiento académico y facilitar técnicas personalizadas de control, recuperación y calma activa para la salud mental.
                    </p>
                </div>
                <div class="col-md-5">
                    <div class="bg-warning-subtle d-flex align-items-center justify-content-center border rounded-4 shadow-sm" style="height: 300px;">
                        <span class="text-muted fw-bold">imagen</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="inventario" class="py-5 bg-light border-bottom">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-7 mb-4 mb-md-0">
                    <span class="badge bg-dark text-warning mb-2 fw-bold px-3 py-2">RESPALDO CLÍNICO</span>
                    <h2 class="display-5 fw-bold mb-4">¿Qué es el Inventario de Beck?</h2>
                    <p class="lead text-muted">
                        El Inventario de Ansiedad de Beck (BAI) es una herramienta psicométrica clínicamente validada que mide la severidad de los síntomas de ansiedad, diferenciándolos en manifestaciones físicas, cognitivas y emocionales.
                    </p>
                    <p class="text-secondary">
                        El test consta de 21 preguntas autoinformadas donde evaluarás cómo te has sentido en la última semana bajo una escala que va desde "No se siente" hasta "Grave". Sus resultados guiarán a nuestro sistema para ofrecerte recomendaciones exactas y personalizadas según tu nivel actual.
                    </p>
                </div>
                <div class="col-md-5">
                    <div class="bg-white d-flex align-items-center justify-content-center border border-warning-subtle rounded-4 shadow-sm" style="height: 300px;">
                        <span class="text-muted fw-bold">imagen</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contacto" class="py-5 bg-white">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-7 mb-4 mb-md-0">
                    <span class="badge bg-warning text-dark mb-2 fw-bold px-3 py-2">SOPORTE</span>
                    <h2 class="display-5 fw-bold mb-3">Contacto y Soporte</h2>
                    <p class="text-muted mb-4">¿Tienes alguna duda o perteneces al área de psicología de tu institución? Déjanos un mensaje y te responderemos a la brevedad.</p>
                    
                    <form>
                        <div class="mb-3">
                            <input type="text" class="form-control form-control-lg border-warning-subtle" placeholder="Tu Nombre Completo" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control form-control-lg border-warning-subtle" placeholder="Correo Institucional (@ucvvirtual.edu.pe)" required>
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control form-control-lg border-warning-subtle" rows="3" placeholder="Escribe tu mensaje o consulta..." required></textarea>
                        </div>
                        <button type="button" class="btn btn-warning text-dark fw-bold btn-lg w-100 shadow-sm">Enviar Mensaje</button>
                    </form>
                </div>
                <div class="col-md-5">
                    <div class="bg-warning-subtle d-flex align-items-center justify-content-center border rounded-4 shadow-sm" style="height: 320px;">
                        <span class="text-muted fw-bold">imagen</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white text-center py-4">
        <p class="mb-0 small">     </p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>