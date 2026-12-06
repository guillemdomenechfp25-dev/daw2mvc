<link rel="stylesheet" href="css/entrega.css">

<?php
$carrito = $_SESSION['carrito'] ?? [];
$usuario = $_SESSION['usuario'] ?? [];

$subtotal = 0;
foreach ($carrito as $prod) {
    $subtotal += $prod['precio'] * $prod['cantidad'];
}
$iva = $subtotal * 0.10;

$descuentoPct = (float) ($_SESSION['descuento'] ?? 0);
$descuentoImporte = round($subtotal * $descuentoPct, 2);
if ($descuentoImporte > $subtotal) {
    $descuentoImporte = $subtotal;
}
$codigoDescuento = $_SESSION['codigo_descuento'] ?? '';

$gastosEnvioInicial = 4.90;
$totalInicial = max(0, $subtotal - $descuentoImporte + $gastosEnvioInicial);
?>

<section class="container-fluid header-container py-5 entrega-section">
    <!-- CABECERA: TÍTULO + LINEA TEMPORAL (Paso 2 activo) -->
    <div class="text-center mb-5">
        <h1 class="text-uppercase fw-bold mb-4 entrega-titulo">Entrega</h1>
        <div class="d-flex justify-content-center align-items-center gap-4 entrega-progreso-texto">
            <!-- Paso 1: Carrito (completado / clicable para volver) -->
            <a href="index.php?controller=carrito&action=index"
                class="d-flex align-items-center gap-2 text-decoration-none opacity-75">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center entrega-redonda-offline">1</span>
                <span class="entrega-texto-offline">Carrito</span>
            </a>
            <div class="entrega-linea"></div>

            <!-- Paso 2: Entrega (Activo) -->
            <div class="d-flex align-items-center gap-2">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center fw-bold entrega-redonda-online">2</span>
                <span class="entrega-texto-online">Entrega</span>
            </div>
            <div class="entrega-linea"></div>

            <!-- Paso 3: Pago (Inactivo) -->
            <div class="d-flex align-items-center gap-2 opacity-50">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center entrega-redonda-offline">3</span>
                <span class="entrega-texto-offline">Pago</span>
            </div>
            <div class="entrega-linea"></div>

            <!-- Paso 4: Confirmación (Inactivo) -->
            <div class="d-flex align-items-center gap-2 opacity-50">
                <span
                    class="rounded-circle d-inline-flex justify-content-center align-items-center entrega-redonda-offline">4</span>
                <span class="entrega-texto-offline">Confirmación</span>
            </div>
        </div>
    </div>

    <form action="index.php?controller=carrito&action=guardarEntrega" method="POST">
        <div class="row g-4">
            <!-- COLUMNA IZQUIERDA -->
            <div class="col-lg-8">
                <!-- TARJETAS TIPO DE ENTREGA -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="entrega-tipo-card d-flex align-items-center gap-4 w-100">
                            <input type="radio" name="tipo_entrega" value="domicilio" class="d-none" checked>
                            <span class="entrega-radio-visual"></span>
                            <div>
                                <div class="entrega-icono-circulo">
                                    <img src="img/carrito/icono entrega a domicilio.svg" alt="A domicilio" width="22"
                                        height="22">
                                </div>
                                <div class="text-uppercase fw-bold small mb-1">A domicilio</div>
                                <div class="entrega-tipo-desc">Recibe tu pedido en la dirección indicada.</div>
                            </div>
                        </label>
                    </div>

                    <div class="col-md-6">
                        <label class="entrega-tipo-card d-flex align-items-center gap-4 w-100">
                            <input type="radio" name="tipo_entrega" value="recogida" class="d-none">
                            <span class="entrega-radio-visual"></span>
                            <div>
                                <div class="entrega-icono-circulo">
                                    <img src="img/carrito/icono recogida al local.svg" alt="Comer en el local"
                                        width="22" height="22">
                                </div>
                                <div class="text-uppercase fw-bold small mb-1">Comer en el local</div>
                                <div class="entrega-tipo-desc">En el restaurante CUPRAEATS.</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- TARJETA DIRECCIÓN DE ENTREGA -->
                <div class="p-4 entrega-card" id="bloque-direccion">
                    <p class="text-uppercase fw-bold mb-4 entrega-subtitulo">DIRECCIÓN DE ENTREGA</p>

                    <div class="mb-3">
                        <label class="form-label entrega-label">Nombre y apellidos</label>
                        <input type="text" name="nombre_completo" class="form-control entrega-input"
                            placeholder="Ej. Juan Pérez" value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label entrega-label">Dirección</label>
                        <input type="text" name="direccion_entrega" class="form-control entrega-input"
                            placeholder="Ej. Calle Mayor, 12"
                            value="<?= htmlspecialchars($usuario['direccion'] ?? '') ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label entrega-label">Código postal</label>
                            <input type="text" name="codigo_postal" class="form-control entrega-input"
                                placeholder="Ej. 28001" required>
                        </div>
                        <div class="col-md-7">
                            <label class="form-label entrega-label">Ciudad</label>
                            <input type="text" name="ciudad_entrega" class="form-control entrega-input"
                                placeholder="Ej. Madrid" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-5">
                            <label class="form-label entrega-label">Teléfono</label>
                            <input type="tel" name="telefono" class="form-control entrega-input"
                                placeholder="Ej. 600 123 456"
                                value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>" required>
                        </div>
                    </div>
                </div>

                <!-- BLOQUE RECOGIDA EN LOCAL (oculto por defecto) -->
                <div class="p-4 entrega-card d-none" id="bloque-recogida">
                    <p class="text-uppercase fw-bold mb-2 entrega-subtitulo">RECOGIDA EN RESTAURANTE</p>
                    <p class="entrega-tipo-desc mb-0">
                        Tu pedido estará listo para recoger en <strong class="text-white">CUPRA EATS Flagship</strong>
                        en unos 20-25 minutos.
                    </p>
                </div>

                <!-- BOTÓN INFERIOR IZQUIERDO -->
                <div class="mt-4">
                    <a href="index.php?controller=carrito&action=index" class="px-3 py-2 entrega-boton-volver">
                        ← VOLVER AL CARRITO
                    </a>
                </div>
            </div>

            <!-- COLUMNA DERECHA: RESUMEN DEL PEDIDO -->
            <div class="col-lg-4">
                <div class="p-4 entrega-card">
                    <p class="text-uppercase fw-bold mb-4 entrega-resumen-titulo">RESUMEN DEL PEDIDO</p>

                    <?php if ($descuentoImporte > 0): ?>
                        <div class="alert alert-success py-2 px-3 small mb-3" role="alert">
                            Código <strong><?= htmlspecialchars($codigoDescuento) ?></strong> aplicado:
                            10% de descuento.
                        </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between mb-2 opacity-75 small">
                        <span class="entrega-subtotal">Subtotal</span>
                        <span class="entrega-subtotal"><?= number_format($subtotal, 2, ',', '.') ?> €</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 entrega-subtotal">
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

                    <div class="d-flex justify-content-between mb-2 entrega-subtotal">
                        <span>Gastos de envío</span>
                        <span id="texto-envio"><?= number_format($gastosEnvioInicial, 2, ',', '.') ?> €</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 entrega-subtotal">
                        <span>IVA (10%)</span>
                        <span><?= number_format($iva, 2, ',', '.') ?> €</span>
                    </div>

                    <hr class="my-3 entrega-total-linea">

                    <div class="d-flex justify-content-between fw-bold mb-4">
                        <span class="entrega-total">TOTAL</span>
                        <span class="entrega-total" id="texto-total"><?= number_format($totalInicial, 2, ',', '.') ?>
                            €</span>
                    </div>

                    <button type="submit" class="entrega-boton-continuar">
                        CONTINUAR AL PAGO →
                    </button>
                </div>
            </div>
        </div>
    </form>
</section>

<script>
    const subtotal = <?= json_encode((float) $subtotal) ?>;
    const descuentoImporte = <?= json_encode((float) $descuentoImporte) ?>;
    const radiosEntrega = document.querySelectorAll('input[name="tipo_entrega"]');
    const bloqueDireccion = document.getElementById('bloque-direccion');
    const bloqueRecogida = document.getElementById('bloque-recogida');
    const inputsDireccion = bloqueDireccion.querySelectorAll('input');
    const textoEnvio = document.getElementById('texto-envio');
    const textoTotal = document.getElementById('texto-total');
    const formEntrega = document.querySelector('form[action*="guardarEntrega"]');

    function formatearEuros(valor) {
        return valor.toFixed(2).replace('.', ',') + ' €';
    }

    function actualizarVistaEntrega(tipo) {
        const esDomicilio = tipo === 'domicilio';
        bloqueDireccion.classList.toggle('d-none', !esDomicilio);
        bloqueRecogida.classList.toggle('d-none', esDomicilio);

        inputsDireccion.forEach(inp => inp.required = esDomicilio);

        const envio = esDomicilio ? 4.90 : 0.00;
        textoEnvio.textContent = formatearEuros(envio);
        textoTotal.textContent = formatearEuros(Math.max(0, subtotal - descuentoImporte + envio));
    }

    // 1. Recuperar datos guardados de localStorage al cargar la página
    const datosGuardados = JSON.parse(localStorage.getItem('cupra_datos_entrega') || '{}');

    if (datosGuardados.tipo_entrega) {
        const radioGuardado = document.querySelector(`input[name="tipo_entrega"][value="${datosGuardados.tipo_entrega}"]`);
        if (radioGuardado) {
            radioGuardado.checked = true;
            actualizarVistaEntrega(datosGuardados.tipo_entrega);
        }
    }

    ['nombre_completo', 'direccion_entrega', 'codigo_postal', 'ciudad_entrega', 'telefono'].forEach(campo => {
        const input = formEntrega.querySelector(`[name="${campo}"]`);
        if (input && !input.value.trim() && datosGuardados[campo]) {
            input.value = datosGuardados[campo];
        }
    });

    // 2. Guardar en localStorage cuando cambia el tipo de entrega
    radiosEntrega.forEach(radio => {
        radio.addEventListener('change', () => {
            actualizarVistaEntrega(radio.value);
            datosGuardados.tipo_entrega = radio.value;
            localStorage.setItem('cupra_datos_entrega', JSON.stringify(datosGuardados));
        });
    });

    // 3. Guardar en localStorage al enviar el formulario
    formEntrega.addEventListener('submit', () => {
        const tipoSeleccionado = document.querySelector('input[name="tipo_entrega"]:checked');
        const nuevosDatos = {
            tipo_entrega: tipoSeleccionado ? tipoSeleccionado.value : 'domicilio',
            nombre_completo: formEntrega.querySelector('[name="nombre_completo"]').value.trim(),
            direccion_entrega: formEntrega.querySelector('[name="direccion_entrega"]').value.trim(),
            codigo_postal: formEntrega.querySelector('[name="codigo_postal"]').value.trim(),
            ciudad_entrega: formEntrega.querySelector('[name="ciudad_entrega"]').value.trim(),
            telefono: formEntrega.querySelector('[name="telefono"]').value.trim()
        };
        localStorage.setItem('cupra_datos_entrega', JSON.stringify(nuevosDatos));
    });
</script>