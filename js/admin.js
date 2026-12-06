// ==================== CLASE 1: SERVICIO API ====================
class AdminApiService {
    constructor(baseUrl) {
        this.baseUrl = baseUrl;
    }

    async get(recurso) {
        const res = await fetch(`${this.baseUrl}&recurso=${recurso}`);
        return await res.json();
    }

    async save(recurso, payload, id = "") {
        const url = id ? `${this.baseUrl}&recurso=${recurso}&id=${id}` : `${this.baseUrl}&recurso=${recurso}`;
        const method = id ? "PUT" : "POST";
        const res = await fetch(url, {
            method,
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        return await res.json();
    }

    async patch(recurso, id, payload) {
        const res = await fetch(`${this.baseUrl}&recurso=${recurso}&id=${id}`, {
            method: "PATCH",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        return await res.json();
    }

    async delete(recurso, id) {
        const res = await fetch(`${this.baseUrl}&recurso=${recurso}&id=${id}`, {
            method: "DELETE"
        });
        return await res.json();
    }
}

// ==================== CLASE 2: ESTADO Y ORDENACIÓN ====================
class AdminState {
    constructor() {
        this.pedidos = [];
        this.productos = [];
        this.menus = [];
        this.ingredientes = [];
        this.usuarios = [];

        this.orden = {
            pedidos: { campo: "id", asc: false },
            productos: { campo: "id", asc: true },
            productosInactivos: { campo: "id", asc: true },
            menus: { campo: "id", asc: true },
            menusInactivos: { campo: "id", asc: true },
            ingredientes: { campo: "id", asc: true },
            ingredientesInactivos: { campo: "id", asc: true },
            usuarios: { campo: "id", asc: true }
        };
    }

    ordenar(lista, tabla) {
        const { campo, asc } = this.orden[tabla];
        return [...lista].sort((a, b) => {
            let valA = a[campo];
            let valB = b[campo];

            if (!isNaN(parseFloat(valA)) && isFinite(valA) && !isNaN(parseFloat(valB)) && isFinite(valB)) {
                valA = parseFloat(valA);
                valB = parseFloat(valB);
            } else {
                valA = String(valA ?? "").toLowerCase();
                valB = String(valB ?? "").toLowerCase();
            }

            if (valA < valB) return asc ? -1 : 1;
            if (valA > valB) return asc ? 1 : -1;
            return 0;
        });
    }
}

// ==================== CLASE 3: GESTIÓN DE VISTAS ====================
class AdminView {
    constructor() {
        this.alertBox = document.getElementById("admin-alert");
        this.modales = {
            producto: new bootstrap.Modal(document.getElementById("modalProducto")),
            menu: new bootstrap.Modal(document.getElementById("modalMenu")),
            ingrediente: new bootstrap.Modal(document.getElementById("modalIngrediente")),
            pedido: new bootstrap.Modal(document.getElementById("modalPedido")),
            usuario: new bootstrap.Modal(document.getElementById("modalUsuario"))
        };
    }

    escapeHtml(str) {
        return String(str ?? "")
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;");
    }

    mostrarAlerta(mensaje, tipo = "success") {
        this.alertBox.className = `alert alert-${tipo} py-2 px-3 m-0`;
        this.alertBox.textContent = mensaje;
        this.alertBox.classList.remove("d-none");
        setTimeout(() => this.alertBox.classList.add("d-none"), 3500);
    }

    actualizarIndicadoresOrden(tabla, asc) {
        document.querySelectorAll(`th.sortable[data-tabla="${tabla}"] .sort-indicator`).forEach(ind => {
            ind.textContent = "";
        });
        const activeTh = document.querySelector(`th.sortable[data-tabla="${tabla}"][data-campo] .sort-indicator`);
        if (activeTh) activeTh.textContent = asc ? "▲" : "▼";
    }

    renderResumen(data) {
        document.getElementById("kpi-ingresos").textContent = `${Number(data.ingresos || 0).toFixed(2).replace(".", ",")} €`;
        document.getElementById("kpi-pedidos").textContent = data.pedidos ?? 0;
        document.getElementById("kpi-productos").textContent = data.productos ?? 0;
        document.getElementById("kpi-menus").textContent = data.menus ?? 0;
        document.getElementById("kpi-ingredientes").textContent = data.ingredientes ?? 0;
        document.getElementById("kpi-usuarios").textContent = data.usuarios ?? 0;
    }

    renderProductos(activos, inactivos) {
        document.getElementById("count-productos").textContent = activos.length;
        document.getElementById("count-productos-inactivos").textContent = inactivos.length;
        document.getElementById("bloque-productos-inactivos").classList.toggle("d-none", inactivos.length === 0);

        document.getElementById("tbody-productos").innerHTML = activos.map(p => `
            <tr>
                <td>#${p.id}</td>
                <td><img src="${this.escapeHtml(p.imagen || 'img/carta/formentor-vz.webp')}" alt="" style="width:45px;height:45px;object-fit:contain;"></td>
                <td class="fw-semibold">${this.escapeHtml(p.nombre)}</td>
                <td>${this.escapeHtml(p.categoria_nombre || "")}</td>
                <td class="fw-bold admin-accent">${Number(p.precio).toFixed(2).replace(".", ",")} €</td>
                <td class="text-end text-nowrap">
                    <button class="btn btn-sm btn-outline-light btn-editar-producto" data-id="${p.id}">Editar</button>
                    <button class="btn btn-sm btn-outline-warning btn-toggle-producto" data-id="${p.id}" data-activo="0">Desactivar</button>
                    <button class="btn btn-sm btn-outline-danger btn-eliminar-producto" data-id="${p.id}">Eliminar</button>
                </td>
            </tr>
        `).join("");

        document.getElementById("tbody-productos-inactivos").innerHTML = inactivos.map(p => `
            <tr>
                <td>#${p.id}</td>
                <td><img src="${this.escapeHtml(p.imagen || 'img/carta/formentor-vz.webp')}" alt="" style="width:45px;height:45px;object-fit:contain;"></td>
                <td class="fw-semibold">${this.escapeHtml(p.nombre)}</td>
                <td>${this.escapeHtml(p.categoria_nombre || "")}</td>
                <td>${Number(p.precio).toFixed(2).replace(".", ",")} €</td>
                <td class="text-end text-nowrap">
                    <button class="btn btn-sm btn-outline-light btn-editar-producto" data-id="${p.id}">Editar</button>
                    <button class="btn btn-sm btn-outline-success btn-toggle-producto" data-id="${p.id}" data-activo="1">Activar</button>
                    <button class="btn btn-sm btn-outline-danger btn-eliminar-producto" data-id="${p.id}">Eliminar</button>
                </td>
            </tr>
        `).join("");
    }

    renderListaIngredientesProducto(disponibles, seleccionados, categoria, filtro) {
        const lista = document.getElementById("prod-ingredientes-lista");

        if (categoria === 4) {
            lista.innerHTML = `<span class="text-white-50 small">Las bebidas no se pueden personalizar.</span>`;
            return;
        }

        if (!disponibles.length) {
            lista.innerHTML = `<span class="text-white-50 small">${filtro
                ? "No hay ingredientes que coincidan con el filtro."
                : "No hay ingredientes disponibles para esta categoría."}</span>`;
            return;
        }

        lista.innerHTML = disponibles.map(i => `
            <label class="prod-ingrediente-item">
                <input type="checkbox" value="${i.id}" ${seleccionados.has(String(i.id)) ? "checked" : ""}>
                <span>${this.escapeHtml(i.nombre)}</span>
                <small>+${Number(i.precio_extra).toFixed(2).replace(".", ",")} €</small>
            </label>
        `).join("");
    }

    formatearComposicionMenu(categorias) {
        if (!categorias || categorias.length === 0) return "-";
        return categorias.map(c => `${c.cantidad}x ${this.escapeHtml(c.categoria_nombre)}`).join(" · ");
    }

    renderMenus(activos, inactivos) {
        document.getElementById("count-menus").textContent = activos.length;
        document.getElementById("count-menus-inactivos").textContent = inactivos.length;
        document.getElementById("bloque-menus-inactivos").classList.toggle("d-none", inactivos.length === 0);

        const renderFila = (m, esActivo) => {
            const puedeEliminar = Number(m.puede_eliminar) === 1;
            return `
                <tr>
                    <td>#${m.id}</td>
                    <td><img src="${this.escapeHtml(m.imagen || 'img/carta/formentor-vz.webp')}" alt="" style="width:45px;height:45px;object-fit:contain;"></td>
                    <td>
                        <div class="fw-semibold">${this.escapeHtml(m.nombre)}</div>
                        <small class="text-white-50">${this.escapeHtml(m.descripcion || "")}</small>
                    </td>
                    <td><small>${this.formatearComposicionMenu(m.categorias)}</small></td>
                    <td class="fw-bold admin-accent">${Number(m.precio).toFixed(2).replace(".", ",")} €</td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-light btn-editar-menu" data-id="${m.id}">Editar</button>
                        ${esActivo
                            ? `<button class="btn btn-sm btn-outline-warning btn-toggle-menu" data-id="${m.id}" data-activo="0">Desactivar</button>`
                            : `<button class="btn btn-sm btn-outline-success btn-toggle-menu" data-id="${m.id}" data-activo="1">Activar</button>`
                        }
                        <button class="btn btn-sm btn-outline-danger btn-eliminar-menu" data-id="${m.id}"
                            ${!puedeEliminar ? 'disabled title="Aparece en pedidos realizados. Usa Desactivar."' : ''}>
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
        };

        document.getElementById("tbody-menus").innerHTML = activos.map(m => renderFila(m, true)).join("");
        document.getElementById("tbody-menus-inactivos").innerHTML = inactivos.map(m => renderFila(m, false)).join("");
    }

    renderIngredientes(activos, inactivos) {
        document.getElementById("count-ingredientes").textContent = activos.length;
        document.getElementById("count-ingredientes-inactivos").textContent = inactivos.length;
        document.getElementById("bloque-ingredientes-inactivos").classList.toggle("d-none", inactivos.length === 0);

        document.getElementById("tbody-ingredientes").innerHTML = activos.map(i => {
            const enProdsActivos = Number(i.productos_activos) > 0;
            const puedeEliminar = Number(i.puede_eliminar) === 1;
            const motivoBloqueo = `Asociado a ${i.productos_activos} producto(s) activo(s)`;

            return `
                <tr>
                    <td>#${i.id}</td>
                    <td class="fw-semibold">${this.escapeHtml(i.nombre)}</td>
                    <td class="fw-bold admin-accent">+${Number(i.precio_extra).toFixed(2).replace(".", ",")} €</td>
                    <td>${this.escapeHtml(i.unidad)}</td>
                    <td>
                        ${enProdsActivos
                            ? `<span class="badge bg-info text-dark">${i.productos_activos} producto(s)</span>`
                            : `<span class="text-white-50 small">Ninguno</span>`}
                    </td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-light btn-editar-ingrediente" data-id="${i.id}">Editar</button>
                        <button class="btn btn-sm btn-outline-warning btn-toggle-ingrediente" data-id="${i.id}" data-activo="0"
                            ${enProdsActivos ? `disabled title="${this.escapeHtml(motivoBloqueo)}"` : ""}>Desactivar</button>
                        <button class="btn btn-sm btn-outline-danger btn-eliminar-ingrediente" data-id="${i.id}"
                            ${!puedeEliminar ? `disabled title="${this.escapeHtml(enProdsActivos ? motivoBloqueo : 'Aparece en pedidos realizados')}"` : ""}>
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
        }).join("");

        document.getElementById("tbody-ingredientes-inactivos").innerHTML = inactivos.map(i => {
            const puedeEliminar = Number(i.puede_eliminar) === 1;
            return `
                <tr>
                    <td>#${i.id}</td>
                    <td class="fw-semibold">${this.escapeHtml(i.nombre)}</td>
                    <td class="fw-bold admin-accent">+${Number(i.precio_extra).toFixed(2).replace(".", ",")} €</td>
                    <td>${this.escapeHtml(i.unidad)}</td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-light btn-editar-ingrediente" data-id="${i.id}">Editar</button>
                        <button class="btn btn-sm btn-outline-success btn-toggle-ingrediente" data-id="${i.id}" data-activo="1">Activar</button>
                        <button class="btn btn-sm btn-outline-danger btn-eliminar-ingrediente" data-id="${i.id}"
                            ${!puedeEliminar ? 'disabled title="Aparece en pedidos realizados"' : ""}>
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
        }).join("");
    }

    renderPedidos(filtrados) {
        document.getElementById("count-pedidos").textContent = filtrados.length;

        document.getElementById("tbody-pedidos").innerHTML = filtrados.map(p => {
            const resumenProds = (p.detalles || [])
                .map(d => `${d.cantidad}x ${this.escapeHtml(d.nombre_producto)}`)
                .join("<br>");

            return `
                <tr>
                    <td class="fw-bold">#${p.id}</td>
                    <td>
                        <div class="fw-semibold">${this.escapeHtml(p.usuario_nombre || "Usuario #" + p.usuario_id)}</div>
                        <small class="text-white-50">${this.escapeHtml(p.usuario_email || "")}</small>
                    </td>
                    <td><small>${this.escapeHtml(p.fecha_pedido)}</small></td>
                    <td><small class="text-white-50">${resumenProds || "-"}</small></td>
                    <td class="fw-bold admin-accent">${Number(p.total).toFixed(2).replace(".", ",")} €</td>
                    <td><span class="badge bg-secondary">${this.escapeHtml(p.estado)}</span></td>
                    <td><span class="badge ${p.estado_pago === 'pagado' ? 'bg-success' : 'bg-warning text-dark'}">${this.escapeHtml(p.estado_pago)}</span></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-light btn-gestionar-pedido" data-id="${p.id}">Gestionar</button>
                        <button class="btn btn-sm btn-outline-danger btn-eliminar-pedido" data-id="${p.id}">Eliminar</button>
                    </td>
                </tr>
            `;
        }).join("");
    }

    renderUsuarios(filtrados) {
        document.getElementById("count-usuarios").textContent = filtrados.length;

        document.getElementById("tbody-usuarios").innerHTML = filtrados.map(u => `
            <tr>
                <td>#${u.id}</td>
                <td class="fw-semibold">${this.escapeHtml(u.nombre)}</td>
                <td>${this.escapeHtml(u.email)}</td>
                <td><span class="text-white-50">••••••••</span></td>
                <td>${this.escapeHtml(u.telefono || "-")}</td>
                <td>
                    <span class="badge ${u.rol === 'admin' ? 'bg-warning text-dark' : 'bg-secondary'}">
                        ${this.escapeHtml(u.rol)}
                    </span>
                </td>
                <td class="text-end text-nowrap">
                    <button class="btn btn-sm btn-outline-light btn-editar-usuario" data-id="${u.id}">Editar</button>
                    <button class="btn btn-sm btn-outline-danger btn-eliminar-usuario" data-id="${u.id}">Eliminar</button>
                </td>
            </tr>
        `).join("");
    }
}

// ==================== INICIALIZACIÓN Y CONTROL DE EVENTOS ====================
document.addEventListener("DOMContentLoaded", () => {
    const api = new AdminApiService("index.php?controller=admin&action=api");
    const state = new AdminState();
    const view = new AdminView();

    document.querySelectorAll("th.sortable").forEach(th => {
        th.addEventListener("click", () => {
            const tabla = th.dataset.tabla;
            const campo = th.dataset.campo;
            if (state.orden[tabla].campo === campo) {
                state.orden[tabla].asc = !state.orden[tabla].asc;
            } else {
                state.orden[tabla].campo = campo;
                state.orden[tabla].asc = true;
            }

            document.querySelectorAll(`th.sortable[data-tabla="${tabla}"] .sort-indicator`).forEach(ind => {
                ind.textContent = "";
            });
            const indicator = th.querySelector(".sort-indicator");
            if (indicator) indicator.textContent = state.orden[tabla].asc ? "▲" : "▼";

            if (tabla === "pedidos") renderPedidos();
            if (tabla === "productos" || tabla === "productosInactivos") renderProductos();
            if (tabla === "menus" || tabla === "menusInactivos") renderMenus();
            if (tabla === "ingredientes" || tabla === "ingredientesInactivos") renderIngredientes();
            if (tabla === "usuarios") renderUsuarios();
        });
    });

    // ==================== RESUMEN ====================
    async function cargarResumen() {
        const data = await api.get("resumen");
        view.renderResumen(data);
    }

    // ==================== PRODUCTOS ====================
    async function cargarProductos() {
        state.productos = await api.get("productos");
        renderProductos();
    }

    function renderProductos() {
        const texto = document.getElementById("filtro-prod-texto").value.toLowerCase().trim();
        const catFiltro = document.getElementById("filtro-prod-categoria").value;

        const filtrarBase = (p) => {
            const coincideTexto = !texto ||
                String(p.id).includes(texto) ||
                (p.nombre || "").toLowerCase().includes(texto);
            const coincideCat = !catFiltro || String(p.categoria_id) === String(catFiltro);
            return coincideTexto && coincideCat;
        };

        const activos = state.ordenar(state.productos.filter(p => Number(p.activo) === 1 && filtrarBase(p)), "productos");
        const inactivos = state.ordenar(state.productos.filter(p => Number(p.activo) === 0 && filtrarBase(p)), "productosInactivos");
        view.renderProductos(activos, inactivos);
    }

    document.getElementById("filtro-prod-texto").addEventListener("input", renderProductos);
    document.getElementById("filtro-prod-categoria").addEventListener("change", renderProductos);

    // ---- Personalización de productos ----
    let seleccionIngredientesProducto = new Set();
    let personalizableTocado = false;

    function categoriasIngrediente(ingrediente) {
        if (Array.isArray(ingrediente.categorias)) {
            return ingrediente.categorias.map(Number);
        }

        const id = Number(ingrediente.id);
        if (id >= 100) return [1, 2, 3];

        const categorias = [];
        if (id >= 1 && id <= 66) categorias.push(1);
        if ((id >= 30 && id <= 44) || (id >= 67 && id <= 81)) categorias.push(2);
        if (id >= 82 && id <= 99) categorias.push(3);
        return categorias;
    }

    function ingredientesDeCategoria(categoria) {
        return state.ingredientes
            .filter(i => Number(i.activo) === 1)
            .filter(i => categoriasIngrediente(i).includes(Number(categoria)));
    }

    function depurarSeleccionProducto() {
        const categoria = Number(document.getElementById("prod-categoria").value);
        if (categoria === 4) {
            seleccionIngredientesProducto.clear();
            return;
        }

        const permitidos = new Set(ingredientesDeCategoria(categoria).map(i => String(i.id)));
        seleccionIngredientesProducto = new Set(
            Array.from(seleccionIngredientesProducto).filter(id => permitidos.has(String(id)))
        );
    }

    function pintarIngredientesProducto() {
        const categoria = Number(document.getElementById("prod-categoria").value);
        const filtro = document.getElementById("prod-ingredientes-filtro").value.toLowerCase().trim();
        const disponibles = ingredientesDeCategoria(categoria).filter(i => !filtro ||
            String(i.id).includes(filtro) ||
            (i.nombre || "").toLowerCase().includes(filtro));

        view.renderListaIngredientesProducto(disponibles, seleccionIngredientesProducto, categoria, filtro);
    }

    function renderIngredientesProducto(seleccionados) {
        seleccionIngredientesProducto = new Set((seleccionados || []).map(String));
        depurarSeleccionProducto();
        pintarIngredientesProducto();
    }

    function actualizarEstadoPersonalizableProducto() {
        const categoria = Number(document.getElementById("prod-categoria").value);
        const esBebida = categoria === 4;
        const toggle = document.getElementById("prod-personalizable");

        document.getElementById("prod-personalizable-wrap").classList.toggle("d-none", esBebida);
        toggle.disabled = esBebida;
        if (esBebida) {
            toggle.checked = false;
        }

        document.getElementById("prod-ingredientes-wrap").classList.toggle("d-none", esBebida || !toggle.checked);
        if (!esBebida && toggle.checked) {
            pintarIngredientesProducto();
        }
    }

    document.getElementById("prod-categoria").addEventListener("change", () => {
        const categoria = Number(document.getElementById("prod-categoria").value);
        const esNuevo = document.getElementById("prod-id").value === "";
        const toggle = document.getElementById("prod-personalizable");

        if (categoria === 4) {
            toggle.checked = false;
        } else if (esNuevo && !personalizableTocado) {
            toggle.checked = categoria === 1;
        }

        depurarSeleccionProducto();
        actualizarEstadoPersonalizableProducto();
    });

    document.getElementById("prod-personalizable").addEventListener("change", () => {
        personalizableTocado = true;
        actualizarEstadoPersonalizableProducto();
    });
    document.getElementById("prod-ingredientes-filtro").addEventListener("input", pintarIngredientesProducto);
    document.getElementById("prod-ingredientes-lista").addEventListener("change", (e) => {
        const checkbox = e.target.closest('input[type="checkbox"]');
        if (!checkbox) return;

        if (checkbox.checked) {
            seleccionIngredientesProducto.add(checkbox.value);
        } else {
            seleccionIngredientesProducto.delete(checkbox.value);
        }
    });

    document.getElementById("btn-nuevo-producto").addEventListener("click", async () => {
        document.getElementById("modalProductoTitulo").textContent = "Nuevo producto";
        document.getElementById("formProducto").reset();
        document.getElementById("prod-id").value = "";
        document.getElementById("prod-ingredientes-filtro").value = "";
        personalizableTocado = false;

        if (state.ingredientes.length === 0) {
            await cargarIngredientes();
        }

        const categoria = Number(document.getElementById("prod-categoria").value);
        document.getElementById("prod-personalizable").checked = categoria === 1;
        renderIngredientesProducto([]);
        actualizarEstadoPersonalizableProducto();
        view.modales.producto.show();
    });

    document.getElementById("formProducto").addEventListener("submit", async (e) => {
        e.preventDefault();
        const id = document.getElementById("prod-id").value;
        const existente = id ? state.productos.find(item => String(item.id) === String(id)) : null;
        const categoria = Number(document.getElementById("prod-categoria").value);
        depurarSeleccionProducto();
        const personalizable = categoria !== 4 && document.getElementById("prod-personalizable").checked ? 1 : 0;

        const payload = {
            nombre: document.getElementById("prod-nombre").value.trim(),
            categoria_id: document.getElementById("prod-categoria").value,
            precio: document.getElementById("prod-precio").value,
            imagen: document.getElementById("prod-imagen").value.trim(),
            descripcion: document.getElementById("prod-descripcion").value.trim(),
            activo: existente ? Number(existente.activo) : 1,
            personalizable,
            ingredientes: personalizable === 1 ? Array.from(seleccionIngredientesProducto).map(Number) : []
        };

        const data = await api.save("productos", payload, id);
        if (data.ok) {
            view.modales.producto.hide();
            view.mostrarAlerta(id ? "Producto actualizado correctamente." : "Producto creado correctamente.");
            await cargarProductos();
            await cargarIngredientes();
            await cargarResumen();
        } else {
            view.mostrarAlerta(data.error || "No se pudo guardar el producto.", "danger");
        }
    });

    async function manejarAccionesProducto(e) {
        const btnEditar = e.target.closest(".btn-editar-producto");
        const btnToggle = e.target.closest(".btn-toggle-producto");
        const btnEliminar = e.target.closest(".btn-eliminar-producto");

        if (btnEditar) {
            const p = state.productos.find(item => String(item.id) === String(btnEditar.dataset.id));
            if (!p) return;

            document.getElementById("modalProductoTitulo").textContent = `Editar producto #${p.id}`;
            document.getElementById("prod-id").value = p.id;
            document.getElementById("prod-nombre").value = p.nombre;
            document.getElementById("prod-categoria").value = p.categoria_id;
            document.getElementById("prod-precio").value = p.precio;
            document.getElementById("prod-imagen").value = p.imagen || "";
            document.getElementById("prod-descripcion").value = p.descripcion || "";
            document.getElementById("prod-personalizable").checked = Number(p.personalizable) === 1;
            document.getElementById("prod-ingredientes-filtro").value = "";
            personalizableTocado = true;

            if (state.ingredientes.length === 0) {
                await cargarIngredientes();
            }

            const idsIngredientes = String(p.ingredientes_ids || "")
                .split(",")
                .filter(idIngrediente => idIngrediente !== "");
            renderIngredientesProducto(idsIngredientes);
            actualizarEstadoPersonalizableProducto();
            view.modales.producto.show();
        }

        if (btnToggle) {
            const id = btnToggle.dataset.id;
            const activo = Number(btnToggle.dataset.activo);
            const data = await api.patch("productos", id, { activo });
            if (data.ok) {
                view.mostrarAlerta(activo === 1 ? "Producto activado en la carta." : "Producto desactivado de la carta.");
                await cargarProductos();
                await cargarIngredientes();
                await cargarResumen();
            }
        }

        if (btnEliminar) {
            const id = btnEliminar.dataset.id;
            if (!confirm(`¿Seguro que quieres eliminar el producto #${id}?`)) return;

            const data = await api.delete("productos", id);
            if (data.ok) {
                view.mostrarAlerta("Producto eliminado.", "warning");
                await cargarProductos();
                await cargarIngredientes();
                await cargarResumen();
            } else {
                view.mostrarAlerta(data.error || "No se pudo eliminar el producto.", "danger");
            }
        }
    }

    document.getElementById("tbody-productos").addEventListener("click", manejarAccionesProducto);
    document.getElementById("tbody-productos-inactivos").addEventListener("click", manejarAccionesProducto);

    // ==================== OFERTAS / MENÚS ====================
    async function cargarMenus() {
        state.menus = await api.get("menus");
        renderMenus();
    }

    function renderMenus() {
        const texto = document.getElementById("filtro-menu-texto").value.toLowerCase().trim();
        const filtrarBase = (m) => !texto ||
            String(m.id).includes(texto) ||
            (m.nombre || "").toLowerCase().includes(texto) ||
            (m.descripcion || "").toLowerCase().includes(texto);

        const activos = state.ordenar(state.menus.filter(m => Number(m.activo) === 1 && filtrarBase(m)), "menus");
        const inactivos = state.ordenar(state.menus.filter(m => Number(m.activo) === 0 && filtrarBase(m)), "menusInactivos");
        view.renderMenus(activos, inactivos);
    }

    document.getElementById("filtro-menu-texto").addEventListener("input", renderMenus);

    document.getElementById("btn-nuevo-menu").addEventListener("click", () => {
        document.getElementById("modalMenuTitulo").textContent = "Nueva oferta / menú";
        document.getElementById("formMenu").reset();
        document.getElementById("menu-id").value = "";
        document.getElementById("menu-cat-1").value = 1;
        document.getElementById("menu-cat-2").value = 1;
        document.getElementById("menu-cat-3").value = 0;
        document.getElementById("menu-cat-4").value = 1;
        view.modales.menu.show();
    });

    document.getElementById("formMenu").addEventListener("submit", async (e) => {
        e.preventDefault();
        const id = document.getElementById("menu-id").value;
        const existente = id ? state.menus.find(item => String(item.id) === String(id)) : null;

        const payload = {
            nombre: document.getElementById("menu-nombre").value.trim(),
            precio: document.getElementById("menu-precio").value,
            imagen: document.getElementById("menu-imagen").value.trim(),
            descripcion: document.getElementById("menu-descripcion").value.trim(),
            activo: existente ? Number(existente.activo) : 1,
            categorias: {
                1: parseInt(document.getElementById("menu-cat-1").value || "0", 10),
                2: parseInt(document.getElementById("menu-cat-2").value || "0", 10),
                3: parseInt(document.getElementById("menu-cat-3").value || "0", 10),
                4: parseInt(document.getElementById("menu-cat-4").value || "0", 10)
            }
        };

        const data = await api.save("menus", payload, id);
        if (data.ok) {
            view.modales.menu.hide();
            view.mostrarAlerta(id ? "Oferta actualizada correctamente." : "Oferta creada correctamente.");
            await cargarMenus();
            await cargarResumen();
        } else {
            view.mostrarAlerta(data.error || "No se pudo guardar la oferta.", "danger");
        }
    });

    async function manejarAccionesMenu(e) {
        const btnEditar = e.target.closest(".btn-editar-menu");
        const btnToggle = e.target.closest(".btn-toggle-menu");
        const btnEliminar = e.target.closest(".btn-eliminar-menu");

        if (btnEditar) {
            const m = state.menus.find(item => String(item.id) === String(btnEditar.dataset.id));
            if (!m) return;

            document.getElementById("modalMenuTitulo").textContent = `Editar oferta #${m.id}`;
            document.getElementById("menu-id").value = m.id;
            document.getElementById("menu-nombre").value = m.nombre;
            document.getElementById("menu-precio").value = m.precio;
            document.getElementById("menu-imagen").value = m.imagen || "";
            document.getElementById("menu-descripcion").value = m.descripcion || "";

            [1, 2, 3, 4].forEach(catId => {
                const encontrado = (m.categorias || []).find(c => Number(c.categoria_id) === catId);
                document.getElementById(`menu-cat-${catId}`).value = encontrado ? encontrado.cantidad : 0;
            });

            view.modales.menu.show();
        }

        if (btnToggle) {
            const id = btnToggle.dataset.id;
            const activo = Number(btnToggle.dataset.activo);
            const data = await api.patch("menus", id, { activo });
            if (data.ok) {
                view.mostrarAlerta(activo === 1 ? "Oferta activada." : "Oferta desactivada.");
                await cargarMenus();
                await cargarResumen();
            }
        }

        if (btnEliminar) {
            const id = btnEliminar.dataset.id;
            if (!confirm(`¿Seguro que quieres eliminar la oferta #${id}?`)) return;

            const data = await api.delete("menus", id);
            if (data.ok) {
                view.mostrarAlerta("Oferta eliminada.", "warning");
                await cargarMenus();
                await cargarResumen();
            } else {
                view.mostrarAlerta(data.error || "No se pudo eliminar la oferta.", "danger");
            }
        }
    }

    document.getElementById("tbody-menus").addEventListener("click", manejarAccionesMenu);
    document.getElementById("tbody-menus-inactivos").addEventListener("click", manejarAccionesMenu);

    // ==================== INGREDIENTES ====================
    async function cargarIngredientes() {
        state.ingredientes = await api.get("ingredientes");
        renderIngredientes();
    }

    function renderIngredientes() {
        const texto = document.getElementById("filtro-ing-texto").value.toLowerCase().trim();
        const filtrarBase = (i) => !texto ||
            String(i.id).includes(texto) ||
            (i.nombre || "").toLowerCase().includes(texto) ||
            (i.unidad || "").toLowerCase().includes(texto);

        const activos = state.ordenar(state.ingredientes.filter(i => Number(i.activo) === 1 && filtrarBase(i)), "ingredientes");
        const inactivos = state.ordenar(state.ingredientes.filter(i => Number(i.activo) === 0 && filtrarBase(i)), "ingredientesInactivos");
        view.renderIngredientes(activos, inactivos);
    }

    document.getElementById("filtro-ing-texto").addEventListener("input", renderIngredientes);

    document.getElementById("btn-nuevo-ingrediente").addEventListener("click", () => {
        document.getElementById("modalIngredienteTitulo").textContent = "Nuevo ingrediente";
        document.getElementById("formIngrediente").reset();
        document.getElementById("ing-id").value = "";
        view.modales.ingrediente.show();
    });

    document.getElementById("formIngrediente").addEventListener("submit", async (e) => {
        e.preventDefault();
        const id = document.getElementById("ing-id").value;
        const existente = id ? state.ingredientes.find(item => String(item.id) === String(id)) : null;

        const payload = {
            nombre: document.getElementById("ing-nombre").value.trim(),
            unidad: document.getElementById("ing-unidad").value.trim(),
            precio_extra: document.getElementById("ing-precio").value,
            activo: existente ? Number(existente.activo) : 1
        };

        const data = await api.save("ingredientes", payload, id);
        if (data.ok) {
            view.modales.ingrediente.hide();
            view.mostrarAlerta(id ? "Ingrediente actualizado correctamente." : "Ingrediente creado correctamente.");
            await cargarIngredientes();
            await cargarResumen();
        } else {
            view.mostrarAlerta(data.error || "No se pudo guardar el ingrediente.", "danger");
        }
    });

    async function manejarAccionesIngrediente(e) {
        const btnEditar = e.target.closest(".btn-editar-ingrediente");
        const btnToggle = e.target.closest(".btn-toggle-ingrediente");
        const btnEliminar = e.target.closest(".btn-eliminar-ingrediente");

        if (btnEditar) {
            const ing = state.ingredientes.find(item => String(item.id) === String(btnEditar.dataset.id));
            if (!ing) return;

            document.getElementById("modalIngredienteTitulo").textContent = `Editar ingrediente #${ing.id}`;
            document.getElementById("ing-id").value = ing.id;
            document.getElementById("ing-nombre").value = ing.nombre;
            document.getElementById("ing-unidad").value = ing.unidad;
            document.getElementById("ing-precio").value = ing.precio_extra;
            view.modales.ingrediente.show();
        }

        if (btnToggle) {
            const id = btnToggle.dataset.id;
            const activo = Number(btnToggle.dataset.activo);
            const data = await api.patch("ingredientes", id, { activo });
            if (data.ok) {
                view.mostrarAlerta(activo === 1 ? "Ingrediente activado." : "Ingrediente desactivado.");
                await cargarIngredientes();
                await cargarResumen();
            } else {
                view.mostrarAlerta(data.error || "No se pudo cambiar el estado del ingrediente.", "danger");
            }
        }

        if (btnEliminar) {
            const id = btnEliminar.dataset.id;
            if (!confirm(`¿Seguro que quieres eliminar el ingrediente #${id}?`)) return;

            const data = await api.delete("ingredientes", id);
            if (data.ok) {
                view.mostrarAlerta("Ingrediente eliminado.", "warning");
                await cargarIngredientes();
                await cargarResumen();
            } else {
                view.mostrarAlerta(data.error || "No se pudo eliminar el ingrediente.", "danger");
            }
        }
    }

    document.getElementById("tbody-ingredientes").addEventListener("click", manejarAccionesIngrediente);
    document.getElementById("tbody-ingredientes-inactivos").addEventListener("click", manejarAccionesIngrediente);

    // ==================== PEDIDOS ====================
    async function cargarPedidos() {
        state.pedidos = await api.get("pedidos");
        renderPedidos();
    }

    function renderPedidos() {
        const texto = document.getElementById("filtro-ped-texto").value.toLowerCase().trim();
        const estadoFiltro = document.getElementById("filtro-ped-estado").value;
        const pagoFiltro = document.getElementById("filtro-ped-pago").value;

        let filtrados = state.pedidos.filter(p => {
            const coincideTexto = !texto ||
                String(p.id).includes(texto) ||
                (p.usuario_nombre || "").toLowerCase().includes(texto) ||
                (p.usuario_email || "").toLowerCase().includes(texto);
            const coincideEstado = !estadoFiltro || p.estado === estadoFiltro;
            const coincidePago = !pagoFiltro || p.estado_pago === pagoFiltro;
            return coincideTexto && coincideEstado && coincidePago;
        });

        filtrados = state.ordenar(filtrados, "pedidos");
        view.renderPedidos(filtrados);
    }

    document.getElementById("filtro-ped-texto").addEventListener("input", renderPedidos);
    document.getElementById("filtro-ped-estado").addEventListener("change", renderPedidos);
    document.getElementById("filtro-ped-pago").addEventListener("change", renderPedidos);
    document.getElementById("btn-limpiar-pedidos").addEventListener("click", () => {
        document.getElementById("filtro-ped-texto").value = "";
        document.getElementById("filtro-ped-estado").value = "";
        document.getElementById("filtro-ped-pago").value = "";
        renderPedidos();
    });

    document.getElementById("tbody-pedidos").addEventListener("click", async (e) => {
        const btnGestionar = e.target.closest(".btn-gestionar-pedido");
        const btnEliminar = e.target.closest(".btn-eliminar-pedido");

        if (btnGestionar) {
            const p = state.pedidos.find(item => String(item.id) === String(btnGestionar.dataset.id));
            if (!p) return;

            document.getElementById("modalPedidoTitulo").textContent = `Gestionar pedido #${p.id}`;
            document.getElementById("ped-id").value = p.id;
            document.getElementById("ped-estado").value = p.estado;
            document.getElementById("ped-pago").value = p.estado_pago;
            document.getElementById("ped-detalle-box").innerHTML = (p.detalles || [])
                .map(d => `<div>${d.cantidad}x ${view.escapeHtml(d.nombre_producto)} (${Number(d.subtotal).toFixed(2).replace(".", ",")} €)</div>`)
                .join("") || "Sin artículos";
            view.modales.pedido.show();
        }

        if (btnEliminar) {
            const id = btnEliminar.dataset.id;
            if (!confirm(`¿Seguro que quieres eliminar el pedido #${id}?`)) return;

            const data = await api.delete("pedidos", id);
            if (data.ok) {
                view.mostrarAlerta(`Pedido #${id} eliminado.`, "warning");
                await cargarPedidos();
                await cargarResumen();
            }
        }
    });

    document.getElementById("formPedido").addEventListener("submit", async (e) => {
        e.preventDefault();
        const id = document.getElementById("ped-id").value;
        const estado = document.getElementById("ped-estado").value;
        const estado_pago = document.getElementById("ped-pago").value;

        const data = await api.save("pedidos", { estado, estado_pago }, id);
        if (data.ok) {
            view.modales.pedido.hide();
            view.mostrarAlerta(`Pedido #${id} actualizado correctamente.`);
            await cargarPedidos();
            await cargarResumen();
        }
    });

    // ==================== USUARIOS ====================
    async function cargarUsuarios() {
        state.usuarios = await api.get("usuarios");
        renderUsuarios();
    }

    function renderUsuarios() {
        const texto = document.getElementById("filtro-usu-texto").value.toLowerCase().trim();
        const rolFiltro = document.getElementById("filtro-usu-rol").value;

        let filtrados = state.usuarios.filter(u => {
            const coincideTexto = !texto ||
                String(u.id).includes(texto) ||
                (u.nombre || "").toLowerCase().includes(texto) ||
                (u.email || "").toLowerCase().includes(texto);
            const coincideRol = !rolFiltro || u.rol === rolFiltro;
            return coincideTexto && coincideRol;
        });

        filtrados = state.ordenar(filtrados, "usuarios");
        view.renderUsuarios(filtrados);
    }

    document.getElementById("filtro-usu-texto").addEventListener("input", renderUsuarios);
    document.getElementById("filtro-usu-rol").addEventListener("change", renderUsuarios);

    document.getElementById("btn-nuevo-usuario").addEventListener("click", () => {
        document.getElementById("modalUsuarioTitulo").textContent = "Nuevo usuario";
        document.getElementById("formUsuario").reset();
        document.getElementById("usu-id").value = "";
        document.getElementById("usu-password").required = true;
        view.modales.usuario.show();
    });

    document.getElementById("formUsuario").addEventListener("submit", async (e) => {
        e.preventDefault();
        const id = document.getElementById("usu-id").value;
        const payload = {
            nombre: document.getElementById("usu-nombre").value.trim(),
            email: document.getElementById("usu-email").value.trim(),
            password: document.getElementById("usu-password").value,
            telefono: document.getElementById("usu-telefono").value.trim(),
            rol: document.getElementById("usu-rol").value,
            direccion: document.getElementById("usu-direccion").value.trim()
        };

        const data = await api.save("usuarios", payload, id);
        if (data.ok) {
            view.modales.usuario.hide();
            view.mostrarAlerta(id ? "Usuario actualizado correctamente." : "Usuario creado correctamente.");
            await cargarUsuarios();
            await cargarResumen();
        }
    });

    document.getElementById("tbody-usuarios").addEventListener("click", async (e) => {
        const btnEditar = e.target.closest(".btn-editar-usuario");
        const btnEliminar = e.target.closest(".btn-eliminar-usuario");

        if (btnEditar) {
            const u = state.usuarios.find(item => String(item.id) === String(btnEditar.dataset.id));
            if (!u) return;

            document.getElementById("modalUsuarioTitulo").textContent = `Editar usuario #${u.id}`;
            document.getElementById("usu-id").value = u.id;
            document.getElementById("usu-nombre").value = u.nombre;
            document.getElementById("usu-email").value = u.email;
            document.getElementById("usu-password").value = "";
            document.getElementById("usu-password").required = false;
            document.getElementById("usu-telefono").value = u.telefono || "";
            document.getElementById("usu-rol").value = u.rol;
            document.getElementById("usu-direccion").value = u.direccion || "";
            view.modales.usuario.show();
        }

        if (btnEliminar) {
            const id = btnEliminar.dataset.id;
            if (!confirm(`¿Seguro que quieres eliminar el usuario #${id}?`)) return;

            const data = await api.delete("usuarios", id);
            if (data.ok) {
                view.mostrarAlerta("Usuario eliminado.", "warning");
                await cargarUsuarios();
                await cargarResumen();
            } else {
                view.mostrarAlerta(data.error || "No se pudo eliminar el usuario.", "danger");
            }
        }
    });

    // Carga inicial
    cargarResumen();
    cargarProductos();
    cargarMenus();
    cargarIngredientes();
    cargarPedidos();
    cargarUsuarios();
});