<link rel="stylesheet" href="css/carrito.css">

<section class="container-fluid header-container py-5 carrito-section">
    <div class="text-center mb-5">
        <h1 class="text-uppercase fw-bold mb-4 carrito-titulo">Carrito</h1>
        <div class="d-flex justify-content-center align-items-center gap-4 carrito-progreso-texto">
            <!-- Paso 1: Activo -->
            <div class="d-flex align-items-center gap-2">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center fw-bold carrito-redonda-online">1</span>
                <span class="carrito-texto-online">Carrito</span>
            </div>
            <div class="carrito-linea"></div>

            <!-- Paso 2: Inactivo -->
            <div class="d-flex align-items-center gap-2 opacity-50">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center carrito-redonda-offline">2</span>
                <span class="carrito-texto-offline">Entrega</span>
            </div>
            <div class="carrito-linea"></div>

            <!-- Paso 3: Inactivo -->
            <div class="d-flex align-items-center gap-2 opacity-50">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center carrito-redonda-offline">3</span>
                <span class="carrito-texto-offline">Pago</span>
            </div>
            <div class="carrito-linea"></div>

            <!-- Paso 4: Inactivo -->
            <div class="d-flex align-items-center gap-2 opacity-50">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center carrito-redonda-offline">4</span>
                <span class="carrito-texto-offline">Confirmación</span>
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
    $total = $subtotal;
    $idsPersonalizables = ProductoDAO::getIdsPersonalizables();
    ?>

    <?php if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])): ?>
        <div class="row g-4">
            <!-- COLUMNA IZQUIERDA: LISTA DE PRODUCTOS -->
            <div class="col-lg-8">
                <div class="p-4 carrito-resumen-pedidos">
                    <div class="row pb-3 mb-3 text-uppercase tuCarrito-header">
                        <div class="col-5">PRODUCTO</div>
                        <div class="col-2 text-center">PRECIO UNIDAD</div>
                        <div class="col-2 text-center">CANTIDAD</div>
                        <div class="col-2 text-center">TOTAL</div>
                        <div class="col-1"></div>
                    </div>

                    <?php foreach ($_SESSION['carrito'] as $id => $item): ?>
                        <?php
                        $totalProducto = $item['precio'] * $item['cantidad'];
                        $esMenu = !empty($item['menu_id']);
                        ?>

                        <div class="row align-items-center py-3 carrito-resumen-linea">
                            <!-- Imagen y Detalle -->
                            <div class="col-5 d-flex align-items-center gap-3">
                                <img src="<?= htmlspecialchars($item['imagen']) ?>"
                                    alt="<?= htmlspecialchars($item['nombre']) ?>" class="carrito-resumen-fotos">
                                <div>
                                    <h6 class="fw-bold text-uppercase carrito-resumen-nombreH">
                                        <?= htmlspecialchars($item['nombre']) ?>
                                    </h6>
                                    <small class="d-block carrito-resumen-lista-ingredientes">
                                        <?= htmlspecialchars(!empty($item['ingredientes']) ? $item['ingredientes'] : ($item['descripcion'] ?? '')) ?>
                                    </small>
                                </div>
                            </div>

                            <!-- Precio Unitario -->
                            <div class="col-2 text-center carrito-resumen-precio">
                                <?= number_format($item['precio'], 2, ',', '.') ?> €
                            </div>

                            <!-- Selector de Cantidad (- 1 +) -->
                            <div class="col-2 d-flex justify-content-center">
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

                            <!-- Total por producto -->
                            <div class="col-2 d-flex justify-content-center carrito-resumen-total">
                                <span class="fw-bold">
                                    <?= number_format($totalProducto, 2, ',', '.') ?> €
                                </span>
                            </div>

                            <!-- Acciones: Eliminar / Editar -->
                            <div class="col-1 d-flex flex-column align-items-center justify-content-center gap-3">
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
                        </div>
                    <?php endforeach; ?>

                </div>

                <div class="mt-4 d-flex flex-wrap gap-3">
                    <a href="index.php?controller=carta&action=index" class="px-3 py-2 carrito-boton-volver-carta">
                        ← VOLVER A LA CARTA
                    </a>
                    <a href="index.php?controller=ofertas&action=index" class="px-3 py-2 carrito-boton-volver-carta">
                        VER OFERTAS Y MENÚS
                    </a>
                </div>
            </div>

            <!-- COLUMNA DERECHA: RESUMEN DEL PEDIDO -->
            <div class="col-lg-4">
                <div class="p-4 carrito-resumen-pedido-dinero">
                    <p class="text-uppercase fw-bold mb-4 carrito-resumen-dinero-titulo">RESUMEN DEL PEDIDO</p>
                    <div class="d-flex justify-content-between mb-2 opacity-75 small">
                        <span class="carrito-subtotal">Subtotal</span>
                        <span class="carrito-subtotal">
                            <?= number_format($subtotal, 2, ',', '.') ?> €
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2 carrito-subtotal">
                        <span>Descuento</span>
                        <span>-</span>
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
                        <a href="index.php?controller=carrito&action=entrega" class="carrito-boton-finalizar">
                            FINALIZAR COMPRA
                        </a>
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

</section>

<script>
    const btnSinCuenta = document.getElementById("btnFinalizarSinCuenta");
    if (btnSinCuenta) {
        btnSinCuenta.addEventListener("click", () => {
            document.getElementById("avisoCuenta").classList.remove("d-none");
        });
    }
</script>