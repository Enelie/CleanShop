<?php

namespace Application\UseCases;

use Infrastructure\Repositories\PedidoRepository;

class CancelarPedido
{
    private PedidoRepository $pedidoRepository;

    public function __construct()
    {
        $this->pedidoRepository = new PedidoRepository();
    }

    public function ejecutar(int $pedidoId): bool
    {
        $this->pedidoRepository->registrarEvento(
            'PedidoCancelado',
            'Se canceló el pedido con ID ' . $pedidoId
        );

        return $this->pedidoRepository->cancelar($pedidoId);
    }
}