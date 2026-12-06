<link rel="stylesheet" href="css/carrito.css">
<link rel="stylesheet" href="css/carta.css">
<link rel="stylesheet" href="css/ofertas.css">

<?php
$pasos = $menuCurso['pasos'];
$totalPasos = count($pasos);
$selecciones = $menuCurso['selecciones'] ?? [];
$seleccionActual = $selecciones[$pasoActual] ?? null;

$extrasAcumulados = 0;
foreach ($selecciones as $sel) {
    $extrasAcumulados += (float) ($sel['precio_extra'] ?? 0);
}
$precioTotalActual = (float) $menuCurso['precio_base'] + $extrasAcumulados;
?>

<section class="ofertas-section">
    <div class="container-fluid header-container">

        <!-- Cabecera + Barra de pasos idéntica a carrito.php / entrega.php -->
        <div class="text-center mb-5">
            <div class="mb-2">
                <a href="index.php?controller=ofertas&action=index"
                    class="text-white-50 text-decoration-none small text-uppercase">
                    &larr; Cambiar de menú
                </a>
            </div>
            <h1 class="h2 fw-bold text-uppercase mb-4">
                <?= htmlspecialchars($menuCurso['nombre']) ?> ·
                <span class="ofertas-accent">Elige tu <?= htmlspecialchars($pasoInfo['etiqueta']) ?></span>
            </h1>

            <!-- BARRA DE PROGRESO DINÁMICA (mismas clases que carrito.php / entrega.php) -->
            <div class="d-flex flex-wrap justify-content-center align-items-center gap-4 carrito-progreso-texto">
                <?php foreach ($pasos as $idx => $p): ?>
                    <?php
                    $completado = isset($selecciones[$idx]);
                    $activo = ($idx === $pasoActual);
                    ?>

                    <?php if ($activo): ?>
                        <div class="d-flex align-items-center gap-2">
                            <span
                                class="rounded-circle d-inline-flex justify-content-center align-items-center fw-bold carrito-redonda-online">
                                <?= $idx + 1 ?>
                            </span>
                            <span class="carrito-texto-online">
                                <?= htmlspecialchars($p['etiqueta']) ?>
                            </span>
                        </div>
                    <?php elseif ($completado): ?>
                        <a href="index.php?controller=ofertas&action=configurar&paso=<?= $idx ?>"
                            class="d-flex align-items-center gap-2 text-decoration-none opacity-75">
                            <span
                                class="rounded-circle d-inline-flex justify-content-center align-items-center carrito-redonda-offline">
                                <?= $idx + 1 ?>
                            </span>
                            <span class="carrito-texto-offline">
                                <?= htmlspecialchars($p['etiqueta']) ?>
                            </span>
                        </a>
                    <?php else: ?>
                        <a href="index.php?controller=ofertas&action=configurar&paso=<?= $idx ?>"
                            class="d-flex align-items-center gap-2 text-decoration-none opacity-50">
                            <span
                                class="rounded-circle d-inline-flex justify-content-center align-items-center carrito-redonda-offline">
                                <?= $idx + 1 ?>
                            </span>
                            <span class="carrito-texto-offline">
                                <?= htmlspecialchars($p['etiqueta']) ?>
                            </span>
                        </a>
                    <?php endif; ?>

                    <?php if ($idx < $totalPasos - 1): ?>
                        <div class="carrito-linea"></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <!-- COLUMNA IZQUIERDA: TARJETAS ESTILO CARTA (MÁS COMPACTAS) -->
            <div class="col-lg-8">
                <div class="destacados-grid menu-carta-grid">
                    <?php foreach ($productos as $prod): ?>
                        <?php
                        $prodId = (int) $prod->getId();
                        $esSeleccionado = $seleccionActual && (int) $seleccionActual['producto_id'] === $prodId;
                        $esPersonalizable = in_array($prodId, $personalizables);
                        $img = !empty($prod->getImagen()) ? htmlspecialchars($prod->getImagen()) : 'img/home/banner.jpeg';
                        ?>
                        <article class="product-card <?= $esSeleccionado ? 'menu-card-selected' : '' ?>">
                            <div class="card-img-wrapper">
                                <img src="<?= $img ?>" alt="<?= htmlspecialchars($prod->getNombre()) ?>"
                                    class="product-img">
                            </div>
                            <div class="card-glass-content">
                                <div class="product-info">
                                    <h3 class="product-name">
                                        <?= strtoupper(htmlspecialchars($prod->getNombre())) ?>
                                    </h3>
                                    <span class="product-price">
                                        <?php if ($esSeleccionado && (float) $seleccionActual['precio_extra'] > 0): ?>
                                            <span class="ofertas-accent">
                                                +<?= number_format((float) $seleccionActual['precio_extra'], 2, ',', '.') ?> €
                                                extras
                                            </span>
                                        <?php else: ?>
                                            Incluido en el menú
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="card-actions">
                                    <a href="index.php?controller=ofertas&action=seleccionar&paso=<?= $pasoActual ?>&producto_id=<?= $prodId ?>"
                                        class="btn-add text-decoration-none">
                                        <?= $esSeleccionado ? 'SELECCIONADO' : 'ELEGIR' ?>
                                    </a>

                                    <?php if ($esPersonalizable): ?>
                                        <a href="index.php?controller=carrito&action=personalizar&id=<?= $prodId ?>&menu_paso=<?= $pasoActual ?>"
                                            class="btn-edit text-decoration-none" title="Personalizar / Editar">&#9881;</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- COLUMNA DERECHA: RESUMEN DEL MENÚ EN CURSO -->
            <div class="col-lg-4">
                <div class="menu-resumen-box">
                    <h4 class="h5 fw-bold text-uppercase mb-3">Tu menú</h4>

                    <?php foreach ($pasos as $idx => $p): ?>
                        <?php $sel = $selecciones[$idx] ?? null; ?>
                        <div class="menu-resumen-step">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-uppercase text-white-50">
                                    <?= ($idx + 1) . '. ' . htmlspecialchars($p['etiqueta']) ?>
                                </span>
                                <a href="index.php?controller=ofertas&action=configurar&paso=<?= $idx ?>"
                                    class="small ofertas-accent text-decoration-none">
                                    <?= $sel ? 'Cambiar' : 'Elegir' ?>
                                </a>
                            </div>

                            <?php if ($sel): ?>
                                <div class="fw-semibold mt-1">
                                    <?= htmlspecialchars($sel['nombre']) ?>
                                    <?php if ((float) $sel['precio_extra'] > 0): ?>
                                        <span class="ofertas-accent small">
                                            (+<?= number_format((float) $sel['precio_extra'], 2, ',', '.') ?> €)
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($sel['ingredientes'])): ?>
                                    <div class="small text-white-50">
                                        <?= htmlspecialchars($sel['ingredientes']) ?>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="small text-white-50 fst-italic mt-1">Pendiente de elegir</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <div class="d-flex justify-content-between align-items-center mt-4 pt-2">
                        <span class="text-uppercase fw-bold">Total menú</span>
                        <span class="h4 fw-bold ofertas-accent m-0">
                            <?= number_format($precioTotalActual, 2, ',', '.') ?> €
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>