<?php
$clientes = $clientes ?? [];
$productos = $productos ?? [];
$totalProductos = count($productos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Pedido | CleanShop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(37,99,235,.35), transparent 35%),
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
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            border-radius: 30px;
            padding: 35px;
            box-shadow: 0 25px 50px rgba(0,0,0,.30);
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -80px;
            width: 230px;
            height: 230px;
            background: rgba(255,255,255,.12);
            border-radius: 50%;
        }

        .glass-card {
            background: rgba(255,255,255,.96);
            border-radius: 28px;
            box-shadow: 0 20px 45px rgba(0,0,0,.20);
            border: 1px solid rgba(255,255,255,.4);
        }

        .step-card {
            background: #f8fafc;
            border-radius: 22px;
            padding: 22px;
            border: 1px solid #e2e8f0;
        }

        .step-number {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .form-control,
        .form-select {
            border-radius: 16px;
            padding: 13px;
            border: 1px solid #cbd5e1;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 .25rem rgba(37,99,235,.15);
            border-color: #2563eb;
        }

        .btn-clean {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            color: white;
            border-radius: 16px;
            padding: 14px 22px;
            font-weight: 700;
            box-shadow: 0 12px 25px rgba(37,99,235,.35);
        }

        .btn-clean:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            color: white;
            transform: translateY(-1px);
        }

        .summary-box {
            background: linear-gradient(135deg, #eff6ff, #f8fafc);
            border-radius: 24px;
            padding: 24px;
            border: 1px solid #dbeafe;
            position: sticky;
            top: 24px;
        }

        .mini-product {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .price {
            color: #2563eb;
            font-weight: 800;
        }

        /* Estilos para búsqueda de cliente */
        .search-container {
            position: relative;
        }

        .search-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #cbd5e1;
            border-top: none;
            border-radius: 0 0 16px 16px;
            max-height: 300px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }

        .search-dropdown.show {
            display: block;
        }

        .dropdown-item-search {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            transition: background 0.2s;
        }

        .dropdown-item-search:last-child {
            border-bottom: none;
        }

        .dropdown-item-search:hover {
            background: #eff6ff;
        }

        .dropdown-item-search.selected {
            background: #dbeafe;
            font-weight: 600;
        }

        /* Estilos para selección de productos */
        .productos-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 400px;
            overflow-y: auto;
            padding: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            background: #f8fafc;
        }

        .producto-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .producto-card:hover {
            border-color: #2563eb;
            background: #f0f7ff;
        }

        .producto-card.selected {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .producto-card input[type="checkbox"] {
            cursor: pointer;
            flex-shrink: 0;
        }

        .producto-card label {
            cursor: pointer;
            margin: 0;
            flex: 1;
        }

        .producto-info {
            flex: 1;
        }

        .producto-info .fw-semibold {
            display: block;
            font-size: 14px;
        }

        .producto-info small {
            display: block;
            font-size: 12px;
        }

        .selected-products {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .product-item {
            background: #dbeafe;
            border: 1px solid #2563eb;
            color: #1e40af;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .product-item-name {
            font-weight: 600;
            flex: 1;
            min-width: 150px;
        }

        .product-item-quantity {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .product-item-quantity input {
            width: 60px;
            padding: 4px 8px;
            border: 1px solid #2563eb;
            border-radius: 6px;
            font-size: 12px;
            text-align: center;
        }

        .product-item-remove {
            background: none;
            border: none;
            color: #1e40af;
            cursor: pointer;
            padding: 0;
            font-size: 18px;
        }

        .product-badge {
            background: #dbeafe;
            border: 1px solid #2563eb;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .product-badge button {
            background: none;
            border: none;
            color: #1e40af;
            cursor: pointer;
            padding: 0;
            font-size: 16px;
        }

        .client-badge {
            background: #dcfce7;
            border: 1px solid #22c55e;
            color: #166534;
            padding: 10px 14px;
            border-radius: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .client-badge button {
            background: none;
            border: none;
            color: #166534;
            cursor: pointer;
            padding: 0;
            font-size: 16px;
        }
    </style>
</head>

<body>

<div class="main-container">

    <a href="index.php?page=pedidos" class="back-link" aria-label="Volver a pedidos" title="Volver a pedidos">
        <i class="bi bi-arrow-left-circle-fill"></i>
    </a>

    <div class="hero mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-2">
                    <i class="bi bi-cart-check-fill me-2"></i>
                    Crear nuevo pedido
                </h1>
                <p class="mb-0">
                    Selecciona un cliente, elige un producto disponible y define la cantidad del pedido.
                </p>
            </div>
            <div class="col-lg-4 mt-4 mt-lg-0 text-lg-end">
                <span class="badge bg-light text-primary fs-6 rounded-pill px-4 py-3">
                    <?= $totalProductos ?> productos disponibles
                </span>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger rounded-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <div class="col-lg-8">
            <div class="glass-card p-4 p-md-5">
                <h3 class="fw-bold mb-4">
                    <i class="bi bi-receipt-cutoff text-primary me-2"></i>
                    Datos del pedido
                </h3>

                <form action="index.php?page=guardar_pedido" method="POST" class="needs-validation" novalidate>

                    <!-- Paso 1: Seleccionar Cliente -->
                    <div class="step-card mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="step-number me-3">1</div>
                            <div>
                                <h5 class="fw-bold mb-0">Seleccionar cliente</h5>
                                <small class="text-muted">Busca y selecciona un cliente por su nombre.</small>
                            </div>
                        </div>

                        <label class="form-label fw-semibold">Cliente</label>
                        <div class="search-container">
                            <input 
                                type="text" 
                                id="clienteSearch" 
                                class="form-control" 
                                placeholder="Escribe el nombre del cliente..."
                                autocomplete="off">
                            <div id="clienteDropdown" class="search-dropdown"></div>
                        </div>
                        <div id="clienteSeleccionado" class="mt-3"></div>
                        <input type="hidden" id="clienteId" name="cliente_id" value="">
                        <div class="invalid-feedback">
                            Selecciona un cliente válido.
                        </div>
                    </div>

                    <!-- Paso 2: Seleccionar Productos -->
                    <div class="step-card mb-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="step-number me-3">2</div>
                            <div>
                                <h5 class="fw-bold mb-0">Seleccionar productos</h5>
                                <small class="text-muted">Elige uno o más productos disponibles.</small>
                            </div>
                        </div>

                        <label class="form-label fw-semibold">Buscar producto</label>
                        <input 
                            type="text" 
                            id="productoSearch" 
                            class="form-control mb-3" 
                            placeholder="Escribe el nombre del producto...">

                        <div class="productos-container" id="productosContainer">
                            <?php foreach ($productos as $producto): ?>
                                <div class="producto-card">
                                    <input 
                                        class="form-check-input producto-checkbox" 
                                        type="checkbox" 
                                        id="prod<?= htmlspecialchars($producto['id']) ?>"
                                        value="<?= htmlspecialchars($producto['id']) ?>"
                                        data-nombre="<?= htmlspecialchars($producto['nombre']) ?>"
                                        data-precio="<?= htmlspecialchars($producto['precio']) ?>"
                                        data-stock="<?= htmlspecialchars($producto['stock']) ?>">
                                    <label class="form-check-label" for="prod<?= htmlspecialchars($producto['id']) ?>">
                                        <div class="producto-info">
                                            <div class="fw-semibold"><?= htmlspecialchars($producto['nombre']) ?></div>
                                            <small class="text-muted">
                                                S/ <?= number_format((float)$producto['precio'], 2) ?> | Stock: <?= htmlspecialchars($producto['stock']) ?>
                                            </small>
                                        </div>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="selected-products" id="productosSeleccionados"></div>
                        <input type="hidden" id="productosJson" name="productos_json" value="">
                        <div class="invalid-feedback">
                            Selecciona al menos un producto.
                        </div>
                    </div>

                    <div class="d-flex gap-3 flex-column flex-sm-row">
                        <button type="button" class="btn btn-outline-secondary w-100" onclick="cancelarPedido()">
                            <i class="bi bi-x-circle me-2"></i>
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-clean w-100">
                            <i class="bi bi-cart-check-fill me-2"></i>
                            Crear pedido
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <div class="col-lg-4">

            <div class="summary-box mb-4">
                <h4 class="fw-bold mb-3">
                    <i class="bi bi-calculator-fill text-primary me-2"></i>
                    Resumen del pedido
                </h4>

                <div id="resumenVacio" class="text-center text-muted">
                    <i class="bi bi-inbox display-3 mb-2 d-block"></i>
                    <p>Selecciona productos para ver el resumen</p>
                </div>

                <div id="resumenContenido" style="display: none;">
                    <div id="productosResumen"></div>
                    
                    <hr>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Total estimado:</span>
                        <span class="fs-3 price" id="totalResumen">S/ 0.00</span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
    // ===== OBJETO PARA ALMACENAR PRODUCTOS SELECCIONADOS =====
    let productosSeleccionadosData = {};

    // ===== BÚSQUEDA Y SELECCIÓN DE CLIENTE =====
    const clienteSearch = document.getElementById('clienteSearch');
    const clienteDropdown = document.getElementById('clienteDropdown');
    const clienteSeleccionado = document.getElementById('clienteSeleccionado');
    const clienteId = document.getElementById('clienteId');

    clienteSearch.addEventListener('input', async (e) => {
        const valor = e.target.value.toLowerCase().trim();
        clienteDropdown.innerHTML = '';

        if (valor.length === 0) {
            clienteDropdown.classList.remove('show');
            return;
        }

        try {
            const response = await fetch('index.php?page=buscar_clientes&q=' + encodeURIComponent(valor));
            const data = await response.json();

            if (data.error || data.length === 0) {
                clienteDropdown.innerHTML = '<div class="dropdown-item-search">No se encontraron clientes</div>';
            } else {
                data.forEach(cliente => {
                    const div = document.createElement('div');
                    div.className = 'dropdown-item-search';
                    div.innerHTML = `<strong>${htmlEscape(cliente.nombre)}</strong><br><small class="text-muted">${htmlEscape(cliente.correo || cliente.email || 'Sin correo')}</small>`;
                    div.addEventListener('click', () => seleccionarCliente(cliente));
                    clienteDropdown.appendChild(div);
                });
            }

            clienteDropdown.classList.add('show');
        } catch (error) {
            console.error('Error al buscar clientes:', error);
            clienteDropdown.innerHTML = '<div class="dropdown-item-search text-danger">Error al buscar clientes</div>';
            clienteDropdown.classList.add('show');
        }
    });

    function seleccionarCliente(cliente) {
        clienteSearch.value = cliente.nombre;
        clienteId.value = cliente.id;
        clienteDropdown.classList.remove('show');

        const badge = document.createElement('div');
        badge.className = 'client-badge';
        badge.innerHTML = `
            <i class="bi bi-person-check-fill"></i>
            ${htmlEscape(cliente.nombre)}
            <button type="button" onclick="limpiarCliente()">✕</button>
        `;
        clienteSeleccionado.innerHTML = '';
        clienteSeleccionado.appendChild(badge);
    }

    function limpiarCliente() {
        clienteSearch.value = '';
        clienteId.value = '';
        clienteSeleccionado.innerHTML = '';
        clienteDropdown.classList.remove('show');
    }

    // ===== BÚSQUEDA Y SELECCIÓN DE PRODUCTOS =====
    const productoSearch = document.getElementById('productoSearch');
    const productosContainer = document.getElementById('productosContainer');
    const productosSeleccionados = document.getElementById('productosSeleccionados');
    const productosJson = document.getElementById('productosJson');
    const resumenVacio = document.getElementById('resumenVacio');
    const resumenContenido = document.getElementById('resumenContenido');
    const productosResumen = document.getElementById('productosResumen');
    const totalResumen = document.getElementById('totalResumen');

    const checkboxes = document.querySelectorAll('.producto-checkbox');

    productoSearch.addEventListener('input', (e) => {
        const valor = e.target.value.toLowerCase().trim();

        checkboxes.forEach(checkbox => {
            const card = checkbox.closest('.producto-card');
            const nombre = checkbox.dataset.nombre.toLowerCase();
            const visible = nombre.includes(valor);
            card.style.display = visible ? 'flex' : 'none';
        });
    });

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', (e) => {
            const id = checkbox.value;
            const nombre = checkbox.dataset.nombre;
            const precio = parseFloat(checkbox.dataset.precio);
            const stock = parseInt(checkbox.dataset.stock);

            if (checkbox.checked) {
                // Agregar producto
                productosSeleccionadosData[id] = {
                    id: id,
                    nombre: nombre,
                    precio: precio,
                    stock: stock,
                    cantidad: 1
                };
            } else {
                // Remover producto
                delete productosSeleccionadosData[id];
            }

            actualizarResumen();
        });
    });

    function cambiarCantidad(productoId, nuevaCantidad) {
        const cantidad = parseInt(nuevaCantidad);
        const stock = productosSeleccionadosData[productoId].stock;
        const input = document.getElementById(`qty-${productoId}`);
        const feedback = document.getElementById(`qty-feedback-${productoId}`);

        if (cantidad > 0 && cantidad <= stock) {
            productosSeleccionadosData[productoId].cantidad = cantidad;
            feedback.style.display = 'none';
            input.classList.remove('is-invalid');
            actualizarResumen();
        } else {
            const cantidadActual = productosSeleccionadosData[productoId].cantidad;
            input.value = cantidadActual;
            feedback.textContent = `La cantidad debe ser entre 1 y ${stock}.`;
            feedback.style.display = 'block';
            input.classList.add('is-invalid');
        }
    }

    function removerProducto(productoId) {
        document.getElementById(`prod${productoId}`).checked = false;
        delete productosSeleccionadosData[productoId];
        actualizarResumen();
    }

    function actualizarResumen() {
        const productosArray = Object.values(productosSeleccionadosData);
        
        // Actualizar JSON oculto
        productosJson.value = JSON.stringify(productosArray);

        // Actualizar lista de productos seleccionados
        productosSeleccionados.innerHTML = '';
        let total = 0;

        if (productosArray.length === 0) {
            resumenVacio.style.display = 'block';
            resumenContenido.style.display = 'none';
            productosResumen.innerHTML = '';
        } else {
            resumenVacio.style.display = 'none';
            resumenContenido.style.display = 'block';
            productosResumen.innerHTML = '';

            productosArray.forEach(producto => {
                const subtotal = producto.precio * producto.cantidad;
                total += subtotal;

                // Item seleccionado con campo de cantidad
                const item = document.createElement('div');
                item.className = 'product-item';
                item.innerHTML = `
                    <div class="product-item-name">${htmlEscape(producto.nombre)}</div>
                    <div class="product-item-quantity">
                        <label for="qty-${producto.id}" style="margin: 0; font-size: 12px;">Cantidad:</label>
                        <input 
                            type="number" 
                            id="qty-${producto.id}"
                            min="1" 
                            max="${producto.stock}"
                            value="${producto.cantidad}"
                            onchange="cambiarCantidad('${producto.id}', this.value)">
                        <small id="qty-feedback-${producto.id}" class="text-danger" style="display:none; font-size: 12px; margin-top:4px;">La cantidad debe ser entre 1 y ${producto.stock}.</small>
                    </div>
                    <button type="button" class="product-item-remove" onclick="removerProducto('${producto.id}')">✕</button>
                `;
                productosSeleccionados.appendChild(item);

                // Item en resumen
                const resumenItem = document.createElement('div');
                resumenItem.className = 'mini-product';
                resumenItem.innerHTML = `
                    <div>
                        <strong>${htmlEscape(producto.nombre)}</strong><br>
                        <small class="text-muted">Cantidad: ${producto.cantidad} | Stock disponible: ${producto.stock}</small>
                    </div>
                    <div>
                        <div class="price">S/ ${subtotal.toFixed(2)}</div>
                        <small class="text-muted">S/ ${producto.precio.toFixed(2)} c/u</small>
                    </div>
                `;
                productosResumen.appendChild(resumenItem);
            });
        }

        totalResumen.textContent = 'S/ ' + total.toFixed(2);
    }

    function htmlEscape(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function cancelarPedido() {
        window.location.href = 'index.php?page=pedidos';
    }

    // ===== VALIDACIÓN AL ENVIAR FORMULARIO =====
    const form = document.querySelector('.needs-validation');
    form.addEventListener('submit', (event) => {
        if (clienteId.value === '') {
            event.preventDefault();
            clienteSearch.classList.add('is-invalid');
            event.stopPropagation();
        }

        if (Object.keys(productosSeleccionadosData).length === 0) {
            event.preventDefault();
            productosJson.classList.add('is-invalid');
            event.stopPropagation();
        }

        form.classList.add('was-validated');
    });

    // Cerrar dropdown al hacer click afuera
    document.addEventListener('click', (e) => {
        if (e.target !== clienteSearch && e.target !== clienteDropdown) {
            clienteDropdown.classList.remove('show');
        }
    });
</script>

</body>
</html>
