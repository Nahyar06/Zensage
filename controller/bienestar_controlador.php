<?php

require_once "model/diario_modelo.php";

class BienestarControlador {
    private $diarioModel;

    public function __construct() {
        $this->diarioModel = new DiarioModelo();
    }

    private function nivelValido($valor) {
        $niveles_validos = ['Mínima', 'Leve', 'Moderada', 'Grave'];
        return in_array($valor, $niveles_validos, true) ? $valor : 'Mínima';
    }

    public function Resultado() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?c=usuario");
            exit();
        }

        $puntos = isset($_GET['puntos']) ? intval($_GET['puntos']) : 0;
        $nivel = $this->nivelValido(isset($_GET['nivel']) ? $_GET['nivel'] : 'Mínima');
        $ml_msg = isset($_GET['ml_msg']) ? $_GET['ml_msg'] : null;

        $notasRecientes = $this->diarioModel->obtenerNotasRecientes($_SESSION['id_usuario'], 10);

        require_once "view/resultado_view.php";
    }

    public function GuardarNotaDiario() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?c=usuario");
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id_usuario = $_SESSION['id_usuario'];
            $emocion = isset($_POST['emocion']) ? $_POST['emocion'] : '';
            $nota = isset($_POST['nota']) ? $_POST['nota'] : '';

            $puntos = isset($_POST['puntos']) ? intval($_POST['puntos']) : 0;
            $nivel = $this->nivelValido(isset($_POST['nivel']) ? $_POST['nivel'] : 'Mínima');

            $exito = $this->diarioModel->guardarNota($id_usuario, $emocion, $nota);

            $sufijo = $exito ? "msg=diario_guardado" : "error=diario_fallo";

            header("Location: index.php?c=bienestar&a=Resultado&puntos=" . $puntos . "&nivel=" . urlencode($nivel) . "&" . $sufijo);
            exit();
        }
    }

    public function AnalizarDiario() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id_usuario'])) {
            header("Location: index.php?c=usuario");
            exit();
        }

        $puntos = isset($_POST['puntos']) ? intval($_POST['puntos']) : 0;
        $nivel = $this->nivelValido(isset($_POST['nivel']) ? $_POST['nivel'] : 'Mínima');

        $pythonBin = trim((string) shell_exec('command -v python3 2>/dev/null')) ?: 'D:\python 12\python.exe';
        $scriptPath = realpath(__DIR__ . "/../python-ml/analizar_diario.py") ?: (__DIR__ . "/../python-ml/analizar_diario.py");

        $descriptorspec = [
            0 => ["pipe", "r"],
            1 => ["pipe", "w"],
            2 => ["pipe", "w"],
        ];

        $proceso = proc_open(
            [$pythonBin, $scriptPath],
            $descriptorspec,
            $pipes,
            __DIR__ . "/../python-ml",
            null,
            ["bypass_shell" => true]
        );

        if (is_resource($proceso)) {
            fclose($pipes[0]);
            $stdout = stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            $stderr = stream_get_contents($pipes[2]);
            fclose($pipes[2]);
            proc_close($proceso);

            $mensaje = trim($stdout) !== '' ? trim($stdout) : trim($stderr);
            if ($mensaje === '') {
                $mensaje = "El análisis terminó sin mensajes.";
            }
        } else {
            $mensaje = "No se pudo ejecutar el análisis. Revisa que Python esté instalado y accesible.";
        }

        header("Location: index.php?c=bienestar&a=Resultado&puntos=" . $puntos . "&nivel=" . urlencode($nivel) . "&ml_msg=" . urlencode($mensaje));
        exit();
    }
}
