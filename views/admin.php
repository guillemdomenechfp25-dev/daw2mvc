<link rel="stylesheet" href="css/admin.css">

<section class="admin-section">
    <div class="container-fluid header-container">

        <!-- Cabecera del panel -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold text-uppercase admin-title m-0">
                    Panel de <span class="admin-accent">Administrador</span>
                </h1>
                <p class="text-white-50 small m-0 mt-1">
                    Gestión integral de productos, ofertas, ingredientes, pedidos y usuarios de CUPRAEATS
                </p>
            </div>
            <!-- Caja donde aparecen los avisos verdes/rojos al guardar o borrar -->
            <div id="admin-alert" class="alert py-2 px-3 m-0 d-none" role="alert"></div>
        </div>

        <!-- Pestañas: en móvil se deslizan de lado a lado (flex-nowrap overflow-auto) para no ocupar 3 filas -->
        <ul class="nav admin-tabs flex-nowrap overflow-auto gap-2 mb-4 pb-1" id="adminTabs" role="tablist">
            <li class="nav-item flex-shrink-0" role="presentation">
                <button class="nav-link active" id="tab-resumen" data-bs-toggle="tab" data-bs-target="#panel-resumen"
                    type="button" role="tab">
                    Resumen
                </button>
            </li>
            <li class="nav-item flex-shrink-0" role="presentation">
                <button class="nav-link" id="tab-productos" data-bs-toggle="tab" data-bs-target="#panel-productos"
                    type="button" role="tab">
                    Productos <span class="badge bg-dark text-white ms-1" id="count-productos">0</span>
                </button>
            </li>
            <li class="nav-item flex-shrink-0" role="presentation">
                <button class="nav-link" id="tab-ofertas" data-bs-toggle="tab" data-bs-target="#panel-ofertas"
                    type="button" role="tab">
                    Ofertas <span class="badge bg-dark text-white ms-1" id="count-menus">0</span>
                </button>
            </li>
            <li class="nav-item flex-shrink-0" role="presentation">
                <button class="nav-link" id="tab-ingredientes" data-bs-toggle="tab" data-bs-target="#panel-ingredientes"
                    type="button" role="tab">
                    Ingredientes <span class="badge bg-dark text-white ms-1" id="count-ingredientes">0</span>
                </button>
            </li>
            <li class="nav-item flex-shrink-0" role="presentation">
                <button class="nav-link" id="tab-pedidos" data-bs-toggle="tab" data-bs-target="#panel-pedidos"
                    type="button" role="tab">
                    Pedidos <span class="badge bg-dark text-white ms-1" id="count-pedidos">0</span>
                </button>
            </li>
            <li class="nav-item flex-shrink-0" role="presentation">
                <button class="nav-link" id="tab-usuarios" data-bs-toggle="tab" data-bs-target="#panel-usuarios"
                    type="button" role="tab">
                    Usuarios <span class="badge bg-dark text-white ms-1" id="count-usuarios">0</span>
                </button>
            </li>
        </ul>

        <div class="tab-content">

            <!-- ================= PESTAÑA RESUMEN ================= -->
            <!-- col-6 en móvil pone 2 tarjetas por fila; col-lg-4 pone 3 por fila en ordenador -->
            <div class="tab-pane fade show active" id="panel-resumen" role="tabpanel">
                <div class="row g-3">
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="kpi-card kpi-card-highlight">
                            <div class="kpi-label">Ingresos totales</div>
                            <div class="kpi-value" id="kpi-ingresos">0,00 €</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="kpi-card">
                            <div class="kpi-label">Pedidos entregados</div>
                            <div class="kpi-value" id="kpi-pedidos">0</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="kpi-card">
                            <div class="kpi-label">Productos</div>
                            <div class="kpi-value" id="kpi-productos">0</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="kpi-card">
                            <div class="kpi-label">Ofertas</div>
                            <div class="kpi-value" id="kpi-menus">0</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-lg-4">
                        <div class="kpi-card">
                            <div class="kpi-label">Ingredientes</div>
                            <div class="kpi-value" id="kpi-ingredientes">0</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="kpi-card">
                            <div class="kpi-label">Usuarios</div>
                            <div class="kpi-value" id="kpi-usuarios">0</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ================= PESTAÑA PRODUCTOS ================= -->
            <div class="tab-pane fade" id="panel-productos" role="tabpanel">
                <div class="admin-card p-3 p-md-4">
                    <!-- Filtros: col-12 hace que en móvil ocupen todo el ancho, uno debajo de otro -->
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-12 col-md-5">
                            <input type="text" id="filtro-prod-texto" class="form-control admin-input"
                                placeholder="Buscar por ID o nombre...">
                        </div>
                        <div class="col-12 col-md-4">
                            <select id="filtro-prod-categoria" class="form-select admin-select">
                                <option value="">Todas las categorías</option>
                                <?php if (!empty($categorias)): ?>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?= $cat->getId() ?>"><?= htmlspecialchars($cat->getNombre()) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3 text-md-end">
                            <button type="button" class="btn btn-cupra w-100 w-md-auto" id="btn-nuevo-producto">
                                + Nuevo producto
                            </button>
                        </div>
                    </div>

                    <!-- table-responsive permite deslizar la tabla horizontalmente con el dedo en móvil -->
                    <div class="table-responsive">
                        <table class="table table-hover admin-table mb-0">
                            <thead>
                                <tr>
                                    <th class="sortable" data-tabla="productos" data-campo="id">ID <span
                                            class="sort-indicator">▲</span></th>
                                    <th>Imagen</th>
                                    <th class="sortable" data-tabla="productos" data-campo="nombre">Nombre <span
                                            class="sort-indicator"></span></th>
                                    <th class="sortable" data-tabla="productos" data-campo="categoria_id">Categoría
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="sortable" data-tabla="productos" data-campo="precio">Precio <span
                                            class="sort-indicator"></span></th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-productos"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Subsección: Productos desactivados -->
                <div class="admin-card-inactive p-3 p-md-4 mt-4 d-none" id="bloque-productos-inactivos">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 fw-bold text-uppercase m-0 text-white-50">
                                Productos <span class="admin-accent">Desactivados</span>
                                <span class="badge bg-dark text-white ms-1" id="count-productos-inactivos">0</span>
                            </h2>
                            <p class="text-white-50 small m-0 mt-1">
                                Ocultos en la carta pública. Puedes volver a activarlos en cualquier momento.
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover admin-table mb-0">
                            <thead>
                                <tr>
                                    <th class="sortable" data-tabla="productosInactivos" data-campo="id">ID <span
                                            class="sort-indicator">▲</span></th>
                                    <th>Imagen</th>
                                    <th class="sortable" data-tabla="productosInactivos" data-campo="nombre">Nombre
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="sortable" data-tabla="productosInactivos" data-campo="categoria_id">
                                        Categoría
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="sortable" data-tabla="productosInactivos" data-campo="precio">Precio
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-productos-inactivos"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= PESTAÑA OFERTAS ================= -->
            <div class="tab-pane fade" id="panel-ofertas" role="tabpanel">
                <div class="admin-card p-3 p-md-4">
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-12 col-md-8">
                            <input type="text" id="filtro-menu-texto" class="form-control admin-input"
                                placeholder="Buscar oferta o menú por ID, nombre o descripción...">
                        </div>
                        <div class="col-12 col-md-4 text-md-end">
                            <button type="button" class="btn btn-cupra w-100 w-md-auto" id="btn-nuevo-menu">
                                + Nueva oferta
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover admin-table mb-0">
                            <thead>
                                <tr>
                                    <th class="sortable" data-tabla="menus" data-campo="id">ID <span
                                            class="sort-indicator">▲</span></th>
                                    <th>Imagen</th>
                                    <th class="sortable" data-tabla="menus" data-campo="nombre">Oferta / Menú <span
                                            class="sort-indicator"></span></th>
                                    <th>Contenido incluido</th>
                                    <th class="sortable" data-tabla="menus" data-campo="precio">Precio fijo <span
                                            class="sort-indicator"></span></th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-menus"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Subsección: Ofertas desactivadas -->
                <div class="admin-card-inactive p-3 p-md-4 mt-4 d-none" id="bloque-menus-inactivos">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 fw-bold text-uppercase m-0 text-white-50">
                                Ofertas <span class="admin-accent">Desactivadas</span>
                                <span class="badge bg-dark text-white ms-1" id="count-menus-inactivos">0</span>
                            </h2>
                            <p class="text-white-50 small m-0 mt-1">
                                Ocultas en la sección pública de Ofertas. Puedes volver a activarlas cuando quieras.
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover admin-table mb-0">
                            <thead>
                                <tr>
                                    <th class="sortable" data-tabla="menusInactivos" data-campo="id">ID <span
                                            class="sort-indicator">▲</span></th>
                                    <th>Imagen</th>
                                    <th class="sortable" data-tabla="menusInactivos" data-campo="nombre">Oferta / Menú
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th>Contenido incluido</th>
                                    <th class="sortable" data-tabla="menusInactivos" data-campo="precio">Precio fijo
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-menus-inactivos"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= PESTAÑA INGREDIENTES ================= -->
            <div class="tab-pane fade" id="panel-ingredientes" role="tabpanel">
                <div class="admin-card p-3 p-md-4">
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-12 col-md-8">
                            <input type="text" id="filtro-ing-texto" class="form-control admin-input"
                                placeholder="Buscar ingrediente por ID, nombre o unidad...">
                        </div>
                        <div class="col-12 col-md-4 text-md-end">
                            <button type="button" class="btn btn-cupra w-100 w-md-auto" id="btn-nuevo-ingrediente">
                                + Nuevo ingrediente
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover admin-table mb-0">
                            <thead>
                                <tr>
                                    <th class="sortable" data-tabla="ingredientes" data-campo="id">ID <span
                                            class="sort-indicator">▲</span></th>
                                    <th class="sortable" data-tabla="ingredientes" data-campo="nombre">Nombre <span
                                            class="sort-indicator"></span></th>
                                    <th class="sortable" data-tabla="ingredientes" data-campo="precio_extra">Precio
                                        extra
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="sortable" data-tabla="ingredientes" data-campo="unidad">Unidad <span
                                            class="sort-indicator"></span></th>
                                    <th>En productos activos</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-ingredientes"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Subsección: Ingredientes desactivados -->
                <div class="admin-card-inactive p-3 p-md-4 mt-4 d-none" id="bloque-ingredientes-inactivos">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h2 class="h5 fw-bold text-uppercase m-0 text-white-50">
                                Ingredientes <span class="admin-accent">Desactivados</span>
                                <span class="badge bg-dark text-white ms-1" id="count-ingredientes-inactivos">0</span>
                            </h2>
                            <p class="text-white-50 small m-0 mt-1">
                                No disponibles como extras. Puedes volver a activarlos cuando quieras.
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover admin-table mb-0">
                            <thead>
                                <tr>
                                    <th class="sortable" data-tabla="ingredientesInactivos" data-campo="id">ID <span
                                            class="sort-indicator">▲</span></th>
                                    <th class="sortable" data-tabla="ingredientesInactivos" data-campo="nombre">Nombre
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="sortable" data-tabla="ingredientesInactivos" data-campo="precio_extra">
                                        Precio extra
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="sortable" data-tabla="ingredientesInactivos" data-campo="unidad">Unidad
                                        <span class="sort-indicator"></span>
                                    </th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-ingredientes-inactivos"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= PESTAÑA PEDIDOS ================= -->
            <div class="tab-pane fade" id="panel-pedidos" role="tabpanel">
                <div class="admin-card p-3 p-md-4">
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-12 col-md-4">
                            <input type="text" id="filtro-ped-texto" class="form-control admin-input"
                                placeholder="Buscar por ID pedido, cliente o email...">
                        </div>
                        <div class="col-6 col-md-3">
                            <select id="filtro-ped-estado" class="form-select admin-select">
                                <option value="">Todos los estados</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="confirmado">Confirmado</option>
                                <option value="en_preparacion">En preparación</option>
                                <option value="enviado">Enviado</option>
                                <option value="entregado">Entregado</option>
                                <option value="cancelado">Cancelado</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-3">
                            <select id="filtro-ped-pago" class="form-select admin-select">
                                <option value="">Todos los pagos</option>
                                <option value="pagado">Pagado</option>
                                <option value="pendiente">Pendiente</option>
                                <option value="fallido">Fallido</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-2 text-md-end">
                            <button type="button" class="btn btn-cupra-outline w-100" id="btn-limpiar-pedidos">
                                Limpiar filtros
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover admin-table mb-0">
                            <thead>
                                <tr>
                                    <th class="sortable" data-tabla="pedidos" data-campo="id">ID <span
                                            class="sort-indicator">▼</span></th>
                                    <th class="sortable" data-tabla="pedidos" data-campo="usuario_nombre">Cliente <span
                                            class="sort-indicator"></span></th>
                                    <th class="sortable" data-tabla="pedidos" data-campo="fecha_pedido">Fecha <span
                                            class="sort-indicator"></span></th>
                                    <th>Artículos</th>
                                    <th class="sortable" data-tabla="pedidos" data-campo="total">Total <span
                                            class="sort-indicator"></span></th>
                                    <th>Estado</th>
                                    <th>Pago</th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-pedidos"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================= PESTAÑA USUARIOS ================= -->
            <div class="tab-pane fade" id="panel-usuarios" role="tabpanel">
                <div class="admin-card p-3 p-md-4">
                    <div class="row g-2 align-items-center mb-3">
                        <div class="col-12 col-md-5">
                            <input type="text" id="filtro-usu-texto" class="form-control admin-input"
                                placeholder="Buscar por ID, nombre o email...">
                        </div>
                        <div class="col-6 col-md-3">
                            <select id="filtro-usu-rol" class="form-select admin-select">
                                <option value="">Todos los roles</option>
                                <option value="admin">Administrador</option>
                                <option value="usuario">Usuario</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-4 text-md-end">
                            <button type="button" class="btn btn-cupra w-100 w-md-auto" id="btn-nuevo-usuario">
                                + Nuevo usuario
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover admin-table mb-0">
                            <thead>
                                <tr>
                                    <th class="sortable" data-tabla="usuarios" data-campo="id">ID <span
                                            class="sort-indicator">▲</span></th>
                                    <th class="sortable" data-tabla="usuarios" data-campo="nombre">Nombre <span
                                            class="sort-indicator"></span></th>
                                    <th class="sortable" data-tabla="usuarios" data-campo="email">Email <span
                                            class="sort-indicator"></span></th>
                                    <th>Contraseña</th>
                                    <th>Teléfono</th>
                                    <th class="sortable" data-tabla="usuarios" data-campo="rol">Rol <span
                                            class="sort-indicator"></span></th>
                                    <th class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="tbody-usuarios"></tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= MODAL PRODUCTO ================= -->
<!-- modal-dialog-scrollable permite hacer scroll dentro de la ventana emergente si el móvil es bajito -->
<div class="modal fade" id="modalProducto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content admin-modal">
            <form id="formProducto">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalProductoTitulo">Nuevo producto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="prod-id">
                    <div class="mb-3">
                        <label class="form-label small text-white-50">Nombre</label>
                        <input type="text" id="prod-nombre" class="form-control admin-input" required>
                    </div>
                    <!-- En móvil cada campo ocupa todo el ancho (col-12), en pantallas >=576px van mitad y mitad (col-sm-6) -->
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label small text-white-50">Categoría</label>
                            <select id="prod-categoria" class="form-select admin-select" required>
                                <?php if (!empty($categorias)): ?>
                                    <?php foreach ($categorias as $cat): ?>
                                        <option value="<?= $cat->getId() ?>"><?= htmlspecialchars($cat->getNombre()) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small text-white-50">Precio (€)</label>
                            <input type="number" step="0.01" min="0" id="prod-precio" class="form-control admin-input"
                                required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-white-50">Ruta de imagen</label>
                        <input type="text" id="prod-imagen" class="form-control admin-input"
                            placeholder="img/carta/nombre.webp">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small text-white-50">Descripción</label>
                        <textarea id="prod-descripcion" class="form-control admin-input" rows="3"></textarea>
                    </div>

                    <div class="mb-3" id="prod-personalizable-wrap">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="prod-personalizable">
                            <label class="form-check-label small text-white-50" for="prod-personalizable">
                                Producto personalizable
                            </label>
                        </div>
                        <div class="form-text text-white-50 small" id="prod-personalizable-ayuda">
                            Permite al cliente elegir o quitar ingredientes de este producto.
                        </div>
                    </div>

                    <div class="mb-2 d-none" id="prod-ingredientes-wrap">
                        <label class="form-label small text-white-50 d-block">Ingredientes por defecto</label>
                        <input type="text" id="prod-ingredientes-filtro"
                            class="form-control admin-input form-control-sm mb-2" placeholder="Filtrar ingredientes...">
                        <div class="prod-ingredientes-lista" id="prod-ingredientes-lista"></div>
                        <div class="form-text text-white-50 small mt-1">
                            Solo se muestran ingredientes activos. Los que marques quedarán asociados al producto.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-cupra">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL OFERTA / MENÚ ================= -->
<div class="modal fade" id="modalMenu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content admin-modal">
            <form id="formMenu">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalMenuTitulo">Nueva oferta / menú</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="menu-id">
                    <!-- En móvil nombre y precio van uno debajo de otro (col-12) para que el precio no quede apretado -->
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-8">
                            <label class="form-label small text-white-50">Nombre de la oferta</label>
                            <input type="text" id="menu-nombre" class="form-control admin-input" required>
                        </div>
                        <div class="col-12 col-sm-4">
                            <label class="form-label small text-white-50">Precio fijo (€)</label>
                            <input type="number" step="0.01" min="0" id="menu-precio" class="form-control admin-input"
                                required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-white-50">Ruta de imagen</label>
                        <input type="text" id="menu-imagen" class="form-control admin-input"
                            placeholder="img/carta/formentor-vz.webp">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-white-50">Descripción</label>
                        <textarea id="menu-descripcion" class="form-control admin-input" rows="2"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small text-white-50 d-block">Composición del menú (unidades por
                            paso)</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="small text-white-50">Hamburguesas</label>
                                <input type="number" min="0" max="5" id="menu-cat-1" class="form-control admin-input"
                                    value="1">
                            </div>
                            <div class="col-6">
                                <label class="small text-white-50">Complementos</label>
                                <input type="number" min="0" max="5" id="menu-cat-2" class="form-control admin-input"
                                    value="1">
                            </div>
                            <div class="col-6">
                                <label class="small text-white-50">Postres</label>
                                <input type="number" min="0" max="5" id="menu-cat-3" class="form-control admin-input"
                                    value="0">
                            </div>
                            <div class="col-6">
                                <label class="small text-white-50">Bebidas</label>
                                <input type="number" min="0" max="5" id="menu-cat-4" class="form-control admin-input"
                                    value="1">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-cupra">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL INGREDIENTE ================= -->
<div class="modal fade" id="modalIngrediente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content admin-modal">
            <form id="formIngrediente">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalIngredienteTitulo">Nuevo ingrediente</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="ing-id">
                    <div class="mb-3">
                        <label class="form-label small text-white-50">Nombre</label>
                        <input type="text" id="ing-nombre" class="form-control admin-input" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-12 col-sm-6">
                            <label class="form-label small text-white-50">Precio extra (€)</label>
                            <input type="number" step="0.01" min="0" id="ing-precio" class="form-control admin-input"
                                required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small text-white-50">Unidad</label>
                            <input type="text" id="ing-unidad" class="form-control admin-input"
                                placeholder="unidad, loncha, ración..." required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-cupra">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL PEDIDO ================= -->
<div class="modal fade" id="modalPedido" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content admin-modal">
            <form id="formPedido">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalPedidoTitulo">Gestionar pedido</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="ped-id">
                    <div class="mb-3">
                        <label class="form-label small text-white-50">Detalle del pedido</label>
                        <div id="ped-detalle-box" class="p-2 rounded bg-dark small text-white-50"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-white-50">Estado del pedido</label>
                        <select id="ped-estado" class="form-select admin-select">
                            <option value="pendiente">Pendiente</option>
                            <option value="confirmado">Confirmado</option>
                            <option value="en_preparacion">En preparación</option>
                            <option value="enviado">Enviado</option>
                            <option value="entregado">Entregado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small text-white-50">Estado del pago</label>
                        <select id="ped-pago" class="form-select admin-select">
                            <option value="pendiente">Pendiente</option>
                            <option value="pagado">Pagado</option>
                            <option value="fallido">Fallido</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-cupra">Actualizar pedido</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL USUARIO ================= -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content admin-modal">
            <form id="formUsuario">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalUsuarioTitulo">Nuevo usuario</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="usu-id">
                    <div class="mb-3">
                        <label class="form-label small text-white-50">Nombre completo</label>
                        <input type="text" id="usu-nombre" class="form-control admin-input" required>
                    </div>
                    <!-- En móvil email y rol van uno encima de otro (col-12) para escribir el correo cómodamente -->
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-7">
                            <label class="form-label small text-white-50">Email</label>
                            <input type="email" id="usu-email" class="form-control admin-input" required>
                        </div>
                        <div class="col-12 col-sm-5">
                            <label class="form-label small text-white-50">Rol</label>
                            <select id="usu-rol" class="form-select admin-select">
                                <option value="usuario">Usuario</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label small text-white-50">Contraseña</label>
                            <input type="text" id="usu-password" class="form-control admin-input" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label small text-white-50">Teléfono</label>
                            <input type="text" id="usu-telefono" class="form-control admin-input">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small text-white-50">Dirección</label>
                        <input type="text" id="usu-direccion" class="form-control admin-input">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-cupra">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="js/admin.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const botonesTabs = document.querySelectorAll('#adminTabs button[data-bs-toggle="tab"]');

        // 1. Si hay una pestaña guardada en sessionStorage, la activamos automáticamente
        const tabGuardadaId = sessionStorage.getItem("cupra_admin_tab");
        if (tabGuardadaId) {
            const botonGuardado = document.getElementById(tabGuardadaId);
            if (botonGuardado && typeof bootstrap !== "undefined") {
                new bootstrap.Tab(botonGuardado).show();
            }
        }

        // 2. Cada vez que el administrador cambia de pestaña, guardamos su ID en sessionStorage
        botonesTabs.forEach(boton => {
            boton.addEventListener("shown.bs.tab", function (event) {
                sessionStorage.setItem("cupra_admin_tab", event.target.id);
            });
        });
    });
</script>