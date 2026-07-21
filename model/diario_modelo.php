<?php
require_once "model/conexion.php";

class DiarioModelo {
    private $db;

    public function __construct() {
        $this->db = Conexion::Conectar();
    }

    public function guardarNota($id_usuario, $emocion, $nota) {
        try {
            $query = "INSERT INTO diario_emociones (id_usuario, emocion_actual, nota_estudiante) 
                      VALUES (:id_usuario, :emocion, :nota)";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id_usuario", $id_usuario);
            $stmt->bindParam(":emocion", $emocion);
            $stmt->bindParam(":nota", $nota);

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function obtenerNotasRecientes($id_usuario, $limite = 5) {
        try {
            $limite = (int) $limite; // LIMIT no acepta parámetros bindeados en todos los drivers, se castea a int por seguridad
            $query = "SELECT emocion_actual, nota_estudiante, sentimiento, nivel_alerta, fecha_registro 
                      FROM diario_emociones 
                      WHERE id_usuario = :id_usuario 
                      ORDER BY fecha_registro DESC 
                      LIMIT $limite";

            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id_usuario", $id_usuario, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}
