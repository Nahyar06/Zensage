<?php
require_once "model/conexion.php";

class UsuarioModelo {
    private $db;

    public function __construct() {
        $this->db = Conexion::Conectar();
    }

    public function registrar($nombres, $correo, $password, $ciclo, $genero) {
        try {
            $query = "INSERT INTO usuarios (nombres, correo, password_hash, ciclo, genero) 
                      VALUES (:nombres, :correo, :password_hash, :ciclo, :genero)";
            
            $stmt = $this->db->prepare($query);
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            $stmt->bindParam(":nombres", $nombres);
            $stmt->bindParam(":correo", $correo);
            $stmt->bindParam(":password_hash", $password_hash);
            $stmt->bindParam(":ciclo", $ciclo);
            $stmt->bindParam(":genero", $genero);

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
    public function buscarPorCorreo($correo) {
        try {
            $query = "SELECT * FROM usuarios WHERE correo = :correo";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":correo", $correo);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function obtenerUltimoTest($id_usuario) {
        try {
            $query = "SELECT puntaje_total, nivel_ansiedad FROM test_beck_historial 
                      WHERE id_usuario = :id_usuario 
                      ORDER BY fecha_aplicacion DESC LIMIT 1";
            
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(":id_usuario", $id_usuario);
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return false;
        }
    }
}