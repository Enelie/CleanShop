<?php

namespace Domain\Entities;

class Pedido
{
    private ?int $id;
    private int $clienteId;
    private int $productoId;
    private int $cantidad;
    private float $total;
    private string $estado;
    private string $fecha;

    public function __construct(
        ?int $id,
        int $clienteId,
        int $productoId,
        int $cantidad,
        float $total,
        string $estado = 'CREADO',
        ?string $fecha = null
    ) {
        $this->id = $id;
        $this->clienteId = $clienteId;
        $this->productoId = $productoId;
        $this->cantidad = $cantidad;
        $this->total = $total;
        $this->estado = $estado;
        $this->fecha = $fecha ?? date('Y-m-d H:i:s');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClienteId(): int
    {
        return $this->clienteId;
    }

    public function getProductoId(): int
    {
        return $this->productoId;
    }

    public function getCantidad(): int
    {
        return $this->cantidad;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function getFecha(): string
    {
        return $this->fecha;
    }

    public function cancelar(): void
    {
        $this->estado = 'CANCELADO';
    }
}