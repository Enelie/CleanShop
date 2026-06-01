<?php

require_once __DIR__ . '/../domain/entities/Cliente.php';
require_once __DIR__ . '/../domain/entities/Producto.php';
require_once __DIR__ . '/../domain/entities/Pedido.php';

require_once __DIR__ . '/../infrastructure/database/conexion.php';
require_once __DIR__ . '/../infrastructure/repositories/ProductoRepository.php';
require_once __DIR__ . '/../infrastructure/repositories/PedidoRepository.php';

require_once __DIR__ . '/../application/usecases/RegistrarProducto.php';
require_once __DIR__ . '/../application/usecases/CrearPedido.php';
require_once __DIR__ . '/../application/usecases/CancelarPedido.php';

require_once __DIR__ . '/../interface/controllers/ProductoController.php';
require_once __DIR__ . '/../interface/controllers/PedidoController.php';

require_once __DIR__ . '/../infrastructure/repositories/ClienteRepository.php';

use Interface\Controllers\ProductoController;
use Interface\Controllers\PedidoController;
use Infrastructure\Repositories\ProductoRepository;
use Infrastructure\Repositories\PedidoRepository;
use Infrastructure\Repositories\ClienteRepository;

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    case 'productos':
        $controller = new ProductoController();
        $productos = $controller->index();
        $productoEditar = $controller->findForEdit();
        require_once __DIR__ . '/../interface/views/productos.php';
        break;

    case 'guardar_producto':
        $controller = new ProductoController();
        $controller->store();
        break;

    case 'actualizar_producto':
        $controller = new ProductoController();
        $controller->update();
        break;

    case 'eliminar_producto':
        $controller = new ProductoController();
        $controller->delete();
        break;

    case 'crear_pedido':
        $controller = new PedidoController();
        $productos = $controller->productos();
        $clientes = $controller->clientes();
        require_once __DIR__ . '/../interface/views/crear_pedido.php';
        break;

    case 'guardar_pedido':
        $controller = new PedidoController();
        $controller->store();
        break;

    case 'pedidos':
        $controller = new PedidoController();
        $pedidos = $controller->index();
        require_once __DIR__ . '/../interface/views/pedidos.php';
        break;
    case 'editar_pedido':
        $controller = new PedidoController();
        $pedido = $controller->edit((int) ($_GET['id'] ?? 0));
        $productos = $controller->productos();
        require_once __DIR__ . '/../interface/views/editar_pedido.php';
        break;
    case 'actualizar_pedido':
        $controller = new PedidoController();
        $controller->update();
        break;
    case 'cancelar_pedido':
        $controller = new PedidoController();
        $controller->cancelar();
        break;

    case 'buscar_clientes':
        header('Content-Type: application/json');
        $q = $_GET['q'] ?? '';
        if (strlen($q) < 1) {
            echo json_encode(['error' => 'Búsqueda vacía']);
            exit;
        }
        $clienteRepository = new ClienteRepository();
        $clientes = $clienteRepository->buscarPorNombre($q);
        echo json_encode($clientes);
        exit;

    case 'dashboard':
        $productoRepository = new ProductoRepository();
        $pedidoRepository = new PedidoRepository();

        $totalProductos = $productoRepository->countAll();
        $totalPedidos = $pedidoRepository->countAll();
        $pedidosCreados = $pedidoRepository->countByEstado('CREADO');
        $pedidosCancelados = $pedidoRepository->countByEstado('CANCELADO');
        $totalEventos = $pedidoRepository->countEventos();

        $porcentajeCreados = $totalPedidos > 0 ? round(($pedidosCreados / $totalPedidos) * 100) : 0;
        $porcentajeCancelados = $totalPedidos > 0 ? round(($pedidosCancelados / $totalPedidos) * 100) : 0;

        require_once __DIR__ . '/../interface/views/dashboard.php';
        break;

    default:
        header('Location: index.php?page=productos');
        exit;
}
