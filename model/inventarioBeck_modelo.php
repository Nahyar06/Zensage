<?php
require_once "model/conexion.php";

class InventarioBeckModelo {
    private $db;

    public function __construct() {
        $this->db = Conexion::Conectar();
    }

    public function registrarHistorial($id_usuario, $puntaje_total, $nivel_ansiedad) {
        try {
            $query = "INSERT INTO test_beck_historial (id_usuario, puntaje_total, nivel_ansiedad) 
                      VALUES (:id_usuario, :puntaje_total, :nivel_ansiedad)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id_usuario", $id_usuario);
            $stmt->bindParam(":puntaje_total", $puntaje_total);
            $stmt->bindParam(":nivel_ansiedad", $nivel_ansiedad);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function registrarRespuestaIndividual($id_usuario, $numero_pregunta, $valor_respuesta, $dimension) {
        try {
            $query = "INSERT INTO test_beck_respuestas (id_usuario, numero_pregunta, valor_respuesta, dimension) 
                      VALUES (:id_usuario, :numero_pregunta, :valor_respuesta, :dimension)";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id_usuario", $id_usuario);
            $stmt->bindParam(":numero_pregunta", $numero_pregunta);
            $stmt->bindParam(":valor_respuesta", $valor_respuesta);
            $stmt->bindParam(":dimension", $dimension);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
