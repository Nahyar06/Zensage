<?php
if (!isset($_GET['c'])) {
    require_once "controller/inicio_controlador.php";
    $controlador = new InicioControlador();
    call_user_func(array($controlador, "Inicio"));
} else {
    $controladores_validos = ["inicio", "usuario", "bienestar", "inventarioBeck"];
    $controlador = $_GET['c'];

    if (!in_array($controlador, $controladores_validos, true)) {
        http_response_code(404);
        die("Página no encontrada.");
    }

    require_once "controller/" . $controlador . "_controlador.php";
    $controladorClassName = ucwords($controlador) . "Controlador";
    $controladorObject = new $controladorClassName();

    $accion = isset($_GET['a']) ? $_GET['a'] : "Inicio";
    if (!method_exists($controladorObject, $accion)) {
        http_response_code(404);
        die("Acción no encontrada.");
    }

    call_user_func(array($controladorObject, $accion));
}