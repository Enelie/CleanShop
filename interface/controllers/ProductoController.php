<?php

namespace Interface\Controllers;

require_once __DIR__ . '/../../application/usecases/RegistrarProducto.php';
require_once __DIR__ . '/../../infrastructure/repositories/ProductoRepository.php';
require_once __DIR__ . '/../../domain/entities/Producto.php';
require_once __DIR__ . '/../../infrastructure/database/conexion.php';

use Application\UseCases\RegistrarProducto;
use Domain\Entities\Producto;
use Infrastructure\Repositories\ProductoRepository;
use Exception;

class ProductoController
{
    public function index(): array
    {
        $repository = new ProductoRepository();
        return $repository->findAll();
    }

    public function findForEdit(): ?array
    {
        $productoId = $_GET['edit'] ?? '';

        if (!ctype_digit((string) $productoId) || (int) $productoId <= 0) {
            return null;
        }

        $repository = new ProductoRepository();
        return $repository->findById((int) $productoId);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $nombre = trim((string) ($_POST['nombre'] ?? ''));
                $precioInput = $_POST['precio'] ?? '';
                $stockInput = $_POST['stock'] ?? '';

                if ($nombre === '') {
                    throw new Exception('El nombre del producto es obligatorio.');
                }

                if (strlen($nombre) < 2 || strlen($nombre) > 80) {
                    throw new Exception('El nombre del producto debe tener entre 2 y 80 caracteres.');
                }

                if (!preg_match('/^[\p{L}\s]+$/u', $nombre)) {
                    throw new Exception('El nombre del producto solo debe contener letras y espacios.');
                }

                if (!is_numeric($precioInput) || (float) $precioInput <= 0) {
                    throw new Exception('El precio debe ser un número mayor que 0.');
                }

                if (!ctype_digit((string) $stockInput)) {
                    throw new Exception('El stock debe ser un número entero igual o mayor que 0.');
                }

                $precio = (float) $precioInput;
                $stock = (int) $stockInput;

                $casoUso = new RegistrarProducto();
                $casoUso->ejecutar($nombre, $precio, $stock);

                header('Location: index.php?page=productos&success=Producto registrado correctamente');
                exit;

            } catch (Exception $e) {
                header('Location: index.php?page=productos&error=' . urlencode($e->getMessage()));
                exit;
            }
        }
    }

    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $idInput = $_POST['id'] ?? '';

                if (!ctype_digit((string) $idInput) || (int) $idInput <= 0) {
                    throw new Exception('Producto inválido.');
                }

                $data = $this->validateProductInput();

                $repository = new ProductoRepository();
                $productoExistente = $repository->findById((int) $idInput);

                if (!$productoExistente) {
                    throw new Exception('El producto no existe.');
                }

                $producto = new Producto(
                    (int) $idInput,
                    $data['nombre'],
                    $data['precio'],
                    $data['stock']
                );

                $repository->update($producto);

                header('Location: index.php?page=productos&success=Producto actualizado correctamente');
                exit;

            } catch (Exception $e) {
                header('Location: index.php?page=productos&error=' . urlencode($e->getMessage()));
                exit;
            }
        }
    }

    public function delete(): void
    {
        try {
            $idInput = $_GET['id'] ?? '';

            if (!ctype_digit((string) $idInput) || (int) $idInput <= 0) {
                throw new Exception('Producto inválido.');
            }

            $repository = new ProductoRepository();
            $productoId = (int) $idInput;

            if (!$repository->findById($productoId)) {
                throw new Exception('El producto no existe.');
            }

            if ($repository->countPedidosByProducto($productoId) > 0) {
                throw new Exception('No se puede eliminar un producto que ya tiene pedidos registrados.');
            }

            $repository->delete($productoId);

            header('Location: index.php?page=productos&success=Producto eliminado correctamente');
            exit;

        } catch (Exception $e) {
            header('Location: index.php?page=productos&error=' . urlencode($e->getMessage()));
            exit;
        }
    }

    private function validateProductInput(): array
    {
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $precioInput = $_POST['precio'] ?? '';
        $stockInput = $_POST['stock'] ?? '';

        if ($nombre === '') {
            throw new Exception('El nombre del producto es obligatorio.');
        }

        if (strlen($nombre) < 2 || strlen($nombre) > 80) {
            throw new Exception('El nombre del producto debe tener entre 2 y 80 caracteres.');
        }

        if (!preg_match('/^[\p{L}\s]+$/u', $nombre)) {
            throw new Exception('El nombre del producto solo debe contener letras y espacios.');
        }

        if (!is_numeric($precioInput) || (float) $precioInput <= 0) {
            throw new Exception('El precio debe ser un número mayor que 0.');
        }

        if (!ctype_digit((string) $stockInput)) {
            throw new Exception('El stock debe ser un número entero igual o mayor que 0.');
        }

        return [
            'nombre' => $nombre,
            'precio' => (float) $precioInput,
            'stock' => (int) $stockInput
        ];
    }
}
