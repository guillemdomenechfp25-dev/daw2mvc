<link rel="stylesheet" href="css/perfil.css">

<!-- px-3 deja un pequeño margen lateral para que la caja no toque los bordes en 430px -->
<section
    class="container-fluid d-flex align-items-start justify-content-center px-3 py-4 py-md-5 text-white perfil-section">
    <!-- p-3 en móvil para aprovechar el ancho; p-md-5 mantiene el relleno amplio en ordenador -->
    <div class="w-100 p-3 p-md-5 rounded-3 perfil-card">
        <h2 class="text-center text-uppercase fw-bold mb-4">Mi Perfil</h2>

        <?php if (!empty($mensaje)): ?>
            <div class="alert alert-success py-2 px-3 small text-center" role="alert">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger py-2 px-3 small text-center" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- PESTAÑAS: en móvil ocupan 50% cada una para quedar perfectamente alineadas -->
        <ul class="nav nav-pills justify-content-center gap-2 mb-4 perfil-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active text-uppercase fw-semibold w-100" id="tab-datos-btn"
                    data-bs-toggle="pill" data-bs-target="#tab-datos" type="button" role="tab">
                    Mis Datos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-uppercase fw-semibold w-100" id="tab-pedidos-btn" data-bs-toggle="pill"
                    data-bs-target="#tab-pedidos" type="button" role="tab">
                    Mis Pedidos (<?= count($pedidos ?? []) ?>)
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- PESTAÑA 1: DATOS DEL USUARIO -->
            <div class="tab-pane fade show active" id="tab-datos" role="tabpanel">
                <form action="index.php?controller=usuario&action=actualizarPerfil" method="POST"
                    class="d-grid gap-3 mb-4">
                    <div>
                        <label for="perfil-nombre" class="d-block text-uppercase mb-1 perfil-label">Nombre</label>
                        <input type="text" id="perfil-nombre" name="nombre" class="form-control perfil-input"
                            value="<?= htmlspecialchars($usuario['nombre']) ?>" autocomplete="name" required>
                    </div>

                    <div>
                        <label for="perfil-email" class="d-block text-uppercase mb-1 perfil-label">Email</label>
                        <input type="email" id="perfil-email" name="email" class="form-control perfil-input"
                            value="<?= htmlspecialchars($usuario['email']) ?>" autocomplete="email" required>
                    </div>

                    <div>
                        <label for="perfil-telefono" class="d-block text-uppercase mb-1 perfil-label">Teléfono</label>
                        <input type="tel" id="perfil-telefono" name="telefono" class="form-control perfil-input"
                            value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>" autocomplete="tel">
                    </div>

                    <div>
                        <label for="perfil-direccion" class="d-block text-uppercase mb-1 perfil-label">Dirección
                            habitual</label>
                        <input type="text" id="perfil-direccion" name="direccion" class="form-control perfil-input"
                            value="<?= htmlspecialchars($usuario['direccion'] ?? '') ?>" autocomplete="street-address">
                    </div>

                    <div>
                        <label for="perfil-password" class="d-block text-uppercase mb-1 perfil-label">Nueva
                            contraseña</label>
                        <input type="password" id="perfil-password" name="password" class="form-control perfil-input"
                            placeholder="Dejar en blanco para mantener la actual" autocomplete="new-password">
                        <div class="form-text text-secondary small">Solo se cambia si escribes una contraseña nueva.
                        </div>
                    </div>

                    <button type="submit" class="btn py-2 fw-bold text-uppercase perfil-btn-principal mt-2">Guardar
                        cambios</button>
                </form>
            </div>

            <!-- PESTAÑA 2: HISTORIAL DE PEDIDOS -->
            <div class="tab-pane fade" id="tab-pedidos" role="tabpanel">
                <?php if (empty($pedidos)): ?>
                    <div class="text-center py-4 text-secondary small">
                        Aún no has realizado ningún pedido.
                    </div>
                <?php else: ?>
                    <div class="d-grid gap-3 mb-4">
                        <?php foreach ($pedidos as $ped): ?>
                            <?php
                            $codigo = '#CUP-' . str_pad((int) $ped['id'], 4, '0', STR_PAD_LEFT);
                            $fecha = date('d/m/Y H:i', strtotime($ped['fecha_pedido']));
                            ?>
                            <div class="rounded-2 p-3 perfil-caja">
                                <!-- flex-wrap + gap-2 evita que el código, la fecha y el badge choquen en 430px -->
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <div class="d-flex flex-wrap align-items-baseline gap-2">
                                        <span class="fw-bold perfil-texto-cobre"><?= $codigo ?></span>
                                        <span class="small text-secondary"><?= $fecha ?></span>
                                    </div>
                                    <span class="badge bg-dark border border-secondary text-uppercase">
                                        <?= htmlspecialchars($ped['estado']) ?>
                                    </span>
                                </div>

                                <div class="small text-secondary mb-2">
                                    <?= $ped['tipo_entrega'] === 'domicilio' ? 'A domicilio' : 'Comer en el local' ?>
                                    &middot; Pago: <?= htmlspecialchars($ped['metodo_pago']) ?>
                                </div>

                                <!-- Productos del pedido -->
                                <div class="border-top border-secondary pt-2 mt-2 small">
                                    <?php foreach ($ped['detalles'] as $det): ?>
                                        <div class="d-flex justify-content-between gap-3 py-1">
                                            <span><?= (int) $det['cantidad'] ?>x
                                                <?= htmlspecialchars($det['nombre_producto']) ?></span>
                                            <span
                                                class="text-secondary text-nowrap"><?= number_format($det['subtotal'], 2, ',', '.') ?>
                                                €</span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="d-flex justify-content-between gap-3 fw-bold border-top border-secondary pt-2 mt-2">
                                    <span>TOTAL</span>
                                    <span
                                        class="fw-bold text-nowrap perfil-texto-cobre"><?= number_format($ped['total'], 2, ',', '.') ?>
                                        €</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="d-grid gap-2">
            <a href="index.php?controller=carta&action=index"
                class="btn py-2 fw-bold text-uppercase perfil-btn-principal">
                Volver a la carta
            </a>
            <a href="index.php?controller=usuario&action=logout"
                class="btn btn-outline-danger py-2 fw-bold text-uppercase">
                Cerrar sesión
            </a>
        </div>
    </div>
</section>