<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario de Beck</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold fs-3 text-warning">ZenSage</span>
            <span class="navbar-text text-white small d-none d-md-inline">
                Usuario: <strong><?php echo isset($_SESSION['nombres']) ? $_SESSION['nombres'] : 'Estudiante'; ?></strong>
            </span>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <div class="card p-4 shadow-sm border-warning-subtle bg-white mb-4">
                    <h2 class="fw-bold text-dark mb-2">Inventario de Ansiedad de Beck (BAI)</h2>
                    <p class="text-muted mb-0">
                        A continuación se presenta una lista de síntomas comunes. Por favor, lee atentamente cada uno e indica qué tanto te ha afectado cada uno de ellos durante la <strong>última semana, incluyendo el día de hoy</strong>.
                    </p>
                    <hr class="text-warning my-3">
                    <div class="row text-center g-2 small fw-semibold text-secondary">
                        <div class="col-6 col-sm-3"><span class="badge bg-secondary-subtle text-dark p-2 w-100">0 = En absoluto</span></div>
                        <div class="col-6 col-sm-3"><span class="badge bg-info-subtle text-dark p-2 w-100">1 = Levemente</span></div>
                        <div class="col-6 col-sm-3"><span class="badge bg-warning-subtle text-dark p-2 w-100">2 = Moderadamente</span></div>
                        <div class="col-6 col-sm-3"><span class="badge bg-danger-subtle text-dark p-2 w-100">3 = Severamente</span></div>
                    </div>
                </div>

                <form action="index.php?c=inventarioBeck&a=RegistrarTest" method="POST">
                    
                    <?php
                    $preguntas = [
                        1 => ["Sintomatología de entumecimiento u hormigueo.", "Física"],
                        2 => ["Sensación de acaloramiento o bochorno.", "Física"],
                        3 => ["Temblor en las piernas.", "Física"],
                        4 => ["Incapacidad para relajarse.", "Cognitiva"],
                        5 => ["Temor a que suceda lo peor.", "Emocional"],
                        6 => ["Sensación de mareo o inestabilidad.", "Física"],
                        7 => ["Palpitaciones o aceleración del ritmo cardíaco.", "Física"],
                        8 => ["Sensación de inseguridad o falta de equilibrio.", "Cognitiva"],
                        9 => ["Sensación de terror o pánico.", "Emocional"],
                        10 => ["Sensación de nerviosismo o tensión interna.", "Emocional"],
                        11 => ["Sensación de ahogo o dificultad para respirar.", "Física"],
                        12 => ["Temblores en las manos.", "Física"],
                        13 => ["Sensación de tambaleo o fragilidad corporal.", "Física"],
                        14 => ["Temor a perder el control.", "Cognitiva"],
                        15 => ["Dificultad evidente para respirar de manera calmada.", "Física"],
                        16 => ["Miedo o temor a morir.", "Emocional"],
                        17 => ["Sensación de sobresalto o asombro repentino.", "Emocional"],
                        18 => ["Molestias estomacales, indigestión o dolor abdominal.", "Física"],
                        19 => ["Sensación de desmayo inminente.", "Física"],
                        20 => ["Ruborización o enrojecimiento de la cara.", "Física"],
                        21 => ["Sudoración excesiva (no debida al calor ambiental).", "Física"]
                    ];

                    foreach ($preguntas as $numero => $datos):
                        $texto = $datos[0];
                        $dimension = $datos[1];
                    ?>
                        <div class="card p-4 shadow-sm bg-white mb-3 border-start border-4 <?php echo ($dimension == 'Física') ? 'border-warning' : 'border-dark'; ?>">
                            <div class="row align-items-center">
                                <div class="col-md-7 mb-3 mb-md-0">
                                    <span class="badge bg-light text-dark mb-2 border">Ítem <?php echo $numero; ?> — Dimensión <?php echo $dimension; ?></span>
                                    <h5 class="fw-bold text-dark mb-0"><?php echo $texto; ?></h5>
                                </div>
                                <div class="col-md-5">
                                    <div class="btn-group w-100" role="group" aria-label="Opciones de respuesta">
                                        
                                        <input type="radio" class="btn-check" name="p[<?php echo $numero; ?>]" id="p<?php echo $numero; ?>_0" value="0" required checked>
                                        <label class="btn btn-outline-secondary" for="p<?php echo $numero; ?>_0">0</label>

                                        <input type="radio" class="btn-check" name="p[<?php echo $numero; ?>]" id="p<?php echo $numero; ?>_1" value="1">
                                        <label class="btn btn-outline-info" for="p<?php echo $numero; ?>_1">1</label>

                                        <input type="radio" class="btn-check" name="p[<?php echo $numero; ?>]" id="p<?php echo $numero; ?>_2" value="2">
                                        <label class="btn btn-outline-warning text-dark" for="p<?php echo $numero; ?>_2">2</label>

                                        <input type="radio" class="btn-check" name="p[<?php echo $numero; ?>]" id="p<?php echo $numero; ?>_3" value="3">
                                        <label class="btn btn-outline-danger" for="p<?php echo $numero; ?>_3">3</label>
                                        
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="dimension[<?php echo $numero; ?>]" value="<?php echo $dimension; ?>">
                        </div>
                    <?php endforeach; ?>

                    <div class="card p-3 text-center mt-4 shadow-sm bg-white border-warning-subtle">
                        <button type="submit" class="btn btn-warning text-dark fw-bold btn-lg px-5 shadow-sm">
                            Finalizar Evaluación
                        </button>
                    </div>
                    
                </form> 

            </div>
        </div>
    </div>
    
    <footer class="bg-dark text-white text-center py-3 mt-5">
        <p class="mb-0 small">&copy; 2026 ZenSage - Basado en los criterios clínicos del Inventario de Ansiedad de Beck.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>