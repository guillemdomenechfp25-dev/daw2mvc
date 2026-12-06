<link rel="stylesheet" href="css/personalizar.css">

<?php
$esModoMenu = ($menuPaso !== null && isset($_SESSION['menu_en_curso']['pasos'][$menuPaso]));
$seleccionMenuPrevia = ($esModoMenu && isset($_SESSION['menu_en_curso']['selecciones'][$menuPaso]) && (int) $_SESSION['menu_en_curso']['selecciones'][$menuPaso]['producto_id'] === (int) $producto->getId())
    ? $_SESSION['menu_en_curso']['selecciones'][$menuPaso]
    : null;

$itemEditando = (!$esModoMenu && !empty($claveEditando) && isset($_SESSION['carrito'][$claveEditando]))
    ? $_SESSION['carrito'][$claveEditando]
    : null;

$cantidadesGuardadas = $esModoMenu
    ? ($seleccionMenuPrevia['cantidades'] ?? [])
    : ($itemEditando['cantidades'] ?? []);

$cantidadProductoInicial = $itemEditando['cantidad'] ?? 1;
$imgProducto = !empty($producto->getImagen()) ? htmlspecialchars($producto->getImagen()) : 'img/home/banner.jpeg';
$precioBase = (float) $producto->getPrecio();
$categoriaId = (int) $producto->getCategoriaId();
?>

<section class="personalizar-page">
    <div class="container py-3 py-md-4">

        <!-- Enlace volver arriba a la izquierda -->
        <div class="mb-3">
            <?php if ($esModoMenu): ?>
                <a href="index.php?controller=ofertas&action=configurar&paso=<?= (int) $menuPaso ?>" class="btn-volver">
                    &larr; VOLVER AL MENÚ
                </a>
            <?php else: ?>
                <a href="index.php?controller=carta&action=index" class="btn-volver">
                    &larr; VOLVER A LA CARTA
                </a>
            <?php endif; ?>
        </div>

        <form action="index.php?controller=carrito&action=guardarPersonalizacion" method="POST" id="form-personalizar">
            <input type="hidden" name="producto_id" value="<?= $producto->getId() ?>">
            <input type="hidden" name="clave_editando" value="<?= htmlspecialchars($claveEditando ?? '') ?>">
            <?php if ($esModoMenu): ?>
                <input type="hidden" name="menu_paso" value="<?= (int) $menuPaso ?>">
            <?php endif; ?>

            <!-- g-3 en móvil para que no haya huecos enormes; g-lg-5 en ordenador -->
            <div class="row g-3 g-lg-5 align-items-start">

                <!-- COLUMNA IZQUIERDA: IMAGEN + INGREDIENTES -->
                <div class="col-12 col-lg-6">
                    <!-- Foto del producto -->
                    <div class="producto-imagen-box mb-3 mb-lg-4">
                        <img src="<?= $imgProducto ?>" alt="<?= htmlspecialchars($producto->getNombre()) ?>"
                            class="img-fluid">
                    </div>

                    <!-- Cabecera móvil: en pantallas pequeñas (d-lg-none) muestra el nombre y precio justo debajo de la foto -->
                    <div class="producto-cabecera d-lg-none mb-4">
                        <h1 class="producto-titulo"><?= htmlspecialchars($producto->getNombre()) ?></h1>
                        <div class="producto-precio-cabecera">
                            <?php if ($esModoMenu): ?>
                                Incluido en menú <span class="small text-white-50">(solo se suman extras)</span>
                            <?php else: ?>
                                <?= number_format($precioBase, 2, ',', '.') ?> €
                            <?php endif; ?>
                        </div>
                        <p class="producto-descripcion mb-0"><?= htmlspecialchars($producto->getDescripcion()) ?></p>
                    </div>

                    <!-- 1. HAMBURGUESAS: INGREDIENTES INCLUIDOS -->
                    <?php if ($categoriaId === 1 && !empty($ingredientesBase)): ?>
                        <div class="bloque-ingredientes mb-3 mb-lg-4" data-modo="burger">
                            <h3 class="titulo-seccion-ing">INGREDIENTES INCLUIDOS</h3>
                            <!-- grid-ingredientes pone 2 columnas en ordenador y 1 columna ancha en móvil (430px) -->
                            <div class="grid-ingredientes">
                                <?php foreach ($ingredientesBase as $ing): ?>
                                    <?php
                                    $ingId = (int) $ing['id'];
                                    $cantBase = (int) $ing['cantidad'];
                                    $obligatorio = (int) $ing['obligatorio'] === 1;

                                    if ($ingId >= 1 && $ingId <= 8) {
                                        $minPermitido = $cantBase;
                                        $maxPermitido = $cantBase;
                                    } elseif ($obligatorio) {
                                        $minPermitido = $cantBase;
                                        $maxPermitido = max($cantBase, 4);
                                    } else {
                                        $minPermitido = 0;
                                        $maxPermitido = max($cantBase, 4);
                                    }

                                    $esFijo = ($minPermitido === $maxPermitido);
                                    if ($esFijo) {
                                        continue;
                                    }

                                    $valorActual = isset($cantidadesGuardadas[$ingId]) ? (int) $cantidadesGuardadas[$ingId] : $cantBase;
                                    ?>
                                    <div class="ing-pill ingrediente-item" data-id="<?= $ingId ?>"
                                        data-nombre="<?= htmlspecialchars($ing['nombre']) ?>" data-base="<?= $cantBase ?>"
                                        data-precio="<?= (float) $ing['precio_extra'] ?>" data-min="<?= $minPermitido ?>"
                                        data-max="<?= $maxPermitido ?>">

                                        <div class="ing-info">
                                            <span class="ing-nombre"><?= htmlspecialchars($ing['nombre']) ?></span>
                                            <span class="ing-subtexto">
                                                <?= $minPermitido > 0 ? 'Mín. ' . $minPermitido : 'Opcional' ?> · Extra
                                                +<?= number_format($ing['precio_extra'], 2, ',', '.') ?> €
                                            </span>
                                        </div>

                                        <div class="ing-controles">
                                            <button type="button" class="btn-qty btn-ing-menos">-</button>
                                            <input type="number" name="cantidades[<?= $ingId ?>]" value="<?= $valorActual ?>"
                                                min="<?= $minPermitido ?>" max="<?= $maxPermitido ?>" readonly
                                                class="input-qty input-cantidad-ing">
                                            <button type="button" class="btn-qty btn-ing-mas">+</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 2. COMPLEMENTOS: INGREDIENTES ASOCIADOS O SALSAS (1ª GRATIS, RESTO EXTRA) -->
                    <?php
                    $opcionesComplemento = !empty($ingredientesBase)
                        ? array_map(fn($i) => (object) $i, $ingredientesBase)
                        : ($salsas ?? []);
                    ?>
                    <?php if ($categoriaId === 2 && !empty($opcionesComplemento)): ?>
                        <div class="bloque-ingredientes mb-3 mb-lg-4" data-modo="complemento">
                            <h3 class="titulo-seccion-ing">ELIGE TUS SALSAS / EXTRAS (1ª GRATIS)</h3>
                            <div class="grid-ingredientes">
                                <?php foreach ($opcionesComplemento as $salsa): ?>
                                    <?php
                                    $salsaId = (int) $salsa->id;
                                    $valorActual = isset($cantidadesGuardadas[$salsaId]) ? (int) $cantidadesGuardadas[$salsaId] : 0;
                                    ?>
                                    <div class="ing-pill ingrediente-item" data-id="<?= $salsaId ?>"
                                        data-nombre="<?= htmlspecialchars($salsa->nombre) ?>" data-base="0"
                                        data-precio="<?= (float) $salsa->precio_extra ?>" data-min="0" data-max="4">

                                        <div class="ing-info">
                                            <span class="ing-nombre"><?= htmlspecialchars($salsa->nombre) ?></span>
                                            <span class="ing-subtexto">+<?= number_format($salsa->precio_extra, 2, ',', '.') ?>
                                                € (1ª gratis)</span>
                                        </div>

                                        <div class="ing-controles">
                                            <button type="button" class="btn-qty btn-ing-menos">-</button>
                                            <input type="number" name="cantidades[<?= $salsaId ?>]" value="<?= $valorActual ?>"
                                                min="0" max="4" readonly class="input-qty input-cantidad-ing">
                                            <button type="button" class="btn-qty btn-ing-mas">+</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 3. POSTRES (HELADO BORN): HASTA 2 BOLAS INCLUIDAS -->
                    <?php if ($categoriaId === 3 && !empty($ingredientesBase)): ?>
                        <div class="bloque-ingredientes mb-3 mb-lg-4" data-modo="postre" data-max-total="2">
                            <h3 class="titulo-seccion-ing">ELIGE TUS SABORES (MÁX. 2 BOLAS)</h3>
                            <div class="grid-ingredientes">
                                <?php foreach ($ingredientesBase as $sabor): ?>
                                    <?php
                                    $saborId = (int) $sabor['id'];
                                    $valorActual = isset($cantidadesGuardadas[$saborId]) ? (int) $cantidadesGuardadas[$saborId] : 0;
                                    ?>
                                    <div class="ing-pill ingrediente-item" data-id="<?= $saborId ?>"
                                        data-nombre="<?= htmlspecialchars($sabor['nombre']) ?>" data-base="0" data-precio="0"
                                        data-min="0" data-max="2">

                                        <div class="ing-info">
                                            <span class="ing-nombre"><?= htmlspecialchars($sabor['nombre']) ?></span>
                                            <span class="ing-subtexto">Incluido (máx. 2 bolas)</span>
                                        </div>

                                        <div class="ing-controles">
                                            <button type="button" class="btn-qty btn-ing-menos">-</button>
                                            <input type="number" name="cantidades[<?= $saborId ?>]" value="<?= $valorActual ?>"
                                                min="0" max="2" readonly class="input-qty input-cantidad-ing">
                                            <button type="button" class="btn-qty btn-ing-mas">+</button>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- COLUMNA DERECHA: INFO PRODUCTO (en ordenador) + RESUMEN -->
                <div class="col-12 col-lg-6">
                    <!-- Cabecera en ordenador (d-none d-lg-block la oculta en móvil porque ya salió arriba) -->
                    <div class="producto-cabecera d-none d-lg-block mb-4">
                        <h1 class="producto-titulo"><?= htmlspecialchars($producto->getNombre()) ?></h1>
                        <div class="producto-precio-cabecera">
                            <?php if ($esModoMenu): ?>
                                Incluido en menú <span class="small text-white-50">(solo se suman extras)</span>
                            <?php else: ?>
                                <?= number_format($precioBase, 2, ',', '.') ?> €
                            <?php endif; ?>
                        </div>
                        <p class="producto-descripcion"><?= htmlspecialchars($producto->getDescripcion()) ?></p>
                    </div>

                    <!-- CAJA OSCURA: RESUMEN DEL PRODUCTO Y BOTÓN AÑADIR -->
                    <div class="resumen-card" id="resumen-producto" data-precio-base="<?= $precioBase ?>">
                        <h2 class="resumen-titulo">RESUMEN DEL PRODUCTO</h2>

                        <div class="resumen-linea">
                            <span>Precio Base</span>
                            <span><?= number_format($precioBase, 2, ',', '.') ?> €</span>
                        </div>

                        <div class="resumen-extras-bloque">
                            <span class="resumen-subtitulo">Personalización</span>
                            <div id="lista-extras-resumen" class="lista-extras-resumen">
                                <div class="resumen-linea text-muted-custom">
                                    <span>Sin modificaciones</span>
                                    <span>0,00 €</span>
                                </div>
                            </div>
                        </div>

                        <hr class="resumen-separador">

                        <div class="resumen-linea">
                            <span>Subtotal (sin IVA)</span>
                            <span id="resumen-sin-iva">0,00 €</span>
                        </div>

                        <div class="resumen-linea">
                            <span>IVA (10%)</span>
                            <span id="resumen-iva">0,00 €</span>
                        </div>

                        <hr class="resumen-separador">

                        <div class="resumen-linea resumen-total-linea">
                            <span>Total producto</span>
                            <span id="precio-total"><?= number_format($precioBase, 2, ',', '.') ?> €</span>
                        </div>

                        <?php if ($esModoMenu): ?>
                            <input type="hidden" name="cantidad_producto" value="1">
                            <button type="submit" class="btn-anadir-carrito mt-4">
                                GUARDAR Y CONTINUAR MENÚ
                            </button>
                        <?php else: ?>
                            <!-- SELECTOR UNIDADES DEL PRODUCTO -->
                            <div class="producto-cantidad-bar mt-4 mb-3">
                                <button type="button" class="btn-prod-qty" id="btn-prod-menos">-</button>
                                <input type="number" name="cantidad_producto" id="cantidad-producto"
                                    value="<?= (int) $cantidadProductoInicial ?>" min="1" max="20" readonly
                                    class="input-prod-qty">
                                <button type="button" class="btn-prod-qty" id="btn-prod-mas">+</button>
                            </div>

                            <button type="submit" class="btn-anadir-carrito">
                                AÑADIR AL CARRITO
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </form>

    </div>
</section>

<script src="js/personalizar.js"></script>