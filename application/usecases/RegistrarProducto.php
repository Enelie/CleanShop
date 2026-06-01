<?php

namespace Application\UseCases;

use Domain\Entities\Producto;
use Infrastructure\Repositories\ProductoRepository;
use InvalidArgumentException;

class RegistrarProducto
{
    private ProductoRepository $productoRepository;

    public function __construct()
    {
        $this->productoRepository = new ProductoRepository();
    }

    public function ejecutar(string $nombre, float $precio, int $stock): bool
    {
        $nombre = trim($nombre);

        if ($nombre === '') {
            throw new InvalidArgumentException('El nombre del producto es obligatorio.');
        }

        if (strlen($nombre) < 2 || strlen($nombre) > 80) {
            throw new InvalidArgumentException('El nombre del producto debe tener entre 2 y 80 caracteres.');
        }

        if (!preg_match('/^[\p{L}\s]+$/u', $nombre)) {
            throw new InvalidArgumentException('El nombre del producto solo debe contener letras y espacios.');
        }

        if ($precio <= 0) {
            throw new InvalidArgumentException('El precio debe ser mayor que 0.');
        }

        if ($stock < 0) {
            throw new InvalidArgumentException('El stock no puede ser negativo.');
        }

        $producto = new Producto(
            null,
            $nombre,
            $precio,
            $stock
        );

        return $this->productoRepository->save($producto);
    }
}
