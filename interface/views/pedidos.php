<?php
$totalPedidos = count($pedidos ?? []);
$pedidosCreados = 0;
$pedidosCancelados = 0;

foreach ($pedidos ?? [] as $pedido) {
    if ($pedido['estado'] === 'CREADO') {
        $pedidosCreados++;
    }

    if ($pedido['estado'] === 'CANCELADO') {
        $pedidosCancelados++;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos | CleanShop</title>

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
            background: linear-gradient(135deg, #1d4ed8, #0f172a);
            color: white;
            border-radius: 30px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0,0,0,.30);
        }

        .stat-card {
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 22px;
            padding: 20px;
            text-align: center;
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

        .btn-cancel {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 12px;
            padding: 8px 14px;
            text-decoration: none;
            font-weight: 700;
            border: none;
        }

        .btn-cancel:hover {
            background: #fecaca;
            color: #7f1d1d;
        }

        .btn-clean {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border-radius: 14px;
            padding: 11px 18px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }

        .btn-clean:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            color: white;
        }

        .empty-box {
            padding: 60px 20px;
            text-align: center;
        }

        .money {
            color: #1d4ed8;
            font-weight: 800;
        }

        .products-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .product-line {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .actions-cell {
            min-width: 220px;
        }

        .order-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: nowrap;
        }

        .order-actions .btn-clean,
        .order-actions .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 86px;
            padding: 8px 12px;
            font-size: 13px;
            white-space: nowrap;
        }

        .action-muted {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }
    </style>
</head>

<body>

<div class="main-container">

    <a href="index.php?page=dashboard" class="back-link" aria-label="Volver al dashboard" title="Volver al dashboard">
        <i class="bi bi-arrow-left-circle-fill"></i>
    </a>

    <div class="hero mb-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="fw-bold mb-2">
                    <i class="bi bi-clipboard-data-fill me-2"></i>
                    Gestión de Pedidos
                </h1>
                <p class="mb-0">
                    Visualiza los pedidos registrados y controla su estado desde un solo lugar.
                </p>
            </div>

            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="row g-3">
                    <div class="col-4">
                        <div class="stat-card">
                            <h3 class="fw-bold"><?= $totalPedidos ?></h3>
                            <small>Total</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card">
                            <h3 class="fw-bold"><?= $pedidosCreados ?></h3>
                            <small>Creados</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-card">
                            <h3 class="fw-bold"><?= $pedidosCancelados ?></h3>
                            <small>Cancelados</small>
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

        <div class="col-12">
            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <div>
                        <h3 class="fw-bold mb-1">Pedidos registrados</h3>
                        <p class="text-muted mb-0">
                            Revisa los pedidos creados y cancela los que ya no correspondan.
                        </p>
                    </div>

                    <a href="index.php?page=crear_pedido" class="btn-clean">
                        <i class="bi bi-plus-circle-fill me-2"></i>
                        Nuevo pedido
                    </a>
                </div>

                <?php if (empty($pedidos)): ?>
                    <div class="empty-box">
                        <i class="bi bi-inboxes display-3 text-primary"></i>
                        <h4 class="fw-bold mt-3">No hay pedidos registrados</h4>
                        <p class="text-muted">
                            Crea un pedido para empezar a gestionar las ventas.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Productos</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($pedidos as $pedido): ?>
                                    <tr>
                                        <td>
                                            <i class="bi bi-person-circle text-primary me-1"></i>
                                            <?= htmlspecialchars($pedido['cliente']) ?>
                                        </td>

                                        <td>
                                            <div class="products-list">
                                                <?php foreach (explode('||', $pedido['productos']) as $productoPedido): ?>
                                                    <span class="product-line">
                                                        <i class="bi bi-box-seam text-primary"></i>
                                                        <?= htmlspecialchars($productoPedido) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>

                                        <td class="money">
                                            S/ <?= number_format((float)$pedido['total'], 2) ?>
                                        </td>

                                        <td>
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
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($pedido['fecha']) ?>
                                        </td>

                                        <td class="actions-cell">
                                            <div class="order-actions">
                                            <a
                                                href="index.php?page=editar_pedido&id=<?= htmlspecialchars($pedido['pedido_id']) ?>"
                                                class="btn-clean">
                                                <i class="bi bi-pencil-square me-1"></i>
                                                Editar
                                            </a>
                                            <?php if ($pedido['estado'] === 'CREADO'): ?>
                                                <a
                                                    href="index.php?page=cancelar_pedido&id=<?= htmlspecialchars($pedido['pedido_id']) ?>"
                                                    class="btn-cancel"
                                                    onclick="return confirm('¿Deseas cancelar todo el pedido?')">
                                                    <i class="bi bi-x-lg me-1"></i>
                                                    Cancelar
                                                </a>
                                            <?php else: ?>
                                                <span class="action-muted">Cancelado</span>
                                            <?php endif; ?>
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

</body>
</html>
