<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <!-- Esta etiqueta es OBLIGATORIA para que el móvil no haga zoom raro y respete los 430px de ancho -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daw2mvc — Productos</title>
    <!-- Cargamos Bootstrap CSS para usar su rejilla (row, col) y clases responsive -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Cargamos nuestros estilos propios -->
    <link rel="stylesheet" href="css/main.css">
    <!-- Cargamos Bootstrap JS para que funcionen los desplegables (dropdown) y el menú hamburguesa -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<!-- d-flex flex-column min-vh-100: hace que la página ocupe al menos el 100% de alto de pantalla y empuje el footer abajo -->

<body class="d-flex flex-column min-vh-100">
    <!-- Header fijo arriba del todo (position-fixed top-0 start-0 w-100) -->
    <header class="position-fixed top-0 start-0 w-100">
        <!-- navbar-expand-md: en pantallas medianas/grandes se ve horizontal; en móvil (430px) se colapsa en menú hamburguesa -->
        <nav class="navbar navbar-expand-md py-2">
            <div class="container-fluid header-container">

                <!-- LOGO: en móvil es más bajito (clase logo-header) para que quepa todo en 430px -->
                <a class="navbar-brand m-0 p-0" href="index.php?controller=home&action=index">
                    <img src="img/global/logo claro.svg" alt="Logo CUPRAEATS" class="logo-header">
                </a>

                <?php
                // Calculamos cuántos productos hay en el carrito sumando las cantidades
                $cantidadCarrito = 0;
                if (!empty($_SESSION['carrito'])) {
                    foreach ($_SESSION['carrito'] as $item) {
                        $cantidadCarrito += (int) $item['cantidad'];
                    }
                }
                // Comprobamos si hay usuario logueado y si es administrador
                $usuarioSesion = $_SESSION['usuario'] ?? null;
                $esAdmin = ($usuarioSesion['rol'] ?? '') === 'admin';
                ?>

                <!-- ICONOS SIEMPRE VISIBLES (Carrito + Perfil) + BOTÓN HAMBURGUESA EN MÓVIL -->
                <!-- order-md-2: en ordenador los coloca a la derecha del todo, después de los enlaces -->
                <div class="d-flex align-items-center gap-3 gap-md-4 order-md-2 ms-auto ms-md-3">
                    <!-- Icono del carrito con su numerito encima -->
                    <a href="index.php?controller=carrito&action=index" class="icon-link position-relative">
                        <img src="img/global/icono carrito.svg" alt="Carrito" class="icono-header">
                        <?php if ($cantidadCarrito > 0): ?>
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill p-0 text-center carrito-contador">
                                <?= $cantidadCarrito ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <!-- Si el usuario inició sesión, mostramos su menú desplegable -->
                    <?php if ($usuarioSesion): ?>
                        <div class="dropdown">
                            <button
                                class="btn p-0 border-0 bg-transparent d-flex align-items-center gap-2 dropdown-toggle user-dropdown-btn <?= $esAdmin ? 'nav-admin fw-bold' : 'text-white' ?>"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="img/global/icono perfil.svg" alt="Perfil" class="icono-header">
                                <!-- d-none d-sm-inline: oculta el nombre en pantallas súper estrechas para que no aplaste el logo -->
                                <span class="d-none d-sm-inline"><?= htmlspecialchars($usuarioSesion['nombre']) ?></span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end user-dropdown-menu mt-2">
                                <li>
                                    <a class="dropdown-item" href="index.php?controller=usuario&action=perfil">Perfil</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="index.php?controller=usuario&action=perfil#pedidos">Mis
                                        pedidos</a>
                                </li>
                                <?php if ($esAdmin): ?>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item fw-bold nav-admin"
                                            href="index.php?controller=admin&action=index">Panel de administrador</a>
                                    </li>
                                <?php endif; ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger"
                                        href="index.php?controller=usuario&action=logout">Cerrar sesión</a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- Si no hay sesión, mostramos el icono para ir al login -->
                        <a href="index.php?controller=usuario&action=login" class="icon-link" title="Iniciar sesión">
                            <img src="img/global/icono perfil.svg" alt="Perfil" class="icono-header">
                        </a>
                    <?php endif; ?>

                    <!-- BOTÓN HAMBURGUESA: solo se ve en móvil (navbar-toggler), abre el menú con id="menuPrincipal" -->
                    <button class="navbar-toggler border-0 p-1 shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false"
                        aria-label="Abrir menú">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <!-- ENLACES DE NAVEGACIÓN (Inicio, Carta, Ofertas) -->
                <!-- En ordenador se ven en línea a la derecha (justify-content-end); en móvil se despliegan hacia abajo -->
                <div class="collapse navbar-collapse justify-content-end order-md-1" id="menuPrincipal">
                    <div class="d-flex flex-column flex-md-row gap-3 gap-md-4 pt-3 pt-md-0 text-center text-md-start">
                        <a href="index.php?controller=home&action=index" class="nav-link nav-item p-0">Inicio</a>
                        <a href="index.php?controller=carta&action=index" class="nav-link nav-item p-0">Carta</a>
                        <a href="index.php?controller=ofertas&action=index" class="nav-link nav-item p-0">Ofertas</a>
                    </div>
                </div>

            </div>
        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL: flex-grow-1 hace que crezca para ocupar todo el espacio disponible -->
    <main class="flex-grow-1">
        <?php include_once $view; ?>
    </main>

    <!-- FOOTER: se oculta en login y registro -->
    <?php if (!in_array($view ?? '', ['views/login.php', 'views/registro.php'])): ?>
        <footer class="py-4 fs-6 text-white footer-class">
            <div class="container-fluid header-container">
                <!-- Fila de iconos de redes sociales -->
                <div class="row justify-content-center mt-3">
                    <div class="col-auto d-flex justify-content-center align-items-center gap-4">
                        <a href="#" class="icon-link">
                            <img src="img/global/icono ig.svg" alt="Instagram" height="22">
                        </a>
                        <a href="#" class="icon-link">
                            <img src="img/global/icono yt.svg" alt="YouTube" height="17">
                        </a>
                        <a href="#" class="icon-link">
                            <img src="img/global/icono wsp.svg" alt="WhatsApp" height="22">
                        </a>
                        <a href="#" class="icon-link">
                            <img src="img/global/icono correo.svg" alt="Correo" height="20">
                        </a>
                    </div>
                </div>

                <!-- Fila de enlaces del pie: flex-wrap evita que se salgan por los lados en pantallas de 430px -->
                <div class="row justify-content-center mt-3">
                    <div class="col-auto d-flex flex-wrap justify-content-center align-items-center gap-2">
                        <a href="index.php?controller=carta&action=index"
                            class="nav-item text-decoration-none px-2 px-md-3">Menú</a>
                        <span>|</span>
                        <a href="#" class="nav-item text-decoration-none px-2 px-md-3">Contacto</a>
                        <span>|</span>
                        <a href="#" class="nav-item text-decoration-none px-2 px-md-3">Información Legal</a>
                    </div>
                </div>

                <!-- Fila de copyright -->
                <div class="row justify-content-center mt-3 mb-3">
                    <div class="col-12 text-center">
                        <p class="m-0 footer-copy">&copy; 2026 CUPRAEATS. Todos los derechos reservados.</p>
                    </div>
                </div>
            </div>
        </footer>
    <?php endif; ?>

    <!-- Script para esconder el header cuando bajas haciendo scroll y mostrarlo al subir -->
    <script>
        let lastScrollTop = 0;
        const header = document.querySelector('header');

        window.addEventListener('scroll', () => {
            let currentScroll = window.pageYOffset || document.documentElement.scrollTop;

            if (currentScroll > lastScrollTop && currentScroll > 75) {
                header.classList.add('header-hidden');
            } else {
                header.classList.remove('header-hidden');
            }

            lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
        });
    </script>
</body>

</html>