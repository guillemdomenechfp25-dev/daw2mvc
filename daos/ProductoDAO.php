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

    public static function getIngredientesExtras($producto)
    {
        $producto_id = $producto->getId();
        $categoria_id = $producto->getCategoriaId();

        switch ($categoria_id) {
            case 1:
                //Hamburguesas
                $filtroCategoria = "AND id BETWEEN 1 AND 66";
                break;
            case 2:
                //Complementos
                $filtroCategoria = "AND ((id BETWEEN 30 AND 44) OR id IN (71, 73, 75, 76))";
                break;
            case 3:
                //Postres
                $filtroCategoria = "AND id IN (87, 88, 89)";
                break;
            default:
                return [];
        }

        $con = DataBase::connect();
        $sql = "SELECT id, nombre, precio_extra
                FROM ingredientes
                WHERE activo = 1
                    $filtroCategoria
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
        $stmt = $con->prepare("SELECT DISTINCT producto_id FROM producto_ingrediente");
        $stmt->execute();
        $result = $stmt->get_result();

        $ids = [];
        while ($row = $result->fetch_assoc()) {
            $ids[] = (int) $row['producto_id'];
        }

        $stmt->close();
        $con->close();

        $noEditables = [17, 18, 19, 24, 25, 26, 28, 29, 30, 31];

        return array_diff($ids, $noEditables);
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
        $sql = "SELECT p.*,
                CASE 
                    WHEN EXISTS (SELECT 1 FROM pedido_detalle pd WHERE pd.producto_id = p.id)
                    THEN 0 ELSE 1 
                END AS puede_eliminar
                FROM productos p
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
            "INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, activo)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $categoria_id = (int) ($datos['categoria_id'] ?? 1);
        $nombre = trim($datos['nombre'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? '');
        $precio = (float) ($datos['precio'] ?? 0);
        $imagen = trim($datos['imagen'] ?? 'img/carta/formentor-vz.webp');
        $activo = isset($datos['activo']) ? (int) $datos['activo'] : 1;

        $stmt->bind_param("issdsi", $categoria_id, $nombre, $descripcion, $precio, $imagen, $activo);
        $ok = $stmt->execute();
        $nuevoId = $ok ? $con->insert_id : false;

        $stmt->close();
        $con->close();

        return $nuevoId;
    }

    public static function actualizarJson($id, $datos)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare(
            "UPDATE productos
             SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?, activo = ?
             WHERE id = ?"
        );

        $categoria_id = (int) ($datos['categoria_id'] ?? 1);
        $nombre = trim($datos['nombre'] ?? '');
        $descripcion = trim($datos['descripcion'] ?? '');
        $precio = (float) ($datos['precio'] ?? 0);
        $imagen = trim($datos['imagen'] ?? '');
        $activo = isset($datos['activo']) ? (int) $datos['activo'] : 1;
        $id = (int) $id;

        $stmt->bind_param("issdsii", $categoria_id, $nombre, $descripcion, $precio, $imagen, $activo, $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        return $ok;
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

        $con->begin_transaction();
        try {
            // 1. Borra solo el enlace de ingredientes de ESTE producto (los ingredientes siguen existiendo)
            $stmtRel = $con->prepare("DELETE FROM producto_ingrediente WHERE producto_id = ?");
            $stmtRel->bind_param("i", $id);
            $stmtRel->execute();
            $stmtRel->close();

            // 2. Borra el producto (fallará si tiene filas en pedido_detalle)
            $stmtProd = $con->prepare("DELETE FROM productos WHERE id = ?");
            $stmtProd->bind_param("i", $id);
            $ok = $stmtProd->execute();
            $stmtProd->close();

            $con->commit();
        } catch (mysqli_sql_exception $e) {
            $con->rollback();
            $ok = false;
        }

        $con->close();
        return $ok;
    }

}