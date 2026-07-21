<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>ZenSage - Mi Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold fs-3 text-warning">ZenSage</span>
            <a href="index.php?c=usuario&a=CerrarSesion" class="btn btn-outline-warning btn-sm fw-bold">Cerrar Sesión</a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">

            <div class="col-md-5 mb-4">
                <div class="card p-4 shadow-sm bg-white mb-4 border-warning-subtle">
                    <h4 class="fw-bold text-dark mb-3">Tu Resultado</h4>

                    <?php
                    $clase_alerta = "alert-warning";
                    if($nivel == 'Grave') $clase_alerta = "alert-danger";
                    if($nivel == 'Mínima') $clase_alerta = "alert-success";
                    ?>

                    <div class="alert <?php echo $clase_alerta; ?> text-center py-3 shadow-sm">
                        <span class="display-5 d-block fw-bold mb-1"><?php echo htmlspecialchars($puntos, ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="fw-bold uppercase tracking-wider">Nivel de ansiedad: <?php echo htmlspecialchars($nivel, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                </div>

                <div class="card p-4 shadow-sm bg-white border-warning-subtle mb-4">
                    <h5 class="fw-bold text-dark mb-3">¿Cómo te sientes ahora?</h5>

                    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'diario_guardado'): ?>
                        <div class="alert alert-success small py-2 text-center">Guardado.</div>
                    <?php elseif (isset($_GET['error']) && $_GET['error'] == 'diario_fallo'): ?>
                        <div class="alert alert-danger small py-2 text-center">No se pudo guardar. Intenta de nuevo.</div>
                    <?php endif; ?>

                    <form action="index.php?c=bienestar&a=GuardarNotaDiario" method="POST">
                        <input type="hidden" name="puntos" value="<?php echo htmlspecialchars($puntos, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="nivel" value="<?php echo htmlspecialchars($nivel, ENT_QUOTES, 'UTF-8'); ?>">
                        <div class="mb-3">
                            <select name="emocion" class="form-select border-warning-subtle mb-2" required>
                                <option value="Calmado">Calmado</option>
                                <option value="Estresado">Estresado por exámenes</option>
                                <option value="Ansioso">Ansioso / Abrumado</option>
                            </select>
                            <textarea name="nota" class="form-control border-warning-subtle" rows="3" placeholder="Escribe lo que sientes hoy..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-dark text-warning fw-bold btn-sm w-100 mb-2">Guardar</button>
                    </form>
                    <button type="button" class="btn btn-outline-dark btn-sm w-100" data-bs-toggle="modal" data-bs-target="#modalNotas">Ver mis notas guardadas</button>
                </div>

                <div class="card p-4 shadow-sm bg-white border-warning-subtle">
                    <h5 class="fw-bold text-dark mb-2">Revisar mis notas con IA</h5>

                    <?php if (isset($ml_msg) && $ml_msg): ?>
                        <div class="alert alert-info small py-2"><?php echo nl2br(htmlspecialchars($ml_msg, ENT_QUOTES, 'UTF-8')); ?></div>
                    <?php endif; ?>

                    <form action="index.php?c=bienestar&a=AnalizarDiario" method="POST">
                        <input type="hidden" name="puntos" value="<?php echo htmlspecialchars($puntos, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="nivel" value="<?php echo htmlspecialchars($nivel, ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" class="btn btn-outline-dark btn-sm w-100 fw-bold">Analizar mis notas</button>
                    </form>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card p-4 shadow-sm bg-white border-dark h-100">
                    <h4 class="fw-bold text-dark mb-3">Recomendaciones para ti</h4>

                    <div class="list-group shadow-sm">

                        <?php if($nivel == 'Moderada' || $nivel == 'Grave'): ?>
                            <div class="list-group-item list-group-item-action py-3 border-start border-danger border-4">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="fw-bold mb-1">Respiración Guiada</h6>
                                    <span class="badge bg-danger text-white">Relajación</span>
                                </div>
                                <p class="mb-2 small text-muted">Te ayuda a calmarte cuando te sientes agitado.</p>
                                <a class="btn btn-warning text-dark fw-bold btn-sm py-1 px-3" data-bs-toggle="modal" data-bs-target="#modalRespiracion">Iniciar Ejercicio</a>
                            </div>

                            <div class="list-group-item list-group-item-action py-3 border-start border-dark border-4 mt-2">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="fw-bold mb-1">Cambia tus Pensamientos Negativos</h6>
                                    <span class="badge bg-dark text-warning">Módulo</span>
                                </div>
                                <p class="mb-2 small text-muted">Aprende a manejar los pensamientos que te agobian sobre tus estudios.</p>
                                <a class="btn btn-outline-dark fw-bold btn-sm py-1 px-3" data-bs-toggle="modal" data-bs-target="#modalTCC">Abrir Módulo</a>
                            </div>
                        <?php else: ?>
                            <div class="list-group-item list-group-item-action py-3 border-start border-warning border-4">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="fw-bold mb-1">Técnica Pomodoro</h6>
                                    <span class="badge bg-warning text-dark">Hábitos</span>
                                </div>
                                <p class="mb-2 small text-muted">Organiza tu tiempo de estudio en bloques cortos.</p>
                                <a class="btn btn-warning text-dark fw-bold btn-sm py-1 px-3" data-bs-toggle="modal" data-bs-target="#modalPomodoro">Activar Temporizador</a>
                            </div>

                            <div class="list-group-item list-group-item-action py-3 border-start border-dark border-4 mt-2">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="fw-bold mb-1">Sudoku</h6>
                                    <span class="badge bg-dark text-white">Juego</span>
                                </div>
                                <p class="mb-2 small text-muted">Despeja tu mente con un juego rápido.</p>
                                <a href="https://sudoku.com/es/" target="_blank" rel="noopener" class="btn btn-outline-dark fw-bold btn-sm py-1 px-3">Jugar Ahora ↗</a>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal: Mis notas guardadas -->
    <div class="modal fade" id="modalNotas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-warning">
                    <h5 class="modal-title fw-bold">Mis notas guardadas</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <?php if (!empty($notasRecientes)): ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($notasRecientes as $notaItem): ?>
                                <?php
                                $badgeClase = 'bg-secondary';
                                if ($notaItem['nivel_alerta'] === 'Prioritario') $badgeClase = 'bg-danger';
                                elseif ($notaItem['nivel_alerta'] === 'Seguimiento') $badgeClase = 'bg-warning text-dark';
                                elseif ($notaItem['nivel_alerta'] === 'Normal') $badgeClase = 'bg-success';
                                ?>
                                <li class="list-group-item px-0">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($notaItem['emocion_actual'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php if ($notaItem['nivel_alerta']): ?>
                                            <span class="badge <?php echo $badgeClase; ?>"><?php echo htmlspecialchars($notaItem['nivel_alerta'], ENT_QUOTES, 'UTF-8'); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="small mb-0"><?php echo htmlspecialchars($notaItem['nota_estudiante'], ENT_QUOTES, 'UTF-8'); ?></p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p class="text-muted small text-center mb-0">Todavía no tienes notas guardadas.</p>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Respiración Guiada -->
    <div class="modal fade" id="modalRespiracion" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-warning">
                    <h5 class="modal-title fw-bold">Respiración Guiada</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/8VDoaUBHiN0" title="Respiración Guiada" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Cambia tus Pensamientos Negativos -->
    <div class="modal fade" id="modalTCC" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-warning">
                    <h5 class="modal-title fw-bold">Cambia tus Pensamientos Negativos</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.youtube.com/embed/xj4byRA6Jhw" title="Reestructuración cognitiva" allowfullscreen></iframe>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Técnica Pomodoro -->
    <div class="modal fade" id="modalPomodoro" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-warning">
                    <h5 class="modal-title fw-bold">Técnica Pomodoro</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="text-muted small mb-3">25 minutos de estudio, 5 de descanso.</p>
                    <div id="pomodoroDisplay" class="display-1 fw-bold text-dark mb-3">25:00</div>
                    <div id="pomodoroEstado" class="badge bg-warning text-dark mb-3">Bloque de estudio</div>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-warning text-dark fw-bold" id="btnPomodoroIniciar">Iniciar</button>
                        <button type="button" class="btn btn-outline-dark" id="btnPomodoroPausar">Pausar</button>
                        <button type="button" class="btn btn-outline-secondary" id="btnPomodoroReiniciar">Reiniciar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function () {
        const DURACION_ESTUDIO = 25 * 60;
        const DURACION_DESCANSO = 5 * 60;

        let segundosRestantes = DURACION_ESTUDIO;
        let enDescanso = false;
        let intervalo = null;

        const display = document.getElementById('pomodoroDisplay');
        const estadoBadge = document.getElementById('pomodoroEstado');
        const btnIniciar = document.getElementById('btnPomodoroIniciar');
        const btnPausar = document.getElementById('btnPomodoroPausar');
        const btnReiniciar = document.getElementById('btnPomodoroReiniciar');
        const modalPomodoroEl = document.getElementById('modalPomodoro');

        function actualizarDisplay() {
            const min = Math.floor(segundosRestantes / 60).toString().padStart(2, '0');
            const seg = (segundosRestantes % 60).toString().padStart(2, '0');
            display.textContent = min + ':' + seg;
        }

        function tick() {
            if (segundosRestantes > 0) {
                segundosRestantes--;
                actualizarDisplay();
            } else {
                enDescanso = !enDescanso;
                segundosRestantes = enDescanso ? DURACION_DESCANSO : DURACION_ESTUDIO;
                estadoBadge.textContent = enDescanso ? 'Descanso' : 'Bloque de estudio';
                estadoBadge.className = enDescanso ? 'badge bg-success mb-3' : 'badge bg-warning text-dark mb-3';
                actualizarDisplay();
            }
        }

        btnIniciar.addEventListener('click', function () {
            if (intervalo) return;
            intervalo = setInterval(tick, 1000);
        });

        btnPausar.addEventListener('click', function () {
            clearInterval(intervalo);
            intervalo = null;
        });

        btnReiniciar.addEventListener('click', function () {
            clearInterval(intervalo);
            intervalo = null;
            enDescanso = false;
            segundosRestantes = DURACION_ESTUDIO;
            estadoBadge.textContent = 'Bloque de estudio';
            estadoBadge.className = 'badge bg-warning text-dark mb-3';
            actualizarDisplay();
        });

        modalPomodoroEl.addEventListener('hidden.bs.modal', function () {
            clearInterval(intervalo);
            intervalo = null;
        });
    })();
    </script>
</body>
</html>
