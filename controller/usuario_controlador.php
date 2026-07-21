<?php
require_once "model/usuario_modelo.php";

class UsuarioControlador {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModelo();
    }

    public function Inicio() {
        require_once "view/iniciarSesion_view.php";
    }

    public function RegistroVista() {
        require_once "view/registro_view.php";
    }

    public function RegistrarAlumno() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombres = $_POST['nombres'];
            $correo = $_POST['correo'];
            $password = $_POST['password'];
            $ciclo = $_POST['ciclo'];
            $genero = $_POST['genero'];

            $exito = $this->model->registrar($nombres, $correo, $password, $ciclo, $genero);

            if ($exito) {
                
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

               
                $user = $this->model->buscarPorCorreo($correo);

                if ($user) {
                    $_SESSION['id_usuario'] = $user['id_usuario'];
                    $_SESSION['nombres'] = $user['nombres'];
                    $_SESSION['correo'] = $user['correo'];
                    $_SESSION['ciclo'] = $user['ciclo'];
                    $_SESSION['genero'] = $user['genero'];
                }

                header("Location: index.php?c=inventarioBeck");
                exit();
                
            } else {
                header("Location: index.php?c=usuario&a=RegistroVista&error=1");
                exit();
            }
        }
    }

    public function Autenticar() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $correo = $_POST['correo'];
            $password = $_POST['password'];

            $user = $this->model->buscarPorCorreo($correo);

            if ($user && password_verify($password, $user['password_hash'])) {
                
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['id_usuario'] = $user['id_usuario'];
                $_SESSION['nombres'] = $user['nombres'];
                $_SESSION['correo'] = $user['correo'];

                $ultimoTest = $this->model->obtenerUltimoTest($user['id_usuario']);

                if ($ultimoTest) {
                    header("Location: index.php?c=bienestar&a=Resultado&puntos=" . $ultimoTest['puntaje_total'] . "&nivel=" . $ultimoTest['nivel_ansiedad']);
                    exit();
                } else {
                    header("Location: index.php?c=inventarioBeck");
                    exit();
                }

            } else {
                header("Location: index.php?c=usuario&error=auth");
                exit();
            }
        }
    }

    public function CerrarSesion() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header("Location: index.php?c=inicio");
        exit();
    }
}