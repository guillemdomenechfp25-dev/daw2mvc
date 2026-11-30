<link rel="stylesheet" href="css/perfil.css">

<section class="container-fluid d-flex align-items-start justify-content-center py-5 text-white perfil-section">
    <div class="w-100 p-4 p-md-5 rounded-3 perfil-card">
        <h2 class="text-center text-uppercase fw-bold mb-4">Mi Perfil</h2>

        <!-- PESTAÑAS -->
        <ul class="nav nav-pills justify-content-center gap-2 mb-4 perfil-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active text-uppercase fw-semibold" id="tab-datos-btn" data-bs-toggle="pill"
                    data-bs-target="#tab-datos" type="button" role="tab">
                    Mis Datos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-uppercase fw-semibold" id="tab-pedidos-btn" data-bs-toggle="pill"
                    data-bs-target="#tab-pedidos" type="button" role="tab">
                    Mis Pedidos (<?= count($pedidos ?? []) ?>)
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- PESTAÑA 1: DATOS DEL USUARIO -->
            <div class="tab-pane fade show active" id="tab-datos" role="tabpanel">
                <div class="d-grid gap-3 mb-4">
                    <div class="rounded-2 px-3 py-2 perfil-caja">
                        <span class="d-block text-uppercase mb-1 perfil-label">Nombre</span>
                        <span
                            class="text-white fw-semibold perfil-valor"><?= htmlspecialchars($usuario['nombre']) ?></span>
                    </div>

                    <div class="rounded-2 px-3 py-2 perfil-caja">
                        <span class="d-block text-uppercase mb-1 perfil-label">Email</span>
                        <span class="text-white perfil-valor"><?= htmlspecialchars($usuario['email']) ?></span>
                    </div>

                    <div class="rounded-2 px-3 py-2 perfil-caja">
                        <span class="d-block text-uppercase mb-1 perfil-label">Teléfono</span>
                        <span class="text-white perfil-valor"><?= htmlspecialchars($usuario['telefono']) ?></span>
                    </div>

                    <div class="rounded-2 px-3 py-2 perfil-caja">
                        <span class="d-block text-uppercase mb-1 perfil-label">Dirección habitual</span>
                        <span class="text-white perfil-valor"><?= htmlspecialchars($usuario['direccion']) ?></span>
                    </div>
                </div>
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
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <span class="fw-bold perfil-texto-cobre"><?= $codigo ?></span>
                                        <span class="small text-secondary ms-2"><?= $fecha ?></span>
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