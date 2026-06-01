<?php
$totalProductos = $totalProductos ?? 0;
$totalPedidos = $totalPedidos ?? 0;
$pedidosCreados = $pedidosCreados ?? 0;
$pedidosCancelados = $pedidosCancelados ?? 0;
$porcentajeCreados = $porcentajeCreados ?? 0;
$porcentajeCancelados = $porcentajeCancelados ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | CleanShop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #020617, #0f172a, #1e293b);
            font-family: 'Segoe UI', sans-serif;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: rgba(15, 23, 42, .95);
            color: white;
            padding: 28px 22px;
            border-right: 1px solid rgba(255,255,255,.08);
        }

        .brand {
            font-size: 26px;
            font-weight: 900;
            margin-bottom: 35px;
        }

        .nav-link-custom {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px 16px;
            border-radius: 16px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .nav-link-custom:hover,
        .nav-link-custom.active {
            background: #2563eb;
            color: white;
        }

        .content {
            flex: 1;
            padding: 40px;
        }

        .hero {
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            border-radius: 32px;
            padding: 38px;
            box-shadow: 0 25px 55px rgba(0,0,0,.32);
        }

        .stat-card {
            background: white;
            border-radius: 26px;
            padding: 26px;
            box-shadow: 0 18px 40px rgba(0,0,0,.18);
        }

        .stat-icon {
            width: 62px;
            height: 62px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 18px;
        }

        .quick-card {
            background: rgba(255,255,255,.96);
            border-radius: 26px;
            padding: 26px;
            box-shadow: 0 18px 40px rgba(0,0,0,.18);
            transition: .25s;
            text-decoration: none;
            color: #0f172a;
            display: block;
        }

        .quick-card:hover {
            transform: translateY(-6px);
            color: #0f172a;
        }

        .banner {
            background: white;
            border-radius: 30px;
            padding: 32px;
            box-shadow: 0 18px 40px rgba(0,0,0,.18);
        }

        .progress {
            height: 14px;
            border-radius: 999px;
        }

        .clean-btn {
            background: #2563eb;
            color: white;
            border-radius: 16px;
            padding: 12px 18px;
            text-decoration: none;
            font-weight: 700;
        }

        .clean-btn:hover {
            background: #1d4ed8;
            color: white;
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            <i class="bi bi-bag-check-fill me-2"></i>
            CleanShop
        </div>

        <a href="index.php?page=dashboard" class="nav-link-custom active">
            <i class="bi bi-house-door-fill me-2"></i> Dashboard
        </a>

        <a href="index.php?page=productos" class="nav-link-custom">
            <i class="bi bi-box-seam me-2"></i> Productos
        </a>

        <a href="index.php?page=crear_pedido" class="nav-link-custom">
            <i class="bi bi-cart-plus-fill me-2"></i> Crear pedido
        </a>

        <a href="index.php?page=pedidos" class="nav-link-custom">
            <i class="bi bi-clipboard-data-fill me-2"></i> Pedidos
        </a>
    </aside>

    <main class="content">

        <div class="hero mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="fw-bold mb-2">Panel principal</h1>
                    <p class="mb-0">
                        Bienvenido al sistema web CleanShop. Gestiona productos,
                        pedidos y movimientos desde un panel moderno.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-4 mt-md-0">
                    <a href="index.php?page=crear_pedido" class="btn btn-light rounded-pill px-4 py-3 fw-bold">
                        <i class="bi bi-plus-circle-fill me-2"></i>
                        Nuevo pedido
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h2 class="fw-bold"><?= $totalProductos ?></h2>
                    <p class="text-muted mb-0">Productos registrados</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-cart-check-fill"></i>
                    </div>
                    <h2 class="fw-bold"><?= $totalPedidos ?></h2>
                    <p class="text-muted mb-0">Pedidos totales</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h2 class="fw-bold"><?= $pedidosCreados ?></h2>
                    <p class="text-muted mb-0">Pedidos creados</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <h2 class="fw-bold"><?= $pedidosCancelados ?></h2>
                    <p class="text-muted mb-0">Pedidos cancelados</p>
                </div>
            </div>

        </div>

        <div class="row g-4">

            <div class="col-lg-8">
                <div class="banner">
                    <h3 class="fw-bold mb-3">Resumen de pedidos</h3>

                    <p class="text-muted mb-2">Pedidos creados</p>
                    <div class="progress mb-3">
                        <div class="progress-bar" style="width: <?= $porcentajeCreados ?>%">
                            <?= $porcentajeCreados ?>%
                        </div>
                    </div>

                    <p class="text-muted mb-2">Pedidos cancelados</p>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-danger" style="width: <?= $porcentajeCancelados ?>%">
                            <?= $porcentajeCancelados ?>%
                        </div>
                    </div>

                    <a href="index.php?page=pedidos" class="clean-btn">
                        <i class="bi bi-eye-fill me-2"></i>
                        Ver pedidos
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="banner">
                    <h3 class="fw-bold mb-4">Accesos rápidos</h3>

                    <a href="index.php?page=productos" class="quick-card mb-3">
                        <h5 class="fw-bold">
                            <i class="bi bi-plus-square-fill text-primary me-2"></i>
                            Registrar producto
                        </h5>
                        <p class="text-muted mb-0">Agrega nuevos productos al catálogo.</p>
                    </a>

                    <a href="index.php?page=crear_pedido" class="quick-card">
                        <h5 class="fw-bold">
                            <i class="bi bi-cart-plus-fill text-primary me-2"></i>
                            Crear pedido
                        </h5>
                        <p class="text-muted mb-0">Registra una venta y actualiza el stock.</p>
                    </a>
                </div>
            </div>

        </div>

    </main>

</div>

</body>
</html>
