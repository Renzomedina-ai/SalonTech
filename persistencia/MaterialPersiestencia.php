<?php

require_once __DIR__ . "/conexion.php";

class MaterialPersistencia
{
    private mysqli $db;

    public function __construct()
    {
        $conexion = new Conexion();
        $this->db = $conexion->conectar();
    }

    public function obtenerTodos(): array
    {
        $sql = "SELECT * FROM materiales";
        $resultado = $this->db->query($sql);

        if (!$resultado) {
            return [];
        }

        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public function registrar(string $nombre, string $codigo, string $estado = "disponible"): bool
    {
        $sql = "INSERT INTO materiales (nombre, codigo, estado) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("sss", $nombre, $codigo, $estado);
        $exito = $stmt->execute();
        $stmt->close();

        return $exito;
    }
}