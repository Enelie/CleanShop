<?php
$pedidoId = (int) ($_GET['id'] ?? 0);
$pedido = $pedido ?? null;
$productos = $productos ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Pedido | CleanShop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, rgba(59,130,246,.35), transparent 35%),
                linear-gradient(135deg, #020617, #0f172a, #1e293b);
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

        .hero {
            background: linear-gradient(135deg, #2563eb, #0f172a);
            color: white;
            border-radius: 30px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0,0,0,.30);
        }

        .glass-card {
            background: rgba(255,255,255,.96);
            border-radius: 28px;
            box-shadow: 0 20px 45px rgba(0,0,0,.20);
            border: 1px solid rgba(255,255,255,.35);
        }

        .table thead th {
            background: #eff6ff;
            color: #1e3a8a;
            border: none;
            padding: 16px;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
        }

        .form-control {
            border-radius: 14px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            max-width: 110px;
        }

        .form-select {
            border-radius: 14px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
        }

        .quantity-control {
            max-width: 110px;
        }

        .btn-clean {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 14px;
            padding: 12px 18px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-clean:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            color: white;
        }

        .btn-cancel {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 14px;
            padding: 12px 18px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel:hover {
            background: #fecaca;
            color: #7f1d1d;
        }

        .money {
            color: #1d4ed8;
            font-weight: 800;
        }

        .badge-created {
            background: #dcfce7;
            color: #166534;
            padding: 8px 13px;
            border-radius: 999px;
            font-weight: 700;
        }

        .badge-cancelled {
            background: #fee2e2;
            color: #991b1b;
            padding: 8px 13px;
            border-radius: 999px;
            font-weight: 700;
        }

        .btn-remove-line {
            background: #fee2e2;
            color: #991b1b;
            border: none;
            border-radius: 12px;
            padding: 8px 12px;
            font-weight: 700;
        }

        .btn-remove-line:hover {
            background: #fecaca;
            color: #7f1d1d;
        }

        .add-product-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 18px;
        }

        .summary-label {
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
        }
    </style>
</head>

<body>

<div class="main-container">

    <a href="index.php?page=pedidos" class="back-link" aria-label="Volver a pedidos" title="Volver a pedidos">
        <i class="bi bi-arrow-left-circle-fill"></i>
    </a>

    <div class="hero mb-4">
        <h1 class="fw-bold mb-2">
            <i class="bi bi-pencil-square me-2"></i>
            Editar pedido
        </h1>
        <p class="mb-0">
            Ajusta las cantidades de los productos registrados en este pedido.
        </p>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger rounded-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="glass-card p-4 p-md-5">
        <?php if (!$pedido || empty($pedido['lineas'])): ?>
            <div class="alert alert-warning rounded-4 mb-0">
                No se encontró el pedido o no tiene productos.
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-4">
                <div>
                    <h3 class="fw-bold mb-2">Pedido #<?= htmlspecialchars($pedidoId) ?></h3>
                    <p class="mb-1"><strong>Cliente:</strong> <?= htmlspecialchars($pedido['cliente']) ?></p>
                    <p class="mb-1"><strong>Fecha:</strong> <?= htmlspecialchars($pedido['fecha']) ?></p>
                </div>
                <div class="text-md-end">
                    <?php if ($pedido['estado'] === 'CREADO'): ?>
                        <span class="badge-created">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            CREADO
                        </span>
                    <?php else: ?>
                        <span class="badge-cancelled">
                            <i class="bi bi-x-circle-fill me-1"></i>
                            CANCELADO
                        </span>
                    <?php endif; ?>
                    <div class="summary-label mt-3">Costo total</div>
                    <div class="fs-4 money mt-1" id="pedidoTotal">
                        S/ <?= number_format((float)$pedido['total'], 2) ?>
                    </div>
                </div>
            </div>

            <?php if ($pedido['estado'] === 'CREADO'): ?>
                <form action="index.php?page=actualizar_pedido" method="POST" class="needs-validation" novalidate>
                    <input type="hidden" name="pedido_id" value="<?= htmlspecialchars($pedidoId) ?>">
                    <input type="hidden" name="nuevos_productos_json" id="nuevosProductosJson" value="[]">

                    <div class="table-responsive mb-4">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio unitario</th>
                                    <th>Cantidad</th>
                                    <th>Stock disponible</th>
                                    <th>Total</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="lineasPedido">
                                <?php foreach ($pedido['lineas'] as $item): ?>
                                    <?php
                                    $precio = (float) $item['precio'];
                                    $cantidad = (int) $item['cantidad'];
                                    $stockDisponible = (int) $item['stock'];
                                    $maxCantidad = $cantidad + $stockDisponible;
                                    ?>
                                    <tr class="order-line">
                                        <td class="fw-bold"><?= htmlspecialchars($item['producto']) ?></td>
                                        <td>S/ <?= number_format($precio, 2) ?></td>
                                        <td>
                                            <input
                                                type="number"
                                                name="cantidades[<?= htmlspecialchars($item['id']) ?>]"
                                                class="form-control quantity-control quantity-input"
                                                value="<?= htmlspecialchars($cantidad) ?>"
                                                min="1"
                                                max="<?= htmlspecialchars($maxCantidad) ?>"
                                                step="1"
                                                data-price="<?= htmlspecialchars((string) $precio) ?>"
                                                required>
                                            <div class="invalid-feedback">
                                                Cantidad inválida.
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($stockDisponible) ?></td>
                                        <td class="money line-total">S/ <?= number_format((float)$item['total'], 2) ?></td>
                                        <td>
                                            <button
                                                type="button"
                                                class="btn-remove-line remove-existing-line"
                                                data-line-id="<?= htmlspecialchars($item['id']) ?>">
                                                <i class="bi bi-trash-fill me-1"></i>
                                                Quitar
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div id="removedLinesContainer"></div>

                    <div class="add-product-box mb-4">
                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-plus-circle-fill text-primary me-2"></i>
                            Agregar producto
                        </h5>

                        <div class="row g-3 align-items-end">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Producto</label>
                                <select id="newProductSelect" class="form-select">
                                    <option value="">Seleccione un producto</option>
                                    <?php foreach ($productos as $producto): ?>
                                        <option
                                            value="<?= htmlspecialchars($producto['id']) ?>"
                                            data-name="<?= htmlspecialchars($producto['nombre']) ?>"
                                            data-price="<?= htmlspecialchars($producto['precio']) ?>"
                                            data-stock="<?= htmlspecialchars($producto['stock']) ?>">
                                            <?= htmlspecialchars($producto['nombre']) ?>
                                            - S/ <?= number_format((float)$producto['precio'], 2) ?>
                                            | Stock: <?= htmlspecialchars($producto['stock']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Cantidad</label>
                                <input type="number" id="newProductQuantity" class="form-control quantity-control" min="1" step="1" value="1">
                            </div>

                            <div class="col-md-3">
                                <button type="button" id="addProductButton" class="btn-clean w-100">
                                    <i class="bi bi-plus-lg me-2"></i>
                                    Agregar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 flex-wrap">
                        <button type="submit" class="btn-clean">
                            <i class="bi bi-save-fill me-2"></i>
                            Guardar cambios
                        </button>

                        <a href="index.php?page=pedidos" class="btn btn-outline-secondary rounded-4 px-4">
                            Cancelar edición
                        </a>
                    </div>
                </form>
            <?php else: ?>
                <div class="alert alert-secondary rounded-4">
                    Este pedido está cancelado y no se puede editar.
                </div>
                <a href="index.php?page=pedidos" class="btn-clean">
                    <i class="bi bi-arrow-left me-2"></i>
                    Volver a pedidos
                </a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<script>
    const lineasPedido = document.getElementById('lineasPedido');
    const pedidoTotal = document.getElementById('pedidoTotal');
    const removedLinesContainer = document.getElementById('removedLinesContainer');
    const newProductSelect = document.getElementById('newProductSelect');
    const newProductQuantity = document.getElementById('newProductQuantity');
    const addProductButton = document.getElementById('addProductButton');
    const nuevosProductosJson = document.getElementById('nuevosProductosJson');
    let newProducts = [];

    function formatMoney(value) {
        return 'S/ ' + value.toFixed(2);
    }

    function updateTotals() {
        let total = 0;

        document.querySelectorAll('.quantity-input').forEach((input) => {
            if (input.disabled) {
                return;
            }

            const price = parseFloat(input.dataset.price);
            const quantity = parseInt(input.value || '0', 10);
            const lineTotal = price * quantity;
            total += Number.isFinite(lineTotal) ? lineTotal : 0;

            const row = input.closest('tr');
            const totalCell = row.querySelector('.line-total');
            totalCell.textContent = formatMoney(Number.isFinite(lineTotal) ? lineTotal : 0);
        });

        if (pedidoTotal) {
            pedidoTotal.textContent = formatMoney(total);
        }
    }

    function syncNewProducts() {
        nuevosProductosJson.value = JSON.stringify(newProducts.map((product) => ({
            id: product.id,
            cantidad: product.quantity
        })));
    }

    function bindQuantityInput(input) {
        input.addEventListener('input', updateTotals);
    }

    document.querySelectorAll('.quantity-input').forEach(bindQuantityInput);
    updateTotals();

    document.querySelectorAll('.remove-existing-line').forEach((button) => {
        button.addEventListener('click', () => {
            const row = button.closest('tr');
            const input = row.querySelector('.quantity-input');
            const hidden = document.createElement('input');

            hidden.type = 'hidden';
            hidden.name = 'eliminados[]';
            hidden.value = button.dataset.lineId;
            removedLinesContainer.appendChild(hidden);

            input.disabled = true;
            row.remove();
            updateTotals();
        });
    });

    addProductButton?.addEventListener('click', () => {
        const option = newProductSelect.options[newProductSelect.selectedIndex];

        if (!option || !option.value) {
            newProductSelect.classList.add('is-invalid');
            return;
        }

        const productId = option.value;
        const name = option.dataset.name;
        const price = parseFloat(option.dataset.price);
        const stock = parseInt(option.dataset.stock || '0', 10);
        const quantity = parseInt(newProductQuantity.value || '0', 10);

        if (!Number.isInteger(quantity) || quantity <= 0 || quantity > stock) {
            newProductQuantity.classList.add('is-invalid');
            return;
        }

        newProductSelect.classList.remove('is-invalid');
        newProductQuantity.classList.remove('is-invalid');

        const existing = newProducts.find((product) => product.id === productId);
        if (existing) {
            if (existing.quantity + quantity > stock) {
                newProductQuantity.classList.add('is-invalid');
                return;
            }
            existing.quantity += quantity;
            const input = document.querySelector(`.new-product-input[data-product-id="${productId}"]`);
            input.value = existing.quantity;
        } else {
            newProducts.push({ id: productId, quantity });

            const row = document.createElement('tr');
            row.className = 'order-line new-product-line';
            row.dataset.productId = productId;
            row.innerHTML = `
                <td class="fw-bold">${name}</td>
                <td>${formatMoney(price)}</td>
                <td>
                    <input
                        type="number"
                        class="form-control quantity-control quantity-input new-product-input"
                        value="${quantity}"
                        min="1"
                        max="${stock}"
                        step="1"
                        data-price="${price}"
                        data-product-id="${productId}"
                        required>
                    <div class="invalid-feedback">Cantidad inválida.</div>
                </td>
                <td>${stock}</td>
                <td class="money line-total">${formatMoney(price * quantity)}</td>
                <td>
                    <button type="button" class="btn-remove-line remove-new-line">
                        <i class="bi bi-trash-fill me-1"></i>
                        Quitar
                    </button>
                </td>
            `;
            lineasPedido.appendChild(row);

            const input = row.querySelector('.quantity-input');
            bindQuantityInput(input);
            input.addEventListener('input', () => {
                const product = newProducts.find((item) => item.id === productId);
                product.quantity = parseInt(input.value || '0', 10);
                syncNewProducts();
            });

            row.querySelector('.remove-new-line').addEventListener('click', () => {
                newProducts = newProducts.filter((product) => product.id !== productId);
                row.remove();
                syncNewProducts();
                updateTotals();
            });
        }

        syncNewProducts();
        updateTotals();
        newProductSelect.value = '';
        newProductQuantity.value = '1';
    });

    document.querySelectorAll('.needs-validation').forEach((form) => {
        form.addEventListener('submit', (event) => {
            syncNewProducts();
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        });
    });
</script>

</body>
</html>
