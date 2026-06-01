<?php

namespace Interface\Controllers;

require_once __DIR__ . '/../../application/usecases/CrearPedido.php';
require_once __DIR__ . '/../../application/usecases/CancelarPedido.php';
require_once __DIR__ . '/../../infrastructure/repositories/PedidoRepository.php';
require_once __DIR__ . '/../../infrastructure/repositories/ProductoRepository.php';
require_once __DIR__ . '/../../infrastructure/repositories/ClienteRepository.php';
require_once __DIR__ . '/../../domain/entities/Pedido.php';
require_once __DIR__ . '/../../domain/entities/Producto.php';
require_once __DIR__ . '/../../infrastructure/database/conexion.php';

use Application\UseCases\CrearPedido;
use Application\UseCases\CancelarPedido;
use Infrastructure\Repositories\PedidoRepository;
use Infrastructure\Repositories\ProductoRepository;
use Infrastructure\Repositories\ClienteRepository;
use Exception;

class PedidoController
{
    public function index(): array
    {
        $repository = new PedidoRepository();
        return $repository->findAll();
    }

    public function productos(): array
    {
        $repository = new ProductoRepository();
        return $repository->findAll();
    }

    public function clientes(): array
    {
        $repository = new ClienteRepository();
        return $repository->obtenerTodos();
    }

    public function edit(int $pedidoId): ?array
    {
        $repository = new PedidoRepository();
        return $repository->findPedidoConLineas($pedidoId);
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $pedidoInput = $_POST['pedido_id'] ?? '';
                $cantidades = $_POST['cantidades'] ?? [];
                $eliminados = $_POST['eliminados'] ?? [];
                $nuevosProductosInput = $_POST['nuevos_productos_json'] ?? '[]';

                if (!ctype_digit((string) $pedidoInput) || (int) $pedidoInput <= 0) {
                    throw new Exception('Pedido inválido.');
                }

                if (!is_array($cantidades)) {
                    throw new Exception('Las cantidades enviadas no son válidas.');
                }

                foreach ($cantidades as $cantidad) {
                    if (!ctype_digit((string) $cantidad) || (int) $cantidad <= 0) {
                        throw new Exception('Todas las cantidades deben ser enteros mayores que 0.');
                    }
                }

                if (!is_array($eliminados)) {
                    $eliminados = [];
                }

                $nuevosProductos = json_decode($nuevosProductosInput, true);

                if (!is_array($nuevosProductos)) {
                    throw new Exception('Los productos nuevos no son válidos.');
                }

                foreach ($nuevosProductos as $producto) {
                    $productoId = $producto['id'] ?? '';
                    $cantidad = $producto['cantidad'] ?? '';

                    if (!ctype_digit((string) $productoId) || (int) $productoId <= 0) {
                        throw new Exception('Selecciona productos válidos para agregar.');
                    }

                    if (!ctype_digit((string) $cantidad) || (int) $cantidad <= 0) {
                        throw new Exception('Las cantidades de productos nuevos deben ser mayores que 0.');
                    }
                }

                $repository = new PedidoRepository();
                $repository->actualizarLineas((int) $pedidoInput, $cantidades, $eliminados, $nuevosProductos);

                header('Location: index.php?page=pedidos&success=Pedido actualizado correctamente');
                exit;

            } catch (Exception $e) {
                $pedidoId = urlencode((string) ($_POST['pedido_id'] ?? ''));
                header('Location: index.php?page=editar_pedido&id=' . $pedidoId . '&error=' . urlencode($e->getMessage()));
                exit;
            }
        }
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $clienteId = $_POST['cliente_id'] ?? '';
                $productosJsonInput = $_POST['productos_json'] ?? '[]';

                if (!ctype_digit((string) $clienteId) || (int) $clienteId <= 0) {
                    throw new Exception('Selecciona un cliente válido.');
                }

                // Decodificar JSON
                $productosArray = json_decode($productosJsonInput, true);
                
                if (!is_array($productosArray) || empty($productosArray)) {
                    throw new Exception('Selecciona al menos un producto.');
                }

                $casoUso = new CrearPedido();
                $productosGuardados = 0;
                $errores = [];
                $fechaPedido = date('Y-m-d H:i:s');

                foreach ($productosArray as $productoData) {
                    $productoId = isset($productoData['id']) ? (int) trim($productoData['id']) : 0;
                    $cantidad = isset($productoData['cantidad']) ? (int) trim($productoData['cantidad']) : 1;
                    
                    if ($productoId <= 0 || $cantidad <= 0) {
                        continue;
                    }

                    try {
                        $casoUso->ejecutar((int) $clienteId, $productoId, $cantidad, $fechaPedido);
                        $productosGuardados++;
                    } catch (Exception $e) {
                        $errores[] = $e->getMessage();
                    }
                }

                if ($productosGuardados === 0) {
                    throw new Exception('No se pudo crear ningún pedido: ' . implode(', ', $errores));
                }

                $mensaje = "Se crearon $productosGuardados pedido(s) correctamente";
                if (!empty($errores)) {
                    $mensaje .= ". Errores: " . implode(", ", $errores);
                }

                header('Location: index.php?page=pedidos&success=' . urlencode($mensaje));
                exit;

            } catch (Exception $e) {
                header('Location: index.php?page=crear_pedido&error=' . urlencode($e->getMessage()));
                exit;
            }
        }
    }

    public function cancelar(): void
    {
        $pedidoInput = $_GET['id'] ?? '';

        if (ctype_digit((string) $pedidoInput) && (int) $pedidoInput > 0) {
            $pedidoId = (int) $pedidoInput;

            $casoUso = new CancelarPedido();
            $casoUso->ejecutar($pedidoId);

            header('Location: index.php?page=pedidos&success=Pedido cancelado correctamente');
            exit;
        }

        header('Location: index.php?page=pedidos&error=Pedido inválido');
        exit;
    }
}
