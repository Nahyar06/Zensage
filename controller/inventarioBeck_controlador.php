<?php

require_once "model/inventarioBeck_modelo.php";

class InventarioBeckControlador {
    private $model;

    public function __construct() {
        $this->model = new InventarioBeckModelo();
    }

    public function Inicio() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?c=usuario");
            exit();
        }

        require_once "view/inventarioBeck_view.php";
    }

    public function RegistrarTest() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?c=usuario");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['p'])) {
            $id_usuario = $_SESSION['id_usuario'];
            $respuestas = $_POST['p'];         
            $dimensiones = $_POST['dimension'];  
            
            $puntaje_total = 0;

            foreach ($respuestas as $valor) {
                $puntaje_total += intval($valor);
            }

 
            $nivel_ansiedad = "Mínima";
            if ($puntaje_total >= 14 && $puntaje_total <= 19) {
                $nivel_ansiedad = "Leve";
            } elseif ($puntaje_total >= 20 && $puntaje_total <= 28) {
                $nivel_ansiedad = "Moderada";
            } elseif ($puntaje_total >= 29) {
                $nivel_ansiedad = "Grave";
            }

            $this->model->registrarHistorial($id_usuario, $puntaje_total, $nivel_ansiedad);

            foreach ($respuestas as $numero => $valor) {
                $dim_actual = $dimensiones[$numero];
                $this->model->registrarRespuestaIndividual($id_usuario, $numero, $valor, $dim_actual);
            }

    
            header("Location: index.php?c=bienestar&a=Resultado&puntos=" . $puntaje_total . "&nivel=" . $nivel_ansiedad);
            exit();
        }
    }
}
