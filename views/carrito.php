<link rel="stylesheet" href="css/carrito.css">

<section class="container-fluid header-container py-5 carrito-section">
    <div class="text-center mb-4 mb-md-5">
        <h1 class="text-uppercase fw-bold mb-3 mb-md-4 carrito-titulo">Carrito</h1>

        <!-- Barra de progreso de los 4 pasos: gap-2 en móvil para que quepa en 430px, gap-4 en ordenador -->
        <div class="d-flex justify-content-center align-items-center gap-2 gap-md-4 carrito-progreso-texto">
            <!-- Paso 1: Activo -->
            <div class="d-flex align-items-center gap-2">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center fw-bold carrito-redonda-online">1</span>
                <span class="carrito-texto-online">Carrito</span>
            </div>
            <div class="carrito-linea"></div>

            <!-- Paso 2: Inactivo (d-none d-sm-inline oculta la palabra en móvil y deja solo la bolita con el 2) -->
            <div class="d-flex align-items-center gap-2 opacity-50">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center carrito-redonda-offline">2</span>
                <span class="carrito-texto-offline d-none d-sm-inline">Entrega</span>
            </div>
            <div class="carrito-linea"></div>

            <!-- Paso 3: Inactivo -->
            <div class="d-flex align-items-center gap-2 opacity-50">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center carrito-redonda-offline">3</span>
                <span class="carrito-texto-offline d-none d-sm-inline">Pago</span>
            </div>
            <div class="carrito-linea"></div>

            <!-- Paso 4: Inactivo -->
            <div class="d-flex align-items-center gap-2 opacity-50">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center carrito-redonda-offline">4</span>
                <span class="carrito-texto-offline d-none d-sm-inline">Confirmación</span>
            </div>
        </div>
    </div>

    <?php
    $subtotal = 0;
    if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
        foreach ($_SESSION['carrito'] as $prod) {
            $subtotal += $prod['precio'] * $prod['cantidad'];
        }
    }
    $iva = $subtotal * 0.10;

    $descuentoPct = (float) ($_SESSION['descuento'] ?? 0);
    $descuentoImporte = round($subtotal * $descuentoPct, 2);
    if ($descuentoImporte > $subtotal) {
        $descuentoImporte = $subtotal;
    }
    $codigoDescuento = $_SESSION['codigo_descuento'] ?? '';
    $total = max(0, $subtotal - $descuentoImporte);

    $errorDescuento = $_SESSION['error_descuento'] ?? '';
    unset($_SESSION['error_descuento']);

    $idsPersonalizables = ProductoDAO::getIdsPersonalizables();
    ?>

    <?php if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])): ?>
        <div class="row g-4">
            <!-- COLUMNA IZQUIERDA: LISTA DE PRODUCTOS -->
            <div class="col-12 col-lg-8">
                <!-- p-3 en móvil para ganar espacio interior; p-md-4 en ordenador -->
                <div class="p-3 p-md-4 carrito-resumen-pedidos">

                    <!-- Cabecera de columnas: d-none d-md-flex la oculta en móvil porque en móvil va en tarjeta -->
                    <div class="row pb-3 mb-3 text-uppercase tuCarrito-header d-none d-md-flex">
                        <div class="col-md-5">PRODUCTO</div>
                        <div class="col-md-2 text-center">PRECIO UNIDAD</div>
                        <div class="col-md-2 text-center">CANTIDAD</div>
                        <div class="col-md-2 text-center">TOTAL</div>
                        <div class="col-md-1"></div>
                    </div>

                    <?php foreach ($_SESSION['carrito'] as $id => $item): ?>
                        <?php
                        $totalProducto = $item['precio'] * $item['cantidad'];
                        $esMenu = !empty($item['menu_id']);
                        ?>

                        <!-- Cada producto: en móvil se apila en 2 filas limpias; en ordenador (md) va en 1 fila de 5 columnas -->
                        <div class="row align-items-center py-3 g-2 g-md-0 carrito-resumen-linea">

                            <!-- 1. Imagen y Detalle (en móvil ocupa 10 de 12 columnas para dejar 2 a los iconos de editar/borrar) -->
                            <div class="col-10 col-md-5 d-flex align-items-center gap-3">
                                <img src="<?= htmlspecialchars($item['imagen']) ?>"
                                    alt="<?= htmlspecialchars($item['nombre']) ?>" class="carrito-resumen-fotos">
                                <div class="min-w-0">
                                    <h6 class="fw-bold text-uppercase mb-1 carrito-resumen-nombreH">
                                        <?= htmlspecialchars($item['nombre']) ?>
                                    </h6>
                                    <small class="d-block carrito-resumen-lista-ingredientes">
                                        <?= htmlspecialchars(!empty($item['ingredientes']) ? $item['ingredientes'] : ($item['descripcion'] ?? '')) ?>
                                    </small>
                                </div>
                            </div>

                            <!-- 2. Acciones (Eliminar / Editar): order-md-5 la manda al final en ordenador, pero arriba-derecha en móvil -->
                            <div
                                class="col-2 col-md-1 order-md-5 d-flex flex-column align-items-end align-items-md-center justify-content-center gap-2 gap-md-3 carrito-acciones">
                                <a href="index.php?controller=carrito&action=eliminar&id=<?= urlencode($id) ?>"
                                    title="Eliminar producto">
                                    <img src="img/carrito/icono basura.svg" alt="Eliminar producto"
                                        class="carrito-icono-basura">
                                </a>
                                <?php if ($esMenu): ?>
                                    <a href="index.php?controller=ofertas&action=iniciar&clave=<?= urlencode($id) ?>"
                                        class="btn-edit" title="Modificar menú">&#9881;</a>
                                <?php elseif (in_array((int) $item['producto_id'], $idsPersonalizables)): ?>
                                    <a href="index.php?controller=carrito&action=personalizar&id=<?= (int) $item['producto_id'] ?>&clave=<?= urlencode($id) ?>"
                                        class="btn-edit" title="Personalizar / Editar">&#9881;</a>
                                <?php endif; ?>
                            </div>

                            <!-- 3. Precio Unitario: en móvil muestra "Unidad:" delante; en ordenador queda centrado solo el precio -->
                            <div
                                class="col-4 col-md-2 order-md-2 text-start text-md-center carrito-resumen-precio mt-2 mt-md-0">
                                <span class="d-md-none small text-white-50 d-block">Unidad</span>
                                <?= number_format($item['precio'], 2, ',', '.') ?> €
                            </div>

                            <!-- 4. Selector de Cantidad (- 1 +) -->
                            <div class="col-4 col-md-2 order-md-3 d-flex justify-content-center mt-2 mt-md-0">
                                <div class="d-flex align-items-center border rounded px-2 py-1 gap-2 carrito-resumen-cantidad">
                                    <a href="index.php?controller=carrito&action=cantidad&id=<?= urlencode($id) ?>&op=restar"
                                        class="text-decoration-none carrito-simbolo-menos">-</a>
                                    <span>
                                        <?= $item['cantidad'] ?>
                                    </span>
                                    <a href="index.php?controller=carrito&action=cantidad&id=<?= urlencode($id) ?>&op=sumar"
                                        class="text-decoration-none carrito-simbolo-mas">+</a>
                                </div>
                            </div>

                            <!-- 5. Total por producto -->
                            <div
                                class="col-4 col-md-2 order-md-4 d-flex flex-column align-items-end align-items-md-center carrito-resumen-total mt-2 mt-md-0">
                                <span class="d-md-none small text-white-50">Total</span>
                                <span class="fw-bold">
                                    <?= number_format($totalProducto, 2, ',', '.') ?> €
                                </span>
                            </div>

                        </div>
                    <?php endforeach; ?>

                </div>

                <!-- Botones inferiores: en móvil ocupan todo el ancho (w-100 w-sm-auto) para pulsar fácil con el pulgar -->
                <div class="mt-3 mt-md-4 d-flex flex-column flex-sm-row gap-2 gap-sm-3">
                    <a href="index.php?controller=carta&action=index" class="px-3 py-2 carrito-boton-volver-carta">
                        ← VOLVER A LA CARTA
                    </a>
                    <a href="index.php?controller=ofertas&action=index" class="px-3 py-2 carrito-boton-volver-carta">
                        VER OFERTAS Y MENÚS
                    </a>
                </div>
            </div>

            <!-- COLUMNA DERECHA: RESUMEN DEL PEDIDO -->
            <div class="col-12 col-lg-4">
                <div class="p-3 p-md-4 carrito-resumen-pedido-dinero">
                    <p class="text-uppercase fw-bold mb-4 carrito-resumen-dinero-titulo">RESUMEN DEL PEDIDO</p>
                    <div class="d-flex justify-content-between mb-2 opacity-75 small">
                        <span class="carrito-subtotal">Subtotal</span>
                        <span class="carrito-subtotal">
                            <?= number_format($subtotal, 2, ',', '.') ?> €
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 carrito-subtotal">
                        <span>
                            Descuento
                            <?php if ($descuentoImporte > 0): ?>
                                <small class="text-success">(<?= htmlspecialchars($codigoDescuento) ?> 10%)</small>
                            <?php endif; ?>
                        </span>
                        <span class="<?= $descuentoImporte > 0 ? 'text-success' : '' ?>">
                            <?= $descuentoImporte > 0 ? '-' . number_format($descuentoImporte, 2, ',', '.') . ' €' : '-' ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 carrito-subtotal">
                        <span>IVA (10%)</span>
                        <span>
                            <?= number_format($iva, 2, ',', '.') ?> €
                        </span>
                    </div>
                    <hr class="my-3 carrito-total-linea">
                    <div class="d-flex justify-content-between fw-bold mb-4">
                        <span class="carrito-total">TOTAL</span>
                        <span class="carrito-total">
                            <?= number_format($total, 2, ',', '.') ?> €
                        </span>
                    </div>
                    <?php if (isset($_SESSION['usuario'])): ?>
                        <button type="button" class="carrito-boton-finalizar border-0 w-100" data-bs-toggle="modal"
                            data-bs-target="#modalDescuento">
                            FINALIZAR COMPRA
                        </button>
                    <?php else: ?>
                        <button type="button" id="btnFinalizarSinCuenta" class="carrito-boton-finalizar border-0 w-100">
                            FINALIZAR COMPRA
                        </button>

                        <?php $hayError = !empty($_SESSION['error_login_carrito']);
                        unset($_SESSION['error_login_carrito']); ?>
                        <p id="avisoCuenta" class="text-danger text-center small mt-3 mb-0 <?= $hayError ? '' : 'd-none' ?>">
                            Tienes que tener una cuenta iniciada para continuar.
                            <a href="index.php?controller=usuario&action=login&redirect=entrega"
                                class="text-danger fw-bold text-decoration-underline">
                                Iniciar sesión
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <p class="carrito-vacio-texto">El carrito está vacío.</p>
            <a href="index.php?controller=carta&action=index" class="btn btn-volver-carta">Volver a la
                carta</a>
        </div>
    <?php endif; ?>

    <!-- MODAL CÓDIGO DE DESCUENTO -->
    <div class="modal fade" id="modalDescuento" tabindex="-1" aria-labelledby="modalDescuentoTitulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-cuenta-caja">
                <form action="index.php?controller=carrito&action=aplicarDescuento" method="POST">
                    <div class="modal-header border-0">
                        <h5 class="modal-title text-uppercase fw-bold" id="modalDescuentoTitulo">Código de descuento
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body pt-0">
                        <p class="modal-cuenta-nota mb-3">
                            ¿Tienes un código promocional? Introdúcelo para aplicarlo a tu pedido.
                        </p>

                        <?php if ($errorDescuento !== ''): ?>
                            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                                <?= htmlspecialchars($errorDescuento) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($descuentoImporte > 0): ?>
                            <div class="alert alert-success py-2 px-3 small mb-3" role="alert">
                                Código <strong><?= htmlspecialchars($codigoDescuento) ?></strong> aplicado:
                                10% de descuento (<?= number_format($descuentoImporte, 2, ',', '.') ?> €).
                            </div>
                        <?php endif; ?>

                        <label for="codigo-descuento" class="form-label small text-uppercase modal-cuenta-nota mb-1">
                            Código
                        </label>
                        <input type="text" id="codigo-descuento" name="codigo"
                            class="form-control modal-descuento-input" value="<?= htmlspecialchars($codigoDescuento) ?>"
                            placeholder="Ej. CUPRAEATS" autocomplete="off">
                        <?php if ($descuentoImporte > 0): ?>
                            <a href="index.php?controller=carrito&action=quitarDescuento"
                                class="d-inline-block small text-danger text-decoration-none mt-2">
                                Quitar descuento
                            </a>
                        <?php endif; ?>
                    </div>
                    <div class="modal-footer border-0 d-flex flex-column gap-2">
                        <button type="submit" class="btn modal-btn-entrar w-100">Aplicar y continuar</button>
                        <a href="index.php?controller=carrito&action=entrega" class="btn modal-btn-crear w-100">
                            <?= $descuentoImporte > 0 ? 'Continuar con el descuento' : 'Continuar sin descuento' ?>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

</section>

<script>
    const btnSinCuenta = document.getElementById("btnFinalizarSinCuenta");
    if (btnSinCuenta) {
        btnSinCuenta.addEventListener("click", () => {
            document.getElementById("avisoCuenta").classList.remove("d-none");
        });
    }

    const hayErrorDescuento = <?= $errorDescuento !== '' ? 'true' : 'false' ?>;
    if (hayErrorDescuento) {
        const modalDescuento = new bootstrap.Modal(document.getElementById("modalDescuento"));
        modalDescuento.show();
    }
</script>