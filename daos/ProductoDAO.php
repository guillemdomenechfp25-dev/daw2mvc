<?php
include_once("config/dataBase.php");
include_once("models/Producto.php");


class ProductoDAO
{
    public static function getAll()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM productos WHERE activo = 1 ORDER BY categoria_id ASC, id ASC");
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }
        $stmt->close();
        $con->close();

        return $productos;
    }

    public static function getByCategoria($categoria_id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM productos WHERE categoria_id = ? AND activo = 1 ORDER BY id ASC");
        $stmt->bind_param("i", $categoria_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }
        $stmt->close();
        $con->close();

        return $productos;
    }

    public static function getById($id)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("SELECT * FROM productos WHERE id = ? AND activo = 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $producto = $result->fetch_object("Producto");

        $stmt->close();
        $con->close();

        return $producto ?: null;
    }

    public static function getIngredientesTexto($producto_id)
    {
        $con = DataBase::connect();
        $sql = "SELECT GROUP_CONCAT(i.nombre SEPARATOR ' - ') AS ingredientes
            FROM producto_ingrediente pi
            INNER JOIN ingredientes i ON pi.ingrediente_id = i.id
            WHERE pi.producto_id = ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $producto_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();
        $con->close();

        return $row['ingredientes'] ?? '';
    }

    public static function getIngredientesBase($producto_id)
    {
        $con = DataBase::connect();
        $sql = "SELECT i.id, i.nombre, i.precio_extra, pi.cantidad, pi.obligatorio
                FROM producto_ingrediente pi
                INNER JOIN ingredientes i ON pi.ingrediente_id = i.id
                WHERE pi.producto_id = ? AND i.activo = 1
                ORDER BY i.id ASC";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $producto_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $ingredient = [];
        while ($row = $result->fetch_assoc()) {
            $ingredient[] = $row;
        }

        $stmt->close();
        $con->close();

        return $ingredient;
    }

    public static function getIdsIngredientesPorCategoria($categoria_id)
    {
        $con = DataBase::connect();
        $res = $con->query("SELECT id FROM ingredientes WHERE activo = 1");
        $todosIds = [];
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $todosIds[] = (int) $row['id'];
            }
        }
        $con->close();

        // Ingredientes nuevos creados desde el admin (id >= 100) disponibles en todas las categorías editables
        $nuevosIds = array_values(array_filter($todosIds, fn($id) => $id >= 100));

        switch ((int) $categoria_id) {
            case 1:
                return array_values(array_unique(array_merge(range(1, 66), $nuevosIds)));
            case 2:
                return array_values(array_unique(array_merge(range(30, 44), range(67, 81), $nuevosIds)));
            case 3:
                return array_values(array_unique(array_merge(range(82, 99), $nuevosIds)));
            default:
                return [];
        }
    }

    // IDs que el configurador de personalización ofrece como extras.
    // Mantiene la lógica original de getIngredientesExtras()/getSalsas().
    public static function getIdsIngredientesExtraPorCategoria($categoria_id)
    {
        switch ((int) $categoria_id) {
            case 1:
                return range(1, 66);
            case 2:
                return array_merge(range(30, 44), [71, 73, 75, 76]);
            case 3:
                return [87, 88, 89];
            default:
                return [];
        }
    }

    public static function getCategoriasIngrediente($ingrediente_id)
    {
        $categorias = [];
        foreach ([1, 2, 3] as $categoria_id) {
            if (in_array((int) $ingrediente_id, self::getIdsIngredientesPorCategoria($categoria_id), true)) {
                $categorias[] = $categoria_id;
            }
        }

        return $categorias;
    }

    private static function filtrarIngredientesCategoria($ingredientes, $categoria_id)
    {
        $permitidos = self::getIdsIngredientesPorCategoria($categoria_id);
        if (empty($permitidos)) {
            return [];
        }

        $filtrados = [];
        foreach ((array) $ingredientes as $ingrediente) {
            $ingrediente_id = is_array($ingrediente)
                ? (int) ($ingrediente['id'] ?? 0)
                : (int) $ingrediente;

            if ($ingrediente_id > 0 && in_array($ingrediente_id, $permitidos, true)) {
                $filtrados[$ingrediente_id] = $ingrediente_id;
            }
        }

        return array_values($filtrados);
    }

    public static function getIngredientesExtras($producto)
    {
        $producto_id = $producto->getId();
        $categoria_id = (int) $producto->getCategoriaId();
        $idsPermitidos = self::getIdsIngredientesExtraPorCategoria($categoria_id);

        if (empty($idsPermitidos)) {
            return [];
        }

        $listaIds = implode(',', array_map('intval', $idsPermitidos));

        $con = DataBase::connect();
        $sql = "SELECT id, nombre, precio_extra
                FROM ingredientes
                WHERE activo = 1
                    AND id IN ($listaIds)
                    AND id NOT IN (
                        SELECT ingrediente_id
                        FROM producto_ingrediente
                        WHERE producto_id = ?
                    )
                ORDER BY nombre ASC";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $producto_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $extras = [];
        while ($row = $result->fetch_assoc()) {
            $extras[] = $row;
        }

        $stmt->close();
        $con->close();

        return $extras;
    }

    public static function getIngredientesPorIds($id)
    {
        $con = DataBase::connect();
        $sql = "SELECT id, nombre, precio_extra
                FROM ingredientes
                WHERE id = ?
                AND activo = 1";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $ingrediente = $result->fetch_assoc();

        $stmt->close();
        $con->close();

        return $ingrediente ?: null;
    }

    public static function getIdsPersonalizables()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT id FROM productos WHERE activo = 1 AND personalizable = 1 ORDER BY id ASC");
        $stmt->execute();
        $result = $stmt->get_result();

        $ids = [];
        while ($row = $result->fetch_assoc()) {
            $ids[] = (int) $row['id'];
        }

        $stmt->close();
        $con->close();

        return $ids;
    }

    public static function getSalsas()
    {
        $con = DataBase::connect();
        $sql = "SELECT id, nombre, precio_extra
                FROM ingredientes
                WHERE activo = 1 AND id BETWEEN 30 AND 44
                ORDER BY nombre ASC";

        $stmt = $con->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $salsas = [];
        while ($row = $result->fetch_object()) {
            $salsas[] = $row;
        }

        $stmt->close();
        $con->close();

        return $salsas;
    }

    public static function getMasElegidos($limite = 4)
    {
        $con = DataBase::connect();
        $sql = "SELECT p.*, COALESCE(SUM(pd.cantidad), 0) AS total_pedidos
                FROM productos p
                LEFT JOIN pedido_detalle pd ON p.id = pd.producto_id
                WHERE p.activo = 1
                GROUP BY p.id
                ORDER BY total_pedidos DESC, p.id ASC
                LIMIT ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $limite);
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();

        return $productos;
    }

    //JSON
    public static function getAllJson()
    {
        $con = DataBase::connect();
        $sql = "SELECT p.*, c.nombre AS categoria_nombre,
                (
                    SELECT GROUP_CONCAT(pi.ingrediente_id ORDER BY pi.ingrediente_id)
                    FROM producto_ingrediente pi
                    WHERE pi.producto_id = p.id
                ) AS ingredientes_ids,
                CASE 
                    WHEN EXISTS (SELECT 1 FROM pedido_detalle pd WHERE pd.producto_id = p.id)
                    THEN 0 ELSE 1 
                END AS puede_eliminar
                FROM productos p
                LEFT JOIN categorias c ON p.categoria_id = c.id
                ORDER BY p.id ASC";
        $result = $con->query($sql);

        $productos = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $productos[] = $row;
            }
        }

        $con->close();
        return $productos;
    }

    public static function crearJson($datos)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare(
            "INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, activo, personalizable)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $categoria_id = (int) ($datos['categoria_id'] ?? 1);
        $nombre = trim($datos['nombre'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? '');
        $precio = (float) ($datos['precio'] ?? 0);
        $imagen = trim($datos['imagen'] ?? 'img/carta/formentor-vz.webp');
        $activo = isset($datos['activo']) ? (int) $datos['activo'] : 1;
        $personalizable = isset($datos['personalizable'])
            ? (int) $datos['personalizable']
            : ($categoria_id === 1 ? 1 : 0);
        if ($categoria_id === 4) {
            $personalizable = 0;
        }

        $stmt->bind_param(
            "issdsii",
            $categoria_id,
            $nombre,
            $descripcion,
            $precio,
            $imagen,
            $activo,
            $personalizable
        );
        $ok = $stmt->execute();
        $nuevoId = $ok ? (int) $con->insert_id : false;

        $stmt->close();
        $con->close();

        if ($ok && $personalizable === 1) {
            $ingredientes = array_key_exists('ingredientes', $datos)
                ? self::filtrarIngredientesCategoria($datos['ingredientes'], $categoria_id)
                : [];
            self::guardarIngredientes($nuevoId, $ingredientes);
        }

        return $nuevoId;
    }

    public static function actualizarJson($id, $datos)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare(
            "UPDATE productos
             SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?, activo = ?, personalizable = ?
             WHERE id = ?"
        );

        $categoria_id = (int) ($datos['categoria_id'] ?? 1);
        $nombre = trim($datos['nombre'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? '');
        $precio = (float) ($datos['precio'] ?? 0);
        $imagen = trim($datos['imagen'] ?? '');
        $activo = isset($datos['activo']) ? (int) $datos['activo'] : 1;
        $personalizable = isset($datos['personalizable'])
            ? (int) $datos['personalizable']
            : ($categoria_id === 1 ? 1 : 0);
        if ($categoria_id === 4) {
            $personalizable = 0;
        }
        $id = (int) $id;

        $stmtCheck = $con->prepare("SELECT id FROM productos WHERE id = ?");
        $stmtCheck->bind_param("i", $id);
        $stmtCheck->execute();
        $existe = $stmtCheck->get_result()->fetch_assoc();
        $stmtCheck->close();

        if (!$existe) {
            $stmt->close();
            $con->close();
            return false;
        }

        $stmt->bind_param(
            "issdsiii",
            $categoria_id,
            $nombre,
            $descripcion,
            $precio,
            $imagen,
            $activo,
            $personalizable,
            $id
        );
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        if ($ok) {
            if ($personalizable === 1) {
                if (array_key_exists('ingredientes', $datos)) {
                    self::guardarIngredientes(
                        $id,
                        self::filtrarIngredientesCategoria($datos['ingredientes'], $categoria_id)
                    );
                }
            } else {
                // Al desmarcar "personalizable" (o pasar a bebida) se eliminan sus ingredientes.
                self::guardarIngredientes($id, []);
            }
        }

        return $ok;
    }

    public static function guardarIngredientes($productoId, $ingredientes)
    {
        $productoId = (int) $productoId;
        if ($productoId <= 0) {
            return false;
        }

        $con = DataBase::connect();

        $seleccionados = [];
        foreach ((array) $ingredientes as $ingrediente) {
            $ingredienteId = is_array($ingrediente)
                ? (int) ($ingrediente['id'] ?? 0)
                : (int) $ingrediente;

            if ($ingredienteId > 0) {
                $seleccionados[$ingredienteId] = $ingredienteId;
            }
        }

        $existentes = [];
        $stmtExistentes = $con->prepare(
            "SELECT ingrediente_id, cantidad, obligatorio
             FROM producto_ingrediente
             WHERE producto_id = ?"
        );
        $stmtExistentes->bind_param("i", $productoId);
        $stmtExistentes->execute();
        $resExistentes = $stmtExistentes->get_result();
        while ($fila = $resExistentes->fetch_assoc()) {
            $existentes[(int) $fila['ingrediente_id']] = [
                'cantidad' => (float) $fila['cantidad'],
                'obligatorio' => (int) $fila['obligatorio']
            ];
        }
        $stmtExistentes->close();

        $stmtBorrar = $con->prepare("DELETE FROM producto_ingrediente WHERE producto_id = ?");
        $stmtBorrar->bind_param("i", $productoId);
        $stmtBorrar->execute();
        $stmtBorrar->close();

        $stmtInsertar = $con->prepare(
            "INSERT INTO producto_ingrediente (producto_id, ingrediente_id, cantidad, obligatorio)
             VALUES (?, ?, ?, ?)"
        );

        foreach ($seleccionados as $ingredienteId) {
            $cantidad = $existentes[$ingredienteId]['cantidad'] ?? 1;
            $obligatorio = $existentes[$ingredienteId]['obligatorio'] ?? 0;

            $stmtInsertar->bind_param("iidi", $productoId, $ingredienteId, $cantidad, $obligatorio);
            $stmtInsertar->execute();
        }

        $stmtInsertar->close();
        $con->close();

        return true;
    }

    public static function cambiarEstadoJson($id, $activo)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE productos SET activo = ? WHERE id = ?");
        $activo = (int) $activo;
        $id = (int) $id;
        $stmt->bind_param("ii", $activo, $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        return $ok;
    }

    public static function eliminarJson($id)
    {
        $con = DataBase::connect();
        $id = (int) $id;

        // 1. Comprobar si aparece en algún pedido realizado
        $stmtCheck = $con->prepare("SELECT COUNT(*) AS total FROM pedido_detalle WHERE producto_id = ?");
        $stmtCheck->bind_param("i", $id);
        $stmtCheck->execute();
        $totalPedidos = (int) ($stmtCheck->get_result()->fetch_assoc()['total'] ?? 0);
        $stmtCheck->close();

        if ($totalPedidos > 0) {
            $con->close();
            return false;
        }

        // 2. Borrar el enlace de ingredientes de ESTE producto
        $stmtRel = $con->prepare("DELETE FROM producto_ingrediente WHERE producto_id = ?");
        $stmtRel->bind_param("i", $id);
        $stmtRel->execute();
        $stmtRel->close();

        // 3. Borrar el producto
        $stmtProd = $con->prepare("DELETE FROM productos WHERE id = ?");
        $stmtProd->bind_param("i", $id);
        $ok = $stmtProd->execute();
        $stmtProd->close();

        $con->close();
        return $ok;
    }

}