document.addEventListener("DOMContentLoaded", () => {
    const API_URL = "index.php?controller=admin&action=api";

    const estado = {
        productos: [],
        ingredientes: [],
        pedidos: [],
        usuarios: [],
        orden: {
            productos: { campo: "id", asc: true },
            productosInactivos: { campo: "id", asc: true },
            ingredientes: { campo: "id", asc: true },
            ingredientesInactivos: { campo: "id", asc: true },
            pedidos: { campo: "id", asc: false },
            usuarios: { campo: "id", asc: true }
        }
    };

    const CATEGORIAS = {
        1: "Hamburguesas",
        2: "Complementos",
        3: "Postres",
        4: "Bebidas"
    };

    const modalProducto = new bootstrap.Modal(document.getElementById("modalProducto"));
    const modalIngrediente = new bootstrap.Modal(document.getElementById("modalIngrediente"));
    const modalPedido = new bootstrap.Modal(document.getElementById("modalPedido"));
    const modalUsuario = new bootstrap.Modal(document.getElementById("modalUsuario"));

    function mostrarAviso(mensaje, tipo = "success") {
        const alerta = document.getElementById("admin-alert");
        alerta.className = `alert alert-${tipo} py-2 px-3 m-0`;
        alerta.textContent = mensaje;
        alerta.classList.remove("d-none");
        setTimeout(() => alerta.classList.add("d-none"), 3500);
    }

    function escaparHtml(texto) {
        const div = document.createElement("div");
        div.textContent = texto ?? "";
        return div.innerHTML;
    }

    function inicializarTooltips(contenedor) {
        contenedor.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el);
        });
    }

    function ordenarLista(lista, campo, asc) {
        return [...lista].sort((a, b) => {
            let valA = a[campo] ?? "";
            let valB = b[campo] ?? "";

            const numA = parseFloat(valA);
            const numB = parseFloat(valB);
            const ambosNumeros = !isNaN(numA) && !isNaN(numB) && String(valA).trim() !== "" && String(valB).trim() !== "";

            if (ambosNumeros) {
                return asc ? numA - numB : numB - numA;
            }

            return asc
                ? String(valA).localeCompare(String(valB), "es", { sensitivity: "base" })
                : String(valB).localeCompare(String(valA), "es", { sensitivity: "base" });
        });
    }

    // ==================== CARGA DE DATOS ====================
    async function cargarTodo() {
        await Promise.all([
            cargarResumen(),
            cargarProductos(),
            cargarIngredientes(),
            cargarPedidos(),
            cargarUsuarios()
        ]);
    }

    async function cargarResumen() {
        const res = await fetch(`${API_URL}&recurso=resumen`);
        const datos = await res.json();
        document.getElementById("kpi-ingresos").textContent = `${parseFloat(datos.ingresos || 0).toFixed(2).replace(".", ",")} €`;
        document.getElementById("kpi-pedidos").textContent = datos.pedidos ?? 0;
        document.getElementById("kpi-productos").textContent = datos.productos ?? 0;
        document.getElementById("kpi-ingredientes").textContent = datos.ingredientes ?? 0;
        document.getElementById("kpi-usuarios").textContent = datos.usuarios ?? 0;
    }

    async function cargarProductos() {
        const res = await fetch(`${API_URL}&recurso=productos`);
        estado.productos = await res.json();
        const activosCount = estado.productos.filter(p => Number(p.activo) === 1).length;
        document.getElementById("count-productos").textContent = activosCount;
        renderProductos();
    }

    async function cargarIngredientes() {
        const res = await fetch(`${API_URL}&recurso=ingredientes`);
        estado.ingredientes = await res.json();
        const activosCount = estado.ingredientes.filter(i => Number(i.activo) === 1).length;
        document.getElementById("count-ingredientes").textContent = activosCount;
        renderIngredientes();
    }

    async function cargarPedidos() {
        const res = await fetch(`${API_URL}&recurso=pedidos`);
        estado.pedidos = await res.json();
        document.getElementById("count-pedidos").textContent = estado.pedidos.length;
        renderPedidos();
    }

    async function cargarUsuarios() {
        const res = await fetch(`${API_URL}&recurso=usuarios`);
        estado.usuarios = await res.json();
        document.getElementById("count-usuarios").textContent = estado.usuarios.length;
        renderUsuarios();
    }

    // ==================== RENDER PRODUCTOS ====================
    function renderBotonEliminarProducto(p) {
        const puedeEliminar = Number(p.puede_eliminar) === 1;
        if (puedeEliminar) {
            return `<button class="btn btn-sm btn-outline-danger" data-accion="borrar-prod" data-id="${p.id}">Eliminar</button>`;
        }
        return `
            <span class="btn-disabled-wrap" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top"
                title="No se puede eliminar porque aparece en pedidos realizados. Usa Desactivar.">
                <button class="btn btn-sm btn-outline-danger" type="button" disabled>Eliminar</button>
            </span>
        `;
    }

    function renderProductos() {
        const texto = document.getElementById("filtro-prod-texto").value.trim().toLowerCase();
        const cat = document.getElementById("filtro-prod-categoria").value;

        const coincideFiltro = p => {
            const coincideTexto = !texto ||
                String(p.id).includes(texto) ||
                (p.nombre || "").toLowerCase().includes(texto);
            const coincideCat = !cat || String(p.categoria_id) === cat;
            return coincideTexto && coincideCat;
        };

        let activos = estado.productos.filter(p => Number(p.activo) === 1 && coincideFiltro(p));
        activos = ordenarLista(activos, estado.orden.productos.campo, estado.orden.productos.asc);

        const tbody = document.getElementById("tbody-productos");
        if (activos.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-white-50 py-4">No se encontraron productos activos.</td></tr>`;
        } else {
            tbody.innerHTML = activos.map(p => `
                <tr>
                    <td class="fw-bold">#${p.id}</td>
                    <td><img src="${escaparHtml(p.imagen || 'img/carta/formentor-vz.webp')}" alt="" class="admin-thumb"></td>
                    <td>
                        <div class="fw-semibold">${escaparHtml(p.nombre)}</div>
                        <div class="small text-white-50 text-truncate" style="max-width: 280px;">${escaparHtml(p.descripcion)}</div>
                    </td>
                    <td><span class="badge badge-cupra">${escaparHtml(CATEGORIAS[p.categoria_id] || p.categoria_id)}</span></td>
                    <td class="fw-bold">${parseFloat(p.precio).toFixed(2).replace(".", ",")} €</td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-cupra-outline me-1" data-accion="editar-prod" data-id="${p.id}">Editar</button>
                        <button class="btn btn-sm btn-outline-warning me-1" data-accion="desactivar-prod" data-id="${p.id}">Desactivar</button>
                        ${renderBotonEliminarProducto(p)}
                    </td>
                </tr>
            `).join("");
            inicializarTooltips(tbody);
        }

        const totalInactivos = estado.productos.filter(p => Number(p.activo) === 0);
        const bloqueInactivos = document.getElementById("bloque-productos-inactivos");
        document.getElementById("count-productos-inactivos").textContent = totalInactivos.length;

        if (totalInactivos.length === 0) {
            bloqueInactivos.classList.add("d-none");
            return;
        }

        bloqueInactivos.classList.remove("d-none");
        let inactivosFiltrados = totalInactivos.filter(coincideFiltro);
        inactivosFiltrados = ordenarLista(
            inactivosFiltrados,
            estado.orden.productosInactivos.campo,
            estado.orden.productosInactivos.asc
        );

        const tbodyInactivos = document.getElementById("tbody-productos-inactivos");
        if (inactivosFiltrados.length === 0) {
            tbodyInactivos.innerHTML = `<tr><td colspan="6" class="text-center text-white-50 py-3">Ningún producto desactivado coincide con el filtro.</td></tr>`;
        } else {
            tbodyInactivos.innerHTML = inactivosFiltrados.map(p => `
                <tr>
                    <td class="fw-bold">#${p.id}</td>
                    <td><img src="${escaparHtml(p.imagen || 'img/carta/formentor-vz.webp')}" alt="" class="admin-thumb"></td>
                    <td>
                        <div class="fw-semibold">${escaparHtml(p.nombre)}</div>
                        <div class="small text-white-50 text-truncate" style="max-width: 280px;">${escaparHtml(p.descripcion)}</div>
                    </td>
                    <td><span class="badge badge-cupra">${escaparHtml(CATEGORIAS[p.categoria_id] || p.categoria_id)}</span></td>
                    <td class="fw-bold">${parseFloat(p.precio).toFixed(2).replace(".", ",")} €</td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-success me-1" data-accion="activar-prod" data-id="${p.id}">Activar</button>
                        ${renderBotonEliminarProducto(p)}
                    </td>
                </tr>
            `).join("");
            inicializarTooltips(tbodyInactivos);
        }
    }

    // ==================== RENDER INGREDIENTES ====================
    function renderBotonDesactivarIngrediente(i) {
        const puedeDesactivar = Number(i.puede_desactivar) === 1;
        if (puedeDesactivar) {
            return `<button class="btn btn-sm btn-outline-warning me-1" data-accion="desactivar-ing" data-id="${i.id}">Desactivar</button>`;
        }
        return `
            <span class="btn-disabled-wrap me-1" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top"
                title="No se puede desactivar mientras esté en productos activos: ${escaparHtml(i.productos_activos || '')}">
                <button class="btn btn-sm btn-outline-warning" type="button" disabled>Desactivar</button>
            </span>
        `;
    }

    function renderBotonEliminarIngrediente(i) {
        const puedeEliminar = Number(i.puede_eliminar) === 1;
        if (puedeEliminar) {
            return `<button class="btn btn-sm btn-outline-danger" data-accion="borrar-ing" data-id="${i.id}">Eliminar</button>`;
        }
        const motivo = Number(i.puede_desactivar) === 0
            ? `No se puede eliminar porque lo usan productos activos: ${escaparHtml(i.productos_activos || '')}`
            : "No se puede eliminar porque está asociado a productos desactivados o pedidos realizados.";
        return `
            <span class="btn-disabled-wrap" tabindex="0" data-bs-toggle="tooltip" data-bs-placement="top"
                title="${motivo}">
                <button class="btn btn-sm btn-outline-danger" type="button" disabled>Eliminar</button>
            </span>
        `;
    }

    function renderIngredientes() {
        const texto = document.getElementById("filtro-ing-texto").value.trim().toLowerCase();

        const coincideFiltro = i => {
            return !texto ||
                String(i.id).includes(texto) ||
                (i.nombre || "").toLowerCase().includes(texto) ||
                (i.unidad || "").toLowerCase().includes(texto);
        };

        let activos = estado.ingredientes.filter(i => Number(i.activo) === 1 && coincideFiltro(i));
        activos = ordenarLista(activos, estado.orden.ingredientes.campo, estado.orden.ingredientes.asc);

        const tbody = document.getElementById("tbody-ingredientes");
        if (activos.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-white-50 py-4">No se encontraron ingredientes activos.</td></tr>`;
        } else {
            tbody.innerHTML = activos.map(i => `
                <tr>
                    <td class="fw-bold">#${i.id}</td>
                    <td class="fw-semibold">${escaparHtml(i.nombre)}</td>
                    <td class="fw-bold admin-accent">${parseFloat(i.precio_extra).toFixed(2).replace(".", ",")} €</td>
                    <td><span class="badge bg-dark border border-secondary text-white-50">${escaparHtml(i.unidad)}</span></td>
                    <td class="small text-white-50" style="max-width: 260px;">
                        ${i.productos_activos ? escaparHtml(i.productos_activos) : '<span class="text-white-50 fst-italic">Ninguno</span>'}
                    </td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-cupra-outline me-1" data-accion="editar-ing" data-id="${i.id}">Editar</button>
                        ${renderBotonDesactivarIngrediente(i)}
                        ${renderBotonEliminarIngrediente(i)}
                    </td>
                </tr>
            `).join("");
            inicializarTooltips(tbody);
        }

        const totalInactivos = estado.ingredientes.filter(i => Number(i.activo) === 0);
        const bloqueInactivos = document.getElementById("bloque-ingredientes-inactivos");
        document.getElementById("count-ingredientes-inactivos").textContent = totalInactivos.length;

        if (totalInactivos.length === 0) {
            bloqueInactivos.classList.add("d-none");
            return;
        }

        bloqueInactivos.classList.remove("d-none");
        let inactivosFiltrados = totalInactivos.filter(coincideFiltro);
        inactivosFiltrados = ordenarLista(
            inactivosFiltrados,
            estado.orden.ingredientesInactivos.campo,
            estado.orden.ingredientesInactivos.asc
        );

        const tbodyInactivos = document.getElementById("tbody-ingredientes-inactivos");
        if (inactivosFiltrados.length === 0) {
            tbodyInactivos.innerHTML = `<tr><td colspan="5" class="text-center text-white-50 py-3">Ningún ingrediente desactivado coincide con el filtro.</td></tr>`;
        } else {
            tbodyInactivos.innerHTML = inactivosFiltrados.map(i => `
                <tr>
                    <td class="fw-bold">#${i.id}</td>
                    <td class="fw-semibold">${escaparHtml(i.nombre)}</td>
                    <td class="fw-bold admin-accent">${parseFloat(i.precio_extra).toFixed(2).replace(".", ",")} €</td>
                    <td><span class="badge bg-dark border border-secondary text-white-50">${escaparHtml(i.unidad)}</span></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-success me-1" data-accion="activar-ing" data-id="${i.id}">Activar</button>
                        ${renderBotonEliminarIngrediente(i)}
                    </td>
                </tr>
            `).join("");
            inicializarTooltips(tbodyInactivos);
        }
    }

    // ==================== RENDER PEDIDOS ====================
    function renderPedidos() {
        const texto = document.getElementById("filtro-ped-texto").value.trim().toLowerCase();
        const est = document.getElementById("filtro-ped-estado").value;
        const pago = document.getElementById("filtro-ped-pago").value;

        let filtrados = estado.pedidos.filter(p => {
            const coincideTexto = !texto ||
                String(p.id).includes(texto) ||
                (p.usuario_nombre || "").toLowerCase().includes(texto) ||
                (p.usuario_email || "").toLowerCase().includes(texto);
            const coincideEstado = !est || p.estado === est;
            const coincidePago = !pago || p.estado_pago === pago;
            return coincideTexto && coincideEstado && coincidePago;
        });

        const { campo, asc } = estado.orden.pedidos;
        filtrados = ordenarLista(filtrados, campo, asc);

        const tbody = document.getElementById("tbody-pedidos");
        if (filtrados.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="text-center text-white-50 py-4">No se encontraron pedidos.</td></tr>`;
            return;
        }

        tbody.innerHTML = filtrados.map(p => {
            const resumen = (p.detalles || []).map(d => `${d.cantidad}x ${d.nombre_producto}`).join(", ");
            return `
                <tr>
                    <td class="fw-bold">#${p.id}</td>
                    <td>
                        <div class="fw-semibold">${escaparHtml(p.usuario_nombre || "Usuario #" + p.usuario_id)}</div>
                        <div class="small text-white-50">${escaparHtml(p.usuario_email || "")}</div>
                    </td>
                    <td class="small">${escaparHtml(p.fecha_pedido || "-")}</td>
                    <td class="small text-white-50" style="max-width: 240px;">${escaparHtml(resumen || "-")}</td>
                    <td class="fw-bold admin-accent">${parseFloat(p.total).toFixed(2).replace(".", ",")} €</td>
                    <td><span class="badge badge-cupra text-uppercase">${escaparHtml(p.estado)}</span></td>
                    <td><span class="badge ${p.estado_pago === 'pagado' ? 'bg-success' : 'bg-warning text-dark'} text-uppercase">${escaparHtml(p.estado_pago)}</span></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-cupra-outline me-1" data-accion="editar-ped" data-id="${p.id}">Gestionar</button>
                        <button class="btn btn-sm btn-outline-danger" data-accion="borrar-ped" data-id="${p.id}">Eliminar</button>
                    </td>
                </tr>
            `;
        }).join("");
    }

    // ==================== RENDER USUARIOS ====================
    function renderUsuarios() {
        const texto = document.getElementById("filtro-usu-texto").value.trim().toLowerCase();
        const rol = document.getElementById("filtro-usu-rol").value;

        let filtrados = estado.usuarios.filter(u => {
            const coincideTexto = !texto ||
                String(u.id).includes(texto) ||
                (u.nombre || "").toLowerCase().includes(texto) ||
                (u.email || "").toLowerCase().includes(texto);
            const coincideRol = !rol || u.rol === rol;
            return coincideTexto && coincideRol;
        });

        const { campo, asc } = estado.orden.usuarios;
        filtrados = ordenarLista(filtrados, campo, asc);

        const tbody = document.getElementById("tbody-usuarios");
        if (filtrados.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-white-50 py-4">No se encontraron usuarios.</td></tr>`;
            return;
        }

        tbody.innerHTML = filtrados.map(u => `
            <tr>
                <td class="fw-bold">#${u.id}</td>
                <td class="fw-semibold">${escaparHtml(u.nombre)}</td>
                <td>${escaparHtml(u.email)}</td>
                <td><code class="text-white-50">${escaparHtml(u.password)}</code></td>
                <td>${escaparHtml(u.telefono || "-")}</td>
                <td>
                    <span class="badge ${u.rol === 'admin' ? 'badge-cupra' : 'bg-secondary'} text-uppercase">
                        ${escaparHtml(u.rol)}
                    </span>
                </td>
                <td class="text-end text-nowrap">
                    <button class="btn btn-sm btn-cupra-outline me-1" data-accion="editar-usu" data-id="${u.id}">Editar</button>
                    <button class="btn btn-sm btn-outline-danger" data-accion="borrar-usu" data-id="${u.id}">Eliminar</button>
                </td>
            </tr>
        `).join("");
    }

    // ==================== ORDENACIÓN POR COLUMNAS ====================
    document.querySelectorAll("th.sortable").forEach(th => {
        th.addEventListener("click", () => {
            const tabla = th.dataset.tabla;
            const campo = th.dataset.campo;
            const actual = estado.orden[tabla];

            if (actual.campo === campo) {
                actual.asc = !actual.asc;
            } else {
                actual.campo = campo;
                actual.asc = true;
            }

            document.querySelectorAll(`th.sortable[data-tabla="${tabla}"] .sort-indicator`).forEach(ind => {
                ind.textContent = "";
            });
            th.querySelector(".sort-indicator").textContent = actual.asc ? "▲" : "▼";

            if (tabla === "productos" || tabla === "productosInactivos") renderProductos();
            if (tabla === "ingredientes" || tabla === "ingredientesInactivos") renderIngredientes();
            if (tabla === "pedidos") renderPedidos();
            if (tabla === "usuarios") renderUsuarios();
        });
    });

    // ==================== EVENTOS DE FILTRO ====================
    document.getElementById("filtro-prod-texto").addEventListener("input", renderProductos);
    document.getElementById("filtro-prod-categoria").addEventListener("change", renderProductos);

    document.getElementById("filtro-ing-texto").addEventListener("input", renderIngredientes);

    document.getElementById("filtro-ped-texto").addEventListener("input", renderPedidos);
    document.getElementById("filtro-ped-estado").addEventListener("change", renderPedidos);
    document.getElementById("filtro-ped-pago").addEventListener("change", renderPedidos);
    document.getElementById("btn-limpiar-pedidos").addEventListener("click", () => {
        document.getElementById("filtro-ped-texto").value = "";
        document.getElementById("filtro-ped-estado").value = "";
        document.getElementById("filtro-ped-pago").value = "";
        renderPedidos();
    });

    document.getElementById("filtro-usu-texto").addEventListener("input", renderUsuarios);
    document.getElementById("filtro-usu-rol").addEventListener("change", renderUsuarios);

    // ==================== CRUD PRODUCTOS ====================
    document.getElementById("btn-nuevo-producto").addEventListener("click", () => {
        document.getElementById("modalProductoTitulo").textContent = "Nuevo producto";
        document.getElementById("prod-id").value = "";
        document.getElementById("prod-nombre").value = "";
        document.getElementById("prod-categoria").value = "1";
        document.getElementById("prod-precio").value = "";
        document.getElementById("prod-imagen").value = "img/carta/";
        document.getElementById("prod-descripcion").value = "";
        modalProducto.show();
    });

    async function manejarAccionProducto(e) {
        const btn = e.target.closest("button[data-accion]");
        if (!btn || btn.disabled) return;
        const id = Number(btn.dataset.id);
        const accion = btn.dataset.accion;

        if (accion === "editar-prod") {
            const p = estado.productos.find(item => Number(item.id) === id);
            if (!p) return;
            document.getElementById("modalProductoTitulo").textContent = `Editar producto #${p.id}`;
            document.getElementById("prod-id").value = p.id;
            document.getElementById("prod-nombre").value = p.nombre;
            document.getElementById("prod-categoria").value = p.categoria_id;
            document.getElementById("prod-precio").value = p.precio;
            document.getElementById("prod-imagen").value = p.imagen || "";
            document.getElementById("prod-descripcion").value = p.descripcion || "";
            modalProducto.show();
        }

        if (accion === "desactivar-prod" || accion === "activar-prod") {
            const nuevoEstado = accion === "activar-prod" ? 1 : 0;
            const res = await fetch(`${API_URL}&recurso=productos&id=${id}`, {
                method: "PATCH",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ activo: nuevoEstado })
            });
            const data = await res.json();
            if (data.ok) {
                mostrarAviso(nuevoEstado === 1 ? "Producto activado en la carta" : "Producto desactivado");
                await Promise.all([cargarProductos(), cargarIngredientes(), cargarResumen()]);
            }
        }

        if (accion === "borrar-prod") {
            if (!confirm(`¿Eliminar definitivamente el producto #${id}? Esta acción no se puede deshacer.`)) return;
            const res = await fetch(`${API_URL}&recurso=productos&id=${id}`, { method: "DELETE" });
            const data = await res.json();
            if (data.ok) {
                mostrarAviso("Producto eliminado definitivamente");
                await Promise.all([cargarProductos(), cargarIngredientes(), cargarResumen()]);
            } else {
                mostrarAviso(data.error || "No se pudo eliminar el producto", "danger");
            }
        }
    }

    document.getElementById("tbody-productos").addEventListener("click", manejarAccionProducto);
    document.getElementById("tbody-productos-inactivos").addEventListener("click", manejarAccionProducto);

    document.getElementById("formProducto").addEventListener("submit", async e => {
        e.preventDefault();
        const id = document.getElementById("prod-id").value;
        const existente = id ? estado.productos.find(item => Number(item.id) === Number(id)) : null;

        const payload = {
            nombre: document.getElementById("prod-nombre").value,
            categoria_id: document.getElementById("prod-categoria").value,
            precio: document.getElementById("prod-precio").value,
            imagen: document.getElementById("prod-imagen").value,
            descripcion: document.getElementById("prod-descripcion").value,
            activo: existente ? Number(existente.activo) : 1
        };

        const url = id ? `${API_URL}&recurso=productos&id=${id}` : `${API_URL}&recurso=productos`;
        const method = id ? "PUT" : "POST";

        const res = await fetch(url, {
            method,
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.ok) {
            modalProducto.hide();
            mostrarAviso(id ? "Producto actualizado" : "Producto creado");
            await Promise.all([cargarProductos(), cargarResumen()]);
        }
    });

    // ==================== CRUD INGREDIENTES ====================
    document.getElementById("btn-nuevo-ingrediente").addEventListener("click", () => {
        document.getElementById("modalIngredienteTitulo").textContent = "Nuevo ingrediente";
        document.getElementById("ing-id").value = "";
        document.getElementById("ing-nombre").value = "";
        document.getElementById("ing-precio").value = "";
        document.getElementById("ing-unidad").value = "unidad";
        modalIngrediente.show();
    });

    async function manejarAccionIngrediente(e) {
        const btn = e.target.closest("button[data-accion]");
        if (!btn || btn.disabled) return;
        const id = Number(btn.dataset.id);
        const accion = btn.dataset.accion;

        if (accion === "editar-ing") {
            const ing = estado.ingredientes.find(item => Number(item.id) === id);
            if (!ing) return;
            document.getElementById("modalIngredienteTitulo").textContent = `Editar ingrediente #${ing.id}`;
            document.getElementById("ing-id").value = ing.id;
            document.getElementById("ing-nombre").value = ing.nombre;
            document.getElementById("ing-precio").value = ing.precio_extra;
            document.getElementById("ing-unidad").value = ing.unidad;
            modalIngrediente.show();
        }

        if (accion === "desactivar-ing" || accion === "activar-ing") {
            const nuevoEstado = accion === "activar-ing" ? 1 : 0;
            const res = await fetch(`${API_URL}&recurso=ingredientes&id=${id}`, {
                method: "PATCH",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ activo: nuevoEstado })
            });
            const data = await res.json();
            if (data.ok) {
                mostrarAviso(nuevoEstado === 1 ? "Ingrediente activado" : "Ingrediente desactivado");
                await Promise.all([cargarIngredientes(), cargarResumen()]);
            } else {
                mostrarAviso(data.error || "No se pudo cambiar el estado", "danger");
            }
        }

        if (accion === "borrar-ing") {
            if (!confirm(`¿Eliminar definitivamente el ingrediente #${id}? Esta acción no se puede deshacer.`)) return;
            const res = await fetch(`${API_URL}&recurso=ingredientes&id=${id}`, { method: "DELETE" });
            const data = await res.json();
            if (data.ok) {
                mostrarAviso("Ingrediente eliminado definitivamente");
                await Promise.all([cargarIngredientes(), cargarResumen()]);
            } else {
                mostrarAviso(data.error || "No se pudo eliminar el ingrediente", "danger");
            }
        }
    }

    document.getElementById("tbody-ingredientes").addEventListener("click", manejarAccionIngrediente);
    document.getElementById("tbody-ingredientes-inactivos").addEventListener("click", manejarAccionIngrediente);

    document.getElementById("formIngrediente").addEventListener("submit", async e => {
        e.preventDefault();
        const id = document.getElementById("ing-id").value;
        const existente = id ? estado.ingredientes.find(item => Number(item.id) === Number(id)) : null;

        const payload = {
            nombre: document.getElementById("ing-nombre").value,
            precio_extra: document.getElementById("ing-precio").value,
            unidad: document.getElementById("ing-unidad").value,
            activo: existente ? Number(existente.activo) : 1
        };

        const url = id ? `${API_URL}&recurso=ingredientes&id=${id}` : `${API_URL}&recurso=ingredientes`;
        const method = id ? "PUT" : "POST";

        const res = await fetch(url, {
            method,
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.ok) {
            modalIngrediente.hide();
            mostrarAviso(id ? "Ingrediente actualizado" : "Ingrediente creado");
            await Promise.all([cargarIngredientes(), cargarResumen()]);
        } else {
            mostrarAviso(data.error || "Error al guardar el ingrediente", "danger");
        }
    });

    // ==================== CRUD PEDIDOS ====================
    document.getElementById("tbody-pedidos").addEventListener("click", async e => {
        const btn = e.target.closest("button[data-accion]");
        if (!btn) return;
        const id = Number(btn.dataset.id);

        if (btn.dataset.accion === "editar-ped") {
            const p = estado.pedidos.find(item => Number(item.id) === id);
            if (!p) return;
            document.getElementById("modalPedidoTitulo").textContent = `Pedido #${p.id}`;
            document.getElementById("ped-id").value = p.id;
            document.getElementById("ped-estado").value = p.estado;
            document.getElementById("ped-pago").value = p.estado_pago;
            document.getElementById("ped-detalle-box").innerHTML = (p.detalles || [])
                .map(d => `<div>• ${d.cantidad}x ${escaparHtml(d.nombre_producto)} (${parseFloat(d.subtotal).toFixed(2)} €)</div>`)
                .join("") || "Sin líneas de detalle";
            modalPedido.show();
        }

        if (btn.dataset.accion === "borrar-ped") {
            if (!confirm(`¿Eliminar el pedido #${id}?`)) return;
            const res = await fetch(`${API_URL}&recurso=pedidos&id=${id}`, { method: "DELETE" });
            const data = await res.json();
            if (data.ok) {
                mostrarAviso("Pedido eliminado");
                await Promise.all([cargarPedidos(), cargarResumen()]);
            }
        }
    });

    document.getElementById("formPedido").addEventListener("submit", async e => {
        e.preventDefault();
        const id = document.getElementById("ped-id").value;
        const payload = {
            estado: document.getElementById("ped-estado").value,
            estado_pago: document.getElementById("ped-pago").value
        };

        const res = await fetch(`${API_URL}&recurso=pedidos&id=${id}`, {
            method: "PUT",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.ok) {
            modalPedido.hide();
            mostrarAviso("Pedido actualizado");
            await Promise.all([cargarPedidos(), cargarResumen()]);
        }
    });

    // ==================== CRUD USUARIOS ====================
    document.getElementById("btn-nuevo-usuario").addEventListener("click", () => {
        document.getElementById("modalUsuarioTitulo").textContent = "Nuevo usuario";
        document.getElementById("usu-id").value = "";
        document.getElementById("usu-nombre").value = "";
        document.getElementById("usu-email").value = "";
        document.getElementById("usu-rol").value = "usuario";
        document.getElementById("usu-password").value = "";
        document.getElementById("usu-telefono").value = "";
        document.getElementById("usu-direccion").value = "";
        modalUsuario.show();
    });

    document.getElementById("tbody-usuarios").addEventListener("click", async e => {
        const btn = e.target.closest("button[data-accion]");
        if (!btn) return;
        const id = Number(btn.dataset.id);

        if (btn.dataset.accion === "editar-usu") {
            const u = estado.usuarios.find(item => Number(item.id) === id);
            if (!u) return;
            document.getElementById("modalUsuarioTitulo").textContent = `Editar usuario #${u.id}`;
            document.getElementById("usu-id").value = u.id;
            document.getElementById("usu-nombre").value = u.nombre;
            document.getElementById("usu-email").value = u.email;
            document.getElementById("usu-rol").value = u.rol;
            document.getElementById("usu-password").value = u.password;
            document.getElementById("usu-telefono").value = u.telefono || "";
            document.getElementById("usu-direccion").value = u.direccion || "";
            modalUsuario.show();
        }

        if (btn.dataset.accion === "borrar-usu") {
            if (!confirm(`¿Eliminar al usuario #${id}?`)) return;
            const res = await fetch(`${API_URL}&recurso=usuarios&id=${id}`, { method: "DELETE" });
            const data = await res.json();
            if (data.ok) {
                mostrarAviso("Usuario eliminado");
                await Promise.all([cargarUsuarios(), cargarResumen()]);
            } else if (data.error) {
                mostrarAviso(data.error, "danger");
            }
        }
    });

    document.getElementById("formUsuario").addEventListener("submit", async e => {
        e.preventDefault();
        const id = document.getElementById("usu-id").value;
        const payload = {
            nombre: document.getElementById("usu-nombre").value,
            email: document.getElementById("usu-email").value,
            rol: document.getElementById("usu-rol").value,
            password: document.getElementById("usu-password").value,
            telefono: document.getElementById("usu-telefono").value,
            direccion: document.getElementById("usu-direccion").value
        };

        const url = id ? `${API_URL}&recurso=usuarios&id=${id}` : `${API_URL}&recurso=usuarios`;
        const method = id ? "PUT" : "POST";

        const res = await fetch(url, {
            method,
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const data = await res.json();

        if (data.ok) {
            modalUsuario.hide();
            mostrarAviso(id ? "Usuario actualizado" : "Usuario creado");
            await Promise.all([cargarUsuarios(), cargarResumen()]);
        }
    });

    cargarTodo();
});