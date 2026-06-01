<?php
$productos = $productos ?? [];
$productoEditar = $productoEditar ?? [];

$totalProductos = count($productos);
$stockTotal = 0;

foreach ($productos as $producto) {
    $stockTotal += (int) $producto['stock'];
}

$isEditing = !empty($productoEditar);
$formAction = $isEditing ? 'index.php?page=actualizar_producto' : 'index.php?page=guardar_producto';
$formTitle = $isEditing ? 'Editar producto' : 'Registrar producto';
$submitText = $isEditing ? 'Actualizar producto' : 'Guardar producto';
$submitIcon = $isEditing ? 'bi-pencil-square' : 'bi-save-fill';
$nombreValue = $productoEditar['nombre'] ?? '';
$precioValue = $productoEditar['precio'] ?? '';
$stockValue = $productoEditar['stock'] ?? '';
$showForm = isset($_GET['create']) || $isEditing;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos | CleanShop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-container {
            padding: 40px 6%;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            color: white;
            text-decoration: none;
            margin-bottom: 18px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.18);
            font-size: 22px;
        }

        .back-link:hover {
            color: white;
            background: rgba(255,255,255,.20);
        }

        .hero-card {
            background: linear-gradient(135deg, #2563eb, #0f172a);
            border-radius: 28px;
            padding: 35px;
            color: white;
            box-shadow: 0 20px 40px rgba(0,0,0,.25);
        }

        .glass-card {
            background: rgba(255,255,255,.95);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,.3);
            box-shadow: 0 15px 35px rgba(0,0,0,.18);
        }

        .stat-card {
            background: rgba(255,255,255,.15);
            border-radius: 18px;
            padding: 18px;
        }

        .form-control {
            border-radius: 14px;
            padding: 12px;
        }

        .btn-clean {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 12px 20px;
            font-weight: 600;
        }

        .btn-clean:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            color: white;
        }

        .btn-outline-clean {
            border: 1px solid #cbd5e1;
            color: #1d4ed8;
            background: white;
            border-radius: 12px;
            padding: 9px 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-outline-clean:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .btn-delete {
            border: none;
            color: #991b1b;
            background: #fee2e2;
            border-radius: 12px;
            padding: 9px 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-delete:hover {
            background: #fecaca;
            color: #7f1d1d;
        }

        .badge-stock {
            background: #dcfce7;
            color: #166534;
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 600;
        }

        .price {
            font-size: 20px;
            font-weight: 800;
            color: #1d4ed8;
        }

        .section-title {
            color: white;
            font-weight: 800;
        }

        .actions-row {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .product-name {
            font-weight: 800;
        }

        .products-table {
            margin-bottom: 0;
        }

        .products-table thead th {
            background: #eff6ff;
            color: #1e3a8a;
            border: none;
            padding: 16px;
            font-weight: 800;
        }

        .products-table tbody td {
            padding: 16px;
            vertical-align: middle;
        }

        .products-table tbody tr:hover {
            background: #f8fafc;
        }

        @media (max-width: 767px) {
            .actions-row {
                justify-content: flex-start;
            }
        }
    </style>
</head>

<body>

<div class="main-container">

    <a href="index.php?page=dashboard" class="back-link" aria-label="Volver al dashboard" title="Volver al dashboard">
        <i class="bi bi-arrow-left-circle-fill"></i>
    </a>

    <div class="hero-card mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-2">
                    <i class="bi bi-bag-check-fill me-2"></i>
                    Gestión de Productos
                </h1>
                <p class="mb-0">
                    Registra y visualiza los productos disponibles para los pedidos de CleanShop.
                </p>
            </div>

            <div class="col-md-4 mt-4 mt-md-0">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card text-center">
                            <h3 class="fw-bold"><?= $totalProductos ?></h3>
                            <small>Productos</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card text-center">
                            <h3 class="fw-bold"><?= $stockTotal ?></h3>
                            <small>Stock total</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success rounded-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= htmlspecialchars($_GET['success']) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger rounded-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <?php if ($showForm): ?>
        <div class="col-lg-4">
            <div class="glass-card p-4">
                <h4 class="fw-bold mb-3">
                    <i class="bi <?= $isEditing ? 'bi-pencil-square' : 'bi-plus-circle-fill' ?> text-primary me-2"></i>
                    <?= $formTitle ?>
                </h4>

                <form action="<?= $formAction ?>" method="POST" class="needs-validation" novalidate>
                    <?php if ($isEditing): ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($productoEditar['id']) ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre del producto</label>
                        <input
                            type="text"
                            name="nombre"
                            class="form-control"
                            placeholder="Ej. Teclado"
                            value="<?= htmlspecialchars($nombreValue) ?>"
                            minlength="2"
                            maxlength="80"
                            pattern="[A-Za-zÁÉÍÓÚáéíóúÑñÜü]+(\s+[A-Za-zÁÉÍÓÚáéíóúÑñÜü]+)*"
                            required>
                        <div class="invalid-feedback">
                            Ingresa un nombre válido usando solo letras y espacios.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Precio</label>
                        <input
                            type="number"
                            name="precio"
                            step="0.01"
                            min="0.01"
                            class="form-control"
                            placeholder="Ej. 89.90"
                            value="<?= htmlspecialchars((string) $precioValue) ?>"
                            required>
                        <div class="invalid-feedback">
                            Ingresa un precio mayor que 0.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Stock</label>
                        <input
                            type="number"
                            name="stock"
                            min="0"
                            step="1"
                            class="form-control"
                            placeholder="Ej. 15"
                            value="<?= htmlspecialchars((string) $stockValue) ?>"
                            required>
                        <div class="invalid-feedback">
                            Ingresa un stock entero igual o mayor que 0.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-clean w-100">
                        <i class="bi <?= $submitIcon ?> me-2"></i>
                        <?= $submitText ?>
                    </button>
                    <?php if ($showForm): ?>
                        <a href="index.php?page=productos" class="btn btn-outline-secondary w-100 rounded-4 mt-3">
                            Cancelar edición
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="<?= $showForm ? 'col-lg-8' : 'col-12' ?>">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                <h3 class="section-title mb-0">Productos registrados</h3>

                <?php if (!$showForm): ?>
                    <a href="index.php?page=productos&create=1" class="btn-clean text-decoration-none">
                        <i class="bi bi-plus-circle-fill me-2"></i>
                        Nuevo producto
                    </a>
                <?php endif; ?>
            </div>

            <div class="glass-card overflow-hidden">
                <?php if (empty($productos)): ?>
                    <div class="p-5 text-center">
                            <i class="bi bi-box-seam display-3 text-primary"></i>
                            <h4 class="fw-bold mt-3">Aún no hay productos</h4>
                            <p class="text-muted">Registra tu primer producto para visualizarlo aquí.</p>
                        <a href="index.php?page=productos&create=1" class="btn btn-clean mt-2">
                            <i class="bi bi-plus-circle-fill me-2"></i>
                            Nuevo producto
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table products-table align-middle">
                            <thead>
                                <tr>
                                    <th>Nombre del producto</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $producto): ?>
                                    <tr>
                                        <td>
                                            <span class="product-name">
                                                <?= htmlspecialchars($producto['nombre']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="price">
                                                S/ <?= number_format((float)$producto['precio'], 2) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge-stock">
                                                <?= htmlspecialchars($producto['stock']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="actions-row">
                                                <a
                                                    href="index.php?page=productos&edit=<?= htmlspecialchars($producto['id']) ?>"
                                                    class="btn-outline-clean"
                                                    title="Editar producto"
                                                    aria-label="Editar producto">
                                                    <i class="bi bi-pencil-square me-1"></i>
                                                    Editar
                                                </a>

                                                <a
                                                    href="index.php?page=eliminar_producto&id=<?= htmlspecialchars($producto['id']) ?>"
                                                    class="btn-delete"
                                                    title="Eliminar producto"
                                                    aria-label="Eliminar producto"
                                                    onclick="return confirm('Â¿Deseas eliminar este producto? Esta acciÃ³n no se puede deshacer.')">
                                                    <i class="bi bi-trash-fill me-1"></i>
                                                    Eliminar
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script>
    (() => {
        const forms = document.querySelectorAll('.needs-validation');

        forms.forEach((form) => {
            form.querySelectorAll('input, select, textarea').forEach((field) => {
                field.addEventListener('input', () => {
                    field.classList.toggle('is-invalid', !field.checkValidity());
                    field.classList.toggle('is-valid', field.checkValidity());
                });
            });

            form.addEventListener('submit', (event) => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add('was-validated');
            });
        });
    })();
</script>

</body>
</html>
