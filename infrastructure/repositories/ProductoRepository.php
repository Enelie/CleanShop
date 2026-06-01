<?php

namespace Infrastructure\Repositories;

use Domain\Entities\Producto;
use Infrastructure\Database\Conexion;
use PDO;

class ProductoRepository
{
    public function save(Producto $producto): bool
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare(
            "INSERT INTO productos (nombre, precio, stock)
             VALUES (:nombre, :precio, :stock)"
        );

        return $stmt->execute([
            ':nombre' => $producto->getNombre(),
            ':precio' => $producto->getPrecio(),
            ':stock' => $producto->getStock()
        ]);
    }

    public function findAll(): array
    {
        $db = Conexion::getConnection();

        $stmt = $db->query("SELECT * FROM productos ORDER BY id DESC");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id): ?array
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare("SELECT * FROM productos WHERE id = :id");
        $stmt->execute([':id' => $id]);

        $producto = $stmt->fetch(PDO::FETCH_ASSOC);

        return $producto ?: null;
    }

    public function update(Producto $producto): bool
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare(
            "UPDATE productos
             SET nombre = :nombre, precio = :precio, stock = :stock
             WHERE id = :id"
        );

        return $stmt->execute([
            ':id' => $producto->getId(),
            ':nombre' => $producto->getNombre(),
            ':precio' => $producto->getPrecio(),
            ':stock' => $producto->getStock()
        ]);
    }

    public function delete(int $id): bool
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare("DELETE FROM productos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function countPedidosByProducto(int $id): int
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare("SELECT COUNT(*) AS total FROM pedidos WHERE producto_id = :id");
        $stmt->execute([':id' => $id]);

        return (int) $stmt->fetch()['total'];
    }

    public function actualizarStock(int $productoId, int $cantidad): bool
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare(
            "UPDATE productos 
             SET stock = stock - :cantidad 
             WHERE id = :id AND stock >= :cantidad"
        );

        return $stmt->execute([
            ':cantidad' => $cantidad,
            ':id' => $productoId
        ]);
    }

    public function countAll(): int
    {
        $db = Conexion::getConnection();
        $stmt = $db->query("SELECT COUNT(*) AS total FROM productos");
        return (int) $stmt->fetch()['total'];
    }
}
