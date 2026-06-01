<?php

namespace Application\UseCases;

use Domain\Entities\Pedido;
use Infrastructure\Repositories\PedidoRepository;
use Infrastructure\Repositories\ProductoRepository;
use Exception;

class CrearPedido
{
    private PedidoRepository $pedidoRepository;
    private ProductoRepository $productoRepository;

    public function __construct()
    {
        $this->pedidoRepository = new PedidoRepository();
        $this->productoRepository = new ProductoRepository();
    }

    public function ejecutar(int $clienteId, int $productoId, int $cantidad, string $fecha): bool
    {
        if ($clienteId <= 0) {
            throw new Exception("El ID del cliente debe ser mayor que 0.");
        }

        if ($productoId <= 0) {
            throw new Exception("Selecciona un producto válido.");
        }

        if ($cantidad <= 0) {
            throw new Exception("La cantidad debe ser mayor que 0.");
        }

        $producto = $this->productoRepository->findById($productoId);

        if (!$producto) {
            throw new Exception("El producto no existe.");
        }

        if ($producto['stock'] < $cantidad) {
            throw new Exception("Stock insuficiente para realizar el pedido.");
        }

        $total = $producto['precio'] * $cantidad;

        $pedido = new Pedido(
            null,
            $clienteId,
            $productoId,
            $cantidad,
            $total,
            'CREADO',
            $fecha
        );

        $this->pedidoRepository->save($pedido);

        $this->productoRepository->actualizarStock(
            $productoId,
            $cantidad
        );

        $this->pedidoRepository->registrarEvento(
            'PedidoCreado',
            'Se creó un pedido para el cliente ID ' . $clienteId .
            ' con el producto ID ' . $productoId .
            ' y cantidad ' . $cantidad
        );

        return true;
    }
}
