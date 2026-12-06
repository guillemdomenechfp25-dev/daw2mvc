<link rel="stylesheet" href="css/home.css">

<!-- 1. BANNER PRINCIPAL -->
<section class="banner-container">
    <a href="index.php?controller=carta&action=index" class="banner-link">
        <img src="img/home/banner.jpeg" alt="Foto Banner" class="banner-img">
    </a>

    <!-- Texto y botón superpuestos encima de la foto del banner -->
    <div class="banner-content">
        <h1>SABORES QUE TE LLEVAN MÁS LEJOS</h1>
        <p>Una experiencia gastronómica donde el alto rendimiento y el diseño de vanguardia se fusionan en cada
            plato.</p>
        <a href="index.php?controller=carta&action=index" class="boton-s1">
            VER CARTA
        </a>
    </div>
</section>

<!-- 2. CARRUSEL DE 3 PASOS ("EL CAMINO HACIA TU PEDIDO") -->
<!-- px-3 px-md-0 añade un poco de margen a los lados en móvil para que el texto no toque el borde de la pantalla -->
<section class="slider-seccion py-4 py-md-5 mt-3 mt-md-5">
    <div class="text-center mb-4 px-3">
        <h2>EL CAMINO HACIA TU PEDIDO</h2>
        <p class="mb-4 mb-md-5">De nuestra cocina a tu mesa en 3 sencillos pasos. Elige, personaliza y disfruta del
            auténtico sabor CUPRAEATS.</p>
    </div>

    <div class="slider-wrapper">
        <div class="slider-track" id="sliderTrack">

            <!-- Tarjeta 1 -->
            <div class="slider-card">
                <img src="img/home/slider-elige-tu-menu.jpeg" alt="Paso 1" class="card-bg">
                <div class="card-overlay">
                    <h3>01. ELIGE TU MENÚ</h3>
                    <p class="mb-3 mb-md-4">Hamburguesas de autor, sides y postres diseñados con
                        identidad CUPRA.</p>
                    <a href="index.php?controller=carta&action=index" class="boton-s1">Ver Carta</a>
                </div>
            </div>

            <!-- Tarjeta 2 -->
            <div class="slider-card">
                <img src="img/home/slider-personaliza.jpeg" alt="Paso 2" class="card-bg">
                <div class="card-overlay">
                    <h3>02. PERSONALIZA</h3>
                    <p class="mb-3 mb-md-4">Añade o quita ingredientes en tiempo real antes de enviar
                        tu pedido.</p>
                    <a href="index.php?controller=carta&action=index" class="boton-s1">Personalizar</a>
                </div>
            </div>

            <!-- Tarjeta 3 -->
            <div class="slider-card">
                <img src="img/home/slider-recibe-o-recoge.jpeg" alt="Paso 3" class="card-bg">
                <div class="card-overlay">
                    <h3>03. RECIBE O RECOGE</h3>
                    <p class="mb-3 mb-md-4">En la puerta de tu casa en tiempo récord o listo para
                        recoger sin colas.</p>
                    <a href="index.php?controller=ofertas&action=index" class="boton-s1">Pedir Ahora</a>
                </div>
            </div>

        </div>

        <!-- Botones flecha izquierda y derecha del carrusel -->
        <button class="slider-btn prev-btn" id="prevBtn" aria-label="Anterior">
            <span class="btn-arrow">&larr;</span>
        </button>

        <button class="slider-btn next-btn" id="nextBtn" aria-label="Siguiente">
            <span class="btn-arrow">&rarr;</span>
        </button>
    </div>
</section>

<!-- Script que mueve el carrusel infinito y calcula el ancho exacto tanto en móvil (430px) como en ordenador -->
<script>
    const track = document.getElementById('sliderTrack');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    const cards = Array.from(track.querySelectorAll('.slider-card'));

    let currentIndex = 0;
    let animating = false;

    function getPosition() {
        const cardWidth = cards[0].getBoundingClientRect().width;
        const gap = parseFloat(getComputedStyle(track).gap) || 0;
        const wrapperWidth = track.parentElement.getBoundingClientRect().width;

        const stride = cardWidth + gap;
        const centerOffset = (wrapperWidth - cardWidth) / 2;

        return {
            stride,
            position: centerOffset - stride
        };
    }

    function renderSlider() {
        const previousIndex = (currentIndex - 1 + cards.length) % cards.length;
        const nextIndex = (currentIndex + 1) % cards.length;

        const orderedCards = [
            cards[previousIndex],
            cards[currentIndex],
            cards[nextIndex]
        ];

        orderedCards.forEach(card => track.appendChild(card));

        const { position } = getPosition();

        track.style.transition = 'none';
        track.style.transform = `translateX(${position}px)`;

        track.offsetHeight;
        track.style.transition = '';
    }

    function moveSlider(direction) {
        if (animating) return;

        animating = true;

        const { stride, position } = getPosition();
        const movement = direction === 'next' ? -stride : stride;

        track.style.transform = `translateX(${position + movement}px)`;

        track.addEventListener('transitionend', function finish() {
            track.removeEventListener('transitionend', finish);

            if (direction === 'next') {
                currentIndex = (currentIndex + 1) % cards.length;
            } else {
                currentIndex = (currentIndex - 1 + cards.length) % cards.length;
            }

            renderSlider();
            animating = false;
        });
    }

    nextBtn.addEventListener('click', () => {
        moveSlider('next');
    });

    prevBtn.addEventListener('click', () => {
        moveSlider('prev');
    });

    window.addEventListener('load', renderSlider);

    window.addEventListener('resize', () => {
        if (!animating) {
            renderSlider();
        }
    });

    cards.forEach(card => {
        const img = card.querySelector('.card-bg');

        if (img) {
            img.loading = 'eager';
            img.decoding = 'async';

            if (!img.complete) {
                img.setAttribute('fetchpriority', 'high');
            }
        }
    });
</script>

<!-- 3. PLATOS DESTACADOS ("LO MÁS ELEGIDO") -->
<section class="destacados-section mb-4 mb-md-5">
    <div class="destacados-header">
        <p class="subtitulo">PLATOS DESTACADOS</p>
        <h2>LO MÁS ELEGIDO</h2>
    </div>

    <!-- En ordenador son 4 columnas; en tablet 2; en móvil (430px) pasa a 1 columna grande -->
    <div class="destacados-grid">
        <?php foreach ($productos as $prod): ?>
            <article class="product-card">
                <div class="card-img-wrapper">
                    <img src="<?= htmlspecialchars($prod->getImagen()) ?>" alt="<?= htmlspecialchars($prod->getNombre()) ?>"
                        class="product-img">
                </div>
                <div class="card-glass-content">
                    <div class="product-info">
                        <h3 class="product-name"><?= htmlspecialchars($prod->getNombre()) ?></h3>
                        <span class="product-price"><?= number_format((float) $prod->getPrecio(), 2, ',', '.') ?>
                            €</span>
                    </div>
                    <div class="card-actions">
                        <form action="index.php?controller=carrito&action=agregar" method="POST" class="flex-grow-1 d-flex">
                            <input type="hidden" name="producto_id" value="<?= $prod->getId() ?>">
                            <input type="hidden" name="cantidad" value="1">
                            <button type="submit" class="btn-add w-100">AÑADIR AL CARRITO</button>
                        </form>
                        <?php if (in_array((int) $prod->getId(), $idsPersonalizables ?? [])): ?>
                            <a href="index.php?controller=carrito&action=personalizar&id=<?= $prod->getId() ?>"
                                class="btn-edit text-decoration-none d-flex align-items-center justify-content-center"
                                title="Personalizar / Editar">&#9881;</a>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<!-- 4. SECCIÓN EXPERIENCIA (Foto del local + Ubicación y Horario) -->
<section class="experiencia-section experiencia-glow py-4 py-md-5">
    <div class="container-fluid p-0">
        <!-- col-12 en móvil apila la foto arriba y el texto abajo; col-lg-7 / col-lg-5 los pone lado a lado en ordenador -->
        <div class="row m-0 align-items-center g-0 experiencia-card">
            <div class="col-12 col-lg-7 p-0">
                <div class="experiencia-img-wrapper">
                    <img src="img/home/local.jpeg" alt="Local CUPRAEATS" class="img-fluid w-100 experiencia-img">
                </div>
            </div>
            <div class="col-12 col-lg-5 p-4 p-xl-5 d-flex flex-column justify-content-center experiencia-contenido">
                <h3 class="subtitulo-corta text-uppercase mb-2">EXPERIENCIA</h3>
                <h2 class="titulo-experiencia fw-bold mb-3">DISEÑADO PARA<br>LOS QUE SIENTEN</h2>
                <p class="texto-experiencia mb-4">
                    Disfruta de una experiencia gastronómica única en un entorno que combina la innovación, el
                    diseño y el auténtico sabor CUPRA.
                </p>
                <!-- Ubicación y Horario: col-6 los pone en 2 columnas juntas incluso en móvil de 430px -->
                <div class="row m-0 mb-4 g-3">
                    <div class="col-6 p-0 d-flex align-items-center gap-2 gap-sm-3">
                        <img src="img/global/icono ubicacion.svg" alt="Ubicación" height="30" class="experiencia-icono">
                        <div>
                            <p class="experiencia-info-titulo fw-bold small m-0">Ubicación</p>
                            <p class="experiencia-info-desc small m-0">Centro de ciudad</p>
                        </div>
                    </div>
                    <div class="col-6 p-0 d-flex align-items-center gap-2 gap-sm-3">
                        <img src="img/global/icono horario-calendario.svg" alt="Horario" height="30"
                            class="experiencia-icono">
                        <div>
                            <p class="experiencia-info-titulo fw-bold small m-0">Horario</p>
                            <p class="experiencia-info-desc small m-0">Lun - Dom 12:00 - 00:00</p>
                        </div>
                    </div>
                </div>
                <div>
                    <a href="index.php?controller=carta&action=index" class="btn-experiencia">
                        HAZ TU PEDIDO AHORA
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>