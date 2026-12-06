<link rel="stylesheet" href="css/ofertas.css">

<section class="ofertas-section">
    <div class="container-fluid header-container">
        <div class="text-center mb-5">
            <h1 class="display-5 fw-bold text-uppercase titulo">
                Menús y Ofertas</span>
            </h1>
            <p class="mx-auto subtitulo">
                Elige tu menú CUPRAEATS a precio cerrado, selecciona cada producto paso a paso y personalízalo a tu
                gusto.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($menus as $menu): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="menu-offer-card">
                        <div class="menu-offer-img-box">
                            <img src="<?= htmlspecialchars($menu['imagen'] ?: 'img/carta/formentor-vz.webp') ?>"
                                alt="<?= htmlspecialchars($menu['nombre']) ?>">
                        </div>

                        <div class="menu-offer-body">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <h3 class="fw-bold text-uppercase m-0 titulo-oferta">
                                    <?= htmlspecialchars($menu['nombre']) ?>
                                </h3>
                                <span class="menu-offer-price-badge">
                                    <?= number_format((float) $menu['precio'], 2, ',', '.') ?> €
                                </span>
                            </div>
                            <p class="mb-3 oferta-descripcion">
                                <?= htmlspecialchars($menu['descripcion']) ?>
                            </p>

                            <ul class="menu-offer-includes mt-auto">
                                <?php foreach ($menu['pasos'] as $paso): ?>
                                    <li>1x <?= htmlspecialchars($paso['etiqueta']) ?> a elegir</li>
                                <?php endforeach; ?>
                            </ul>

                            <a href="index.php?controller=ofertas&action=iniciar&id=<?= (int) $menu['id'] ?>"
                                class="btn-cupra-menu">
                                Elegir menú
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>