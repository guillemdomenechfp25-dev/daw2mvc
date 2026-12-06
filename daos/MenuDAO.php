<?php
include_once("config/dataBase.php");

class MenuDAO
{
    public static function getAllActivos()
    {
        $con = DataBase::connect();
        $sql = "SELECT * FROM menus WHERE activo = 1 ORDER BY id ASC";
        $result = $con->query($sql);

        $menus = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $row['pasos'] = self::getPasosPorMenuId($con, (int) $row['id']);
                $menus[] = $row;
            }
        }

        $con->close();
        return $menus;
    }

    public static function getById($id)
    {
        $con = DataBase::connect();
        $id = (int) $id;

        $stmt = $con->prepare("SELECT * FROM menus WHERE id = ? AND activo = 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $menu = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($menu) {
            $menu['pasos'] = self::getPasosPorMenuId($con, $id);
        }

        $con->close();
        return $menu ?: null;
    }

    private static function getPasosPorMenuId($con, $menuId)
    {
        $sql = "SELECT mc.categoria_id, mc.cantidad, c.nombre AS categoria_nombre
                FROM menu_categoria mc
                INNER JOIN categorias c ON c.id = mc.categoria_id
                WHERE mc.menu_id = ?
                ORDER BY FIELD(mc.categoria_id, 1, 2, 3, 4), mc.categoria_id ASC";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $menuId);
        $stmt->execute();
        $res = $stmt->get_result();

        $nombresSingulares = [
            1 => 'Hamburguesa',
            2 => 'Complemento',
            3 => 'Postre',
            4 => 'Bebida'
        ];

        $pasos = [];
        while ($row = $res->fetch_assoc()) {
            $catId = (int) $row['categoria_id'];
            $cant = (int) $row['cantidad'];
            $baseNombre = $nombresSingulares[$catId] ?? $row['categoria_nombre'];

            for ($i = 1; $i <= $cant; $i++) {
                $pasos[] = [
                    'categoria_id' => $catId,
                    'categoria_nombre' => $row['categoria_nombre'],
                    'etiqueta' => $cant > 1 ? ($baseNombre . ' ' . $i) : $baseNombre
                ];
            }
        }

        $stmt->close();
        return $pasos;
    }

    // ==================== MÉTODOS ADMIN (JSON) ====================

    public static function getAllAdminJson()
    {
        $con = DataBase::connect();
        $sql = "SELECT m.*,
                       (SELECT COUNT(*) FROM pedido_detalle pd WHERE pd.menu_id = m.id) AS total_pedidos
                FROM menus m
                ORDER BY m.id ASC";
        $result = $con->query($sql);

        $menus = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $menuId = (int) $row['id'];
                $row['categorias'] = self::getCategoriasConfigPorMenuId($con, $menuId);
                $row['puede_eliminar'] = ((int) $row['total_pedidos'] === 0) ? 1 : 0;
                $menus[] = $row;
            }
        }

        $con->close();
        return $menus;
    }

    private static function getCategoriasConfigPorMenuId($con, $menuId)
    {
        $stmt = $con->prepare(
            "SELECT mc.categoria_id, mc.cantidad, c.nombre AS categoria_nombre
             FROM menu_categoria mc
             INNER JOIN categorias c ON c.id = mc.categoria_id
             WHERE mc.menu_id = ?
             ORDER BY FIELD(mc.categoria_id, 1, 2, 3, 4), mc.categoria_id ASC"
        );
        $stmt->bind_param("i", $menuId);
        $stmt->execute();
        $res = $stmt->get_result();

        $cats = [];
        while ($r = $res->fetch_assoc()) {
            $cats[] = [
                'categoria_id' => (int) $r['categoria_id'],
                'cantidad' => (int) $r['cantidad'],
                'categoria_nombre' => $r['categoria_nombre']
            ];
        }
        $stmt->close();
        return $cats;
    }

    private static function guardarCategoriasMenu($con, $menuId, $categorias)
    {
        $stmtDel = $con->prepare("DELETE FROM menu_categoria WHERE menu_id = ?");
        $stmtDel->bind_param("i", $menuId);
        $stmtDel->execute();
        $stmtDel->close();

        $stmtIns = $con->prepare("INSERT INTO menu_categoria (menu_id, categoria_id, cantidad, obligatorio) VALUES (?, ?, ?, 1)");
        foreach ($categorias as $catId => $cantidad) {
            $catId = (int) $catId;
            $cantidad = (int) $cantidad;
            if ($catId > 0 && $cantidad > 0) {
                $stmtIns->bind_param("iii", $menuId, $catId, $cantidad);
                $stmtIns->execute();
            }
        }
        $stmtIns->close();
    }

    public static function crearJson($datos)
    {
        $nombre = trim($datos['nombre'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? '');
        $precio = (float) ($datos['precio'] ?? 0);
        $imagen = trim($datos['imagen'] ?? '');
        $activo = isset($datos['activo']) ? (int) $datos['activo'] : 1;
        $categorias = $datos['categorias'] ?? [];

        if ($nombre === '' || $precio < 0) {
            return ['ok' => false, 'error' => 'El nombre es obligatorio y el precio no puede ser negativo.'];
        }

        $totalItems = 0;
        foreach ($categorias as $cant) {
            $totalItems += max(0, (int) $cant);
        }
        if ($totalItems === 0) {
            return ['ok' => false, 'error' => 'La oferta debe incluir al menos un producto (hamburguesa, complemento, postre o bebida).'];
        }

        $con = DataBase::connect();
        $stmt = $con->prepare("INSERT INTO menus (nombre, descripcion, precio, imagen, activo) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio, $imagen, $activo);
        $ok = $stmt->execute();
        $nuevoId = $ok ? $con->insert_id : 0;
        $stmt->close();

        if ($ok && $nuevoId > 0) {
            self::guardarCategoriasMenu($con, $nuevoId, $categorias);
        }

        $con->close();
        return $ok ? ['ok' => true, 'id' => $nuevoId] : ['ok' => false, 'error' => 'No se pudo crear la oferta (comprueba que el nombre no esté duplicado).'];
    }

    public static function actualizarJson($id, $datos)
    {
        $id = (int) $id;
        $nombre = trim($datos['nombre'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? '');
        $precio = (float) ($datos['precio'] ?? 0);
        $imagen = trim($datos['imagen'] ?? '');
        $activo = isset($datos['activo']) ? (int) $datos['activo'] : 1;
        $categorias = $datos['categorias'] ?? [];

        if ($nombre === '' || $precio < 0) {
            return ['ok' => false, 'error' => 'El nombre es obligatorio y el precio no puede ser negativo.'];
        }

        $totalItems = 0;
        foreach ($categorias as $cant) {
            $totalItems += max(0, (int) $cant);
        }
        if ($totalItems === 0) {
            return ['ok' => false, 'error' => 'La oferta debe incluir al menos un producto.'];
        }

        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE menus SET nombre = ?, descripcion = ?, precio = ?, imagen = ?, activo = ? WHERE id = ?");
        $stmt->bind_param("ssdsii", $nombre, $descripcion, $precio, $imagen, $activo, $id);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            self::guardarCategoriasMenu($con, $id, $categorias);
        }

        $con->close();
        return $ok ? ['ok' => true] : ['ok' => false, 'error' => 'No se pudo actualizar la oferta.'];
    }

    public static function cambiarEstadoJson($id, $activo)
    {
        $con = DataBase::connect();
        $id = (int) $id;
        $activo = (int) $activo ? 1 : 0;

        $stmt = $con->prepare("UPDATE menus SET activo = ? WHERE id = ?");
        $stmt->bind_param("ii", $activo, $id);
        $ok = $stmt->execute();
        $stmt->close();
        $con->close();

        return ['ok' => $ok];
    }

    public static function eliminarJson($id)
    {
        $con = DataBase::connect();
        $id = (int) $id;

        $stmtCheck = $con->prepare("SELECT COUNT(*) AS total FROM pedido_detalle WHERE menu_id = ?");
        $stmtCheck->bind_param("i", $id);
        $stmtCheck->execute();
        $totalPedidos = (int) $stmtCheck->get_result()->fetch_assoc()['total'];
        $stmtCheck->close();

        if ($totalPedidos > 0) {
            $con->close();
            return ['ok' => false, 'error' => 'No se puede eliminar porque esta oferta aparece en pedidos realizados. Usa Desactivar.'];
        }

        $stmtCat = $con->prepare("DELETE FROM menu_categoria WHERE menu_id = ?");
        $stmtCat->bind_param("i", $id);
        $stmtCat->execute();
        $stmtCat->close();

        $stmtMenu = $con->prepare("DELETE FROM menus WHERE id = ?");
        $stmtMenu->bind_param("i", $id);
        $ok = $stmtMenu->execute();
        $stmtMenu->close();

        $con->close();
        return ['ok' => $ok];
    }
}