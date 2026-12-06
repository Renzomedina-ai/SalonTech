<?php

require_once __DIR__ . "/../persistencia/MaterialPersistencia.php";

class MaterialLogica
{
    private MaterialPersistencia $persistencia;

    public function __construct()
    {
        $this->persistencia = new MaterialPersistencia();
    }

    public function listarMateriales(): array
    {
        return $this->persistencia->obtenerTodos();
    }

    public function registrarMaterial(string $nombre, string $codigo, string $estado = "disponible"): array
    {
        $nombre = trim($nombre);
        $codigo = strtoupper(trim($codigo));
        $estadosPermitidos = ["disponible", "prestado"];

        if ($nombre === "" || $codigo === "") {
            return [
                "ok" => false,
                "mensaje" => "El nombre y el código del material son obligatorios."
            ];
        }

        if (!in_array($estado, $estadosPermitidos, true)) {
            return [
                "ok" => false,
                "mensaje" => "El estado del material no es válido."
            ];
        }

        $guardado = $this->persistencia->registrar($nombre, $codigo, $estado);

        if (!$guardado) {
            return [
                "ok" => false,
                "mensaje" => "No se pudo registrar el material. Revisá si el código ya existe."
            ];
        }

        return [
            "ok" => true,
            "mensaje" => "Material registrado correctamente."
        ];
    }
}