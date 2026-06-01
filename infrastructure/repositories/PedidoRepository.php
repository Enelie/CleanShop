<?php

namespace Infrastructure\Repositories;

use Domain\Entities\Pedido;
use Infrastructure\Database\Conexion;
use PDO;

class PedidoRepository
{
    public function save(Pedido $pedido): bool
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare(
            "INSERT INTO pedidos (cliente_id, producto_id, cantidad, total, estado, fecha)
             VALUES (:cliente_id, :producto_id, :cantidad, :total, :estado, :fecha)"
        );

        return $stmt->execute([
            ':cliente_id' => $pedido->getClienteId(),
            ':producto_id' => $pedido->getProductoId(),
            ':cantidad' => $pedido->getCantidad(),
            ':total' => $pedido->getTotal(),
            ':estado' => $pedido->getEstado(),
            ':fecha' => $pedido->getFecha()
        ]);
    }

    public function findAll(): array
    {
        $db = Conexion::getConnection();

        $stmt = $db->query(
            "SELECT
                MIN(p.id) AS pedido_id,
                p.cliente_id,
                c.nombre AS cliente,
                GROUP_CONCAT(CONCAT(pr.nombre, ' x', p.cantidad) ORDER BY p.id SEPARATOR '||') AS productos,
                SUM(p.total) AS total,
                CASE
                    WHEN SUM(CASE WHEN p.estado = 'CREADO' THEN 1 ELSE 0 END) > 0
                    THEN 'CREADO'
                    ELSE 'CANCELADO'
                END AS estado,
                p.fecha
             FROM pedidos p
             INNER JOIN clientes c ON p.cliente_id = c.id
             INNER JOIN productos pr ON p.producto_id = pr.id
             GROUP BY p.cliente_id, c.nombre, p.fecha
             ORDER BY p.fecha DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPedidoConLineas(int $id): ?array
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare(
            "SELECT cliente_id, fecha
             FROM pedidos
             WHERE id = :id
             LIMIT 1"
        );
        $stmt->execute([':id' => $id]);
        $clavePedido = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$clavePedido) {
            return null;
        }

        $stmt = $db->prepare(
            "SELECT
                c.nombre AS cliente,
                MIN(p.fecha) AS fecha,
                GROUP_CONCAT(CONCAT(pr.nombre, ' x', p.cantidad) ORDER BY p.id SEPARATOR '||') AS productos,
                SUM(p.total) AS total,
                CASE
                    WHEN SUM(CASE WHEN p.estado = 'CREADO' THEN 1 ELSE 0 END) > 0
                    THEN 'CREADO'
                    ELSE 'CANCELADO'
                END AS estado
             FROM pedidos p
             INNER JOIN clientes c ON p.cliente_id = c.id
             INNER JOIN productos pr ON p.producto_id = pr.id
             WHERE p.cliente_id = :cliente_id
               AND p.fecha = :fecha
             GROUP BY c.nombre"
        );
        $stmt->execute([
            ':cliente_id' => $clavePedido['cliente_id'],
            ':fecha' => $clavePedido['fecha'],
        ]);
        $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$pedido) {
            return null;
        }

        $stmtItems = $db->prepare(
            "SELECT
                p.id,
                p.producto_id,
                pr.nombre AS producto,
                pr.precio,
                pr.stock,
                p.cantidad,
                p.total
             FROM pedidos p
             INNER JOIN productos pr ON p.producto_id = pr.id
             WHERE p.cliente_id = :cliente_id
               AND p.fecha = :fecha
             ORDER BY p.id"
        );
        $stmtItems->execute([
            ':cliente_id' => $clavePedido['cliente_id'],
            ':fecha' => $clavePedido['fecha'],
        ]);

        $pedido['lineas'] = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

        return $pedido;
    }

    public function actualizarCantidades(int $id, array $cantidades): bool
    {
        return $this->actualizarLineas($id, $cantidades, [], []);
    }

    public function actualizarLineas(int $id, array $cantidades, array $eliminados, array $nuevosProductos): bool
    {
        $db = Conexion::getConnection();
        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                "SELECT cliente_id, fecha
                 FROM pedidos
                 WHERE id = :id
                 LIMIT 1"
            );
            $stmt->execute([':id' => $id]);
            $clavePedido = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$clavePedido) {
                throw new \Exception('El pedido no existe.');
            }

            $stmtLineas = $db->prepare(
                "SELECT
                    p.id,
                    p.producto_id,
                    p.cantidad,
                    p.estado,
                    pr.precio,
                    pr.stock
                 FROM pedidos p
                 INNER JOIN productos pr ON p.producto_id = pr.id
                 WHERE p.cliente_id = :cliente_id
                   AND p.fecha = :fecha
                 FOR UPDATE"
            );
            $stmtLineas->execute([
                ':cliente_id' => $clavePedido['cliente_id'],
                ':fecha' => $clavePedido['fecha'],
            ]);
            $lineas = $stmtLineas->fetchAll(PDO::FETCH_ASSOC);

            if (empty($lineas)) {
                throw new \Exception('El pedido no tiene productos.');
            }

            foreach ($lineas as $linea) {
                if ($linea['estado'] !== 'CREADO') {
                    throw new \Exception('No se puede editar un pedido cancelado.');
                }
            }

            $lineasPorId = [];
            foreach ($lineas as $linea) {
                $lineasPorId[(int) $linea['id']] = $linea;
            }

            $eliminadosNormalizados = [];
            foreach ($eliminados as $lineaId) {
                if (ctype_digit((string) $lineaId)) {
                    $eliminadosNormalizados[] = (int) $lineaId;
                }
            }
            $eliminadosNormalizados = array_values(array_unique($eliminadosNormalizados));

            foreach ($eliminadosNormalizados as $lineaId) {
                if (!isset($lineasPorId[$lineaId])) {
                    continue;
                }

                $linea = $lineasPorId[$lineaId];

                $stmtStock = $db->prepare(
                    "UPDATE productos
                     SET stock = stock + :cantidad
                     WHERE id = :producto_id"
                );
                $stmtStock->execute([
                    ':cantidad' => $linea['cantidad'],
                    ':producto_id' => $linea['producto_id'],
                ]);

                $stmtDelete = $db->prepare("DELETE FROM pedidos WHERE id = :id");
                $stmtDelete->execute([':id' => $lineaId]);
            }

            foreach ($lineas as $linea) {
                $lineaId = (int) $linea['id'];

                if (in_array($lineaId, $eliminadosNormalizados, true)) {
                    continue;
                }

                if (!array_key_exists($lineaId, $cantidades)) {
                    continue;
                }

                $nuevaCantidad = (int) $cantidades[$lineaId];

                if ($nuevaCantidad <= 0) {
                    throw new \Exception('Las cantidades deben ser mayores que 0.');
                }

                $cantidadActual = (int) $linea['cantidad'];
                $diferencia = $nuevaCantidad - $cantidadActual;

                if ($diferencia > 0 && (int) $linea['stock'] < $diferencia) {
                    throw new \Exception('Stock insuficiente para actualizar el producto ID ' . $linea['producto_id'] . '.');
                }

                if ($diferencia !== 0) {
                    $stmtStock = $db->prepare(
                        "UPDATE productos
                         SET stock = stock - :diferencia
                         WHERE id = :producto_id"
                    );
                    $stmtStock->execute([
                        ':diferencia' => $diferencia,
                        ':producto_id' => $linea['producto_id'],
                    ]);
                }

                $nuevoTotal = (float) $linea['precio'] * $nuevaCantidad;
                $stmtUpdate = $db->prepare(
                    "UPDATE pedidos
                     SET cantidad = :cantidad, total = :total
                     WHERE id = :id"
                );
                $stmtUpdate->execute([
                    ':cantidad' => $nuevaCantidad,
                    ':total' => $nuevoTotal,
                    ':id' => $lineaId,
                ]);
            }

            foreach ($nuevosProductos as $nuevoProducto) {
                $productoId = (int) $nuevoProducto['id'];
                $cantidad = (int) $nuevoProducto['cantidad'];

                if ($productoId <= 0 || $cantidad <= 0) {
                    throw new \Exception('Los productos nuevos no son válidos.');
                }

                $stmtProducto = $db->prepare(
                    "SELECT id, precio, stock
                     FROM productos
                     WHERE id = :id
                     FOR UPDATE"
                );
                $stmtProducto->execute([':id' => $productoId]);
                $producto = $stmtProducto->fetch(PDO::FETCH_ASSOC);

                if (!$producto) {
                    throw new \Exception('Uno de los productos agregados no existe.');
                }

                if ((int) $producto['stock'] < $cantidad) {
                    throw new \Exception('Stock insuficiente para agregar el producto ID ' . $productoId . '.');
                }

                $total = (float) $producto['precio'] * $cantidad;

                $stmtInsert = $db->prepare(
                    "INSERT INTO pedidos (cliente_id, producto_id, cantidad, total, estado, fecha)
                     VALUES (:cliente_id, :producto_id, :cantidad, :total, 'CREADO', :fecha)"
                );
                $stmtInsert->execute([
                    ':cliente_id' => $clavePedido['cliente_id'],
                    ':producto_id' => $productoId,
                    ':cantidad' => $cantidad,
                    ':total' => $total,
                    ':fecha' => $clavePedido['fecha'],
                ]);

                $stmtStock = $db->prepare(
                    "UPDATE productos
                     SET stock = stock - :cantidad
                     WHERE id = :producto_id"
                );
                $stmtStock->execute([
                    ':cantidad' => $cantidad,
                    ':producto_id' => $productoId,
                ]);
            }

            $stmtCount = $db->prepare(
                "SELECT COUNT(*) AS total
                 FROM pedidos
                 WHERE cliente_id = :cliente_id
                   AND fecha = :fecha"
            );
            $stmtCount->execute([
                ':cliente_id' => $clavePedido['cliente_id'],
                ':fecha' => $clavePedido['fecha'],
            ]);

            if ((int) $stmtCount->fetch()['total'] === 0) {
                throw new \Exception('El pedido debe tener al menos un producto.');
            }

            $db->commit();
            return true;
        } catch (\Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function cancelar(int $id): bool
    {
        $db = Conexion::getConnection();
        $db->beginTransaction();

        try {
            $stmt = $db->prepare(
                "SELECT cliente_id, fecha, estado
                 FROM pedidos
                 WHERE id = :id
                 LIMIT 1"
            );
            $stmt->execute([':id' => $id]);
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$pedido) {
                $db->rollBack();
                return false;
            }

            $stmt = $db->prepare(
                "UPDATE pedidos
                 SET estado = 'CANCELADO'
                 WHERE cliente_id = :cliente_id
                   AND fecha = :fecha
                   AND estado = 'CREADO'"
            );

            $result = $stmt->execute([
                ':cliente_id' => $pedido['cliente_id'],
                ':fecha' => $pedido['fecha'],
            ]);

            $db->commit();
            return $result;
        } catch (\Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public function registrarEvento(string $nombreEvento, string $descripcion): bool
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare(
            "INSERT INTO eventos (nombre_evento, descripcion)
             VALUES (:nombre_evento, :descripcion)"
        );

        return $stmt->execute([
            ':nombre_evento' => $nombreEvento,
            ':descripcion' => $descripcion
        ]);
    }

    public function countAll(): int
    {
        $db = Conexion::getConnection();
        $stmt = $db->query("SELECT COUNT(*) AS total FROM pedidos");
        return (int) $stmt->fetch()['total'];
    }

    public function countByEstado(string $estado): int
    {
        $db = Conexion::getConnection();

        $stmt = $db->prepare("SELECT COUNT(*) AS total FROM pedidos WHERE estado = :estado");
        $stmt->execute([':estado' => $estado]);

        return (int) $stmt->fetch()['total'];
    }

    public function countEventos(): int
    {
        $db = Conexion::getConnection();
        $stmt = $db->query("SELECT COUNT(*) AS total FROM eventos");
        return (int) $stmt->fetch()['total'];
    }
}
