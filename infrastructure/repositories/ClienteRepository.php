<?php

namespace Infrastructure\Repositories;

use Infrastructure\Database\Conexion;

class ClienteRepository
{
    public function buscarPorNombre(string $nombre): array
    {
        try {
            $db = Conexion::getConnection();
            $stmt = $db->prepare('SELECT id, nombre, correo FROM clientes WHERE nombre LIKE :nombre LIMIT 10');
            $stmt->execute([':nombre' => $nombre . '%']);
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function obtenerPorId(int $id): ?array
    {
        try {
            $db = Conexion::getConnection();
            $stmt = $db->prepare('SELECT id, nombre, correo FROM clientes WHERE id = :id');
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (\Exception $e) {
            return null;
        }
    }

    public function obtenerTodos(): array
    {
        try {
            $db = Conexion::getConnection();
            $stmt = $db->prepare('SELECT id, nombre, correo FROM clientes ORDER BY nombre');
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }
}
