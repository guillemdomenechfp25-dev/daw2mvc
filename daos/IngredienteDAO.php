<?php
include_once("config/dataBase.php");
include_once("daos/ProductoDAO.php");

class IngredienteDAO
{
    public static function getAllJson()
    {
        $con = DataBase::connect();
        $sql = "SELECT i.*,
                (
                    SELECT GROUP_CONCAT(p.nombre SEPARATOR ', ')
                    FROM producto_ingrediente pi
                    INNER JOIN productos p ON p.id = pi.producto_id
                    WHERE pi.ingrediente_id = i.id AND p.activo = 1
                ) AS productos_activos,
                CASE
                    WHEN EXISTS (
                        SELECT 1 FROM producto_ingrediente pi
                        INNER JOIN productos p ON p.id = pi.producto_id
                        WHERE pi.ingrediente_id = i.id AND p.activo = 1
                    )
                    THEN 0 ELSE 1
                END AS puede_desactivar,
                CASE
                    WHEN EXISTS (SELECT 1 FROM producto_ingrediente pi WHERE pi.ingrediente_id = i.id)
                      OR EXISTS (SELECT 1 FROM pedido_detalle_ingrediente pdi WHERE pdi.ingrediente_id = i.id)
                    THEN 0 ELSE 1
                END AS puede_eliminar
                FROM ingredientes i
                ORDER BY i.id ASC";

        $result = $con->query($sql);

        $ingredientes = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $row['categorias'] = ProductoDAO::getCategoriasIngrediente((int) $row['id']);
                $ingredientes[] = $row;
            }
        }

        $con->close();
        return $ingredientes;
    }

    public static function crearJson($datos)
    {
        $con = DataBase::connect();
        $nombre = trim($datos['nombre'] ?? '');
        $precio_extra = (float) ($datos['precio_extra'] ?? 0);
        $unidad = trim($datos['unidad'] ?? 'unidad');
        $activo = isset($datos['activo']) ? (int) $datos['activo'] : 1;

        if ($nombre === '') {
            $con->close();
            return ["ok" => false, "error" => "El nombre del ingrediente es obligatorio."];
        }

        // Comprobar si ya existe un ingrediente con ese nombre
        $stmtCheck = $con->prepare("SELECT id FROM ingredientes WHERE nombre = ?");
        $stmtCheck->bind_param("s", $nombre);
        $stmtCheck->execute();
        $existe = $stmtCheck->get_result()->fetch_assoc();
        $stmtCheck->close();

        if ($existe) {
            $con->close();
            return ["ok" => false, "error" => "Ya existe un ingrediente con ese nombre."];
        }

        $stmt = $con->prepare(
            "INSERT INTO ingredientes (nombre, precio_extra, unidad, activo)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("sdsi", $nombre, $precio_extra, $unidad, $activo);
        $ok = $stmt->execute();
        $nuevoId = $ok ? (int) $con->insert_id : 0;

        $stmt->close();
        $con->close();

        if (!$ok) {
            return ["ok" => false, "error" => "No se pudo crear el ingrediente."];
        }

        return ["ok" => true, "id" => $nuevoId];
    }

    public static function actualizarJson($id, $datos)
    {
        $con = DataBase::connect();
        $id = (int) $id;
        $nombre = trim($datos['nombre'] ?? '');
        $precio_extra = (float) ($datos['precio_extra'] ?? 0);
        $unidad = trim($datos['unidad'] ?? 'unidad');
        $activo = isset($datos['activo']) ? (int) $datos['activo'] : 1;

        if ($nombre === '') {
            $con->close();
            return ["ok" => false, "error" => "El nombre del ingrediente es obligatorio."];
        }

        // Comprobar si otro ingrediente distinto ya usa ese nombre
        $stmtCheck = $con->prepare("SELECT id FROM ingredientes WHERE nombre = ? AND id != ?");
        $stmtCheck->bind_param("si", $nombre, $id);
        $stmtCheck->execute();
        $existe = $stmtCheck->get_result()->fetch_assoc();
        $stmtCheck->close();

        if ($existe) {
            $con->close();
            return ["ok" => false, "error" => "Ya existe otro ingrediente con ese nombre."];
        }

        $stmt = $con->prepare(
            "UPDATE ingredientes
             SET nombre = ?, precio_extra = ?, unidad = ?, activo = ?
             WHERE id = ?"
        );
        $stmt->bind_param("sdsii", $nombre, $precio_extra, $unidad, $activo, $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        if (!$ok) {
            return ["ok" => false, "error" => "No se pudo actualizar el ingrediente."];
        }

        return ["ok" => true];
    }

    public static function cambiarEstadoJson($id, $activo)
    {
        $con = DataBase::connect();
        $id = (int) $id;
        $activo = (int) $activo;

        if ($activo === 0) {
            $stmtCheck = $con->prepare(
                "SELECT COUNT(*) AS total
                 FROM producto_ingrediente pi
                 INNER JOIN productos p ON p.id = pi.producto_id
                 WHERE pi.ingrediente_id = ? AND p.activo = 1"
            );
            $stmtCheck->bind_param("i", $id);
            $stmtCheck->execute();
            $res = $stmtCheck->get_result()->fetch_assoc();
            $stmtCheck->close();

            if ((int) ($res['total'] ?? 0) > 0) {
                $con->close();
                return [
                    "ok" => false,
                    "error" => "No se puede desactivar: está asociado a productos activos."
                ];
            }
        }

        $stmt = $con->prepare("UPDATE ingredientes SET activo = ? WHERE id = ?");
        $stmt->bind_param("ii", $activo, $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        if (!$ok) {
            return ["ok" => false, "error" => "No se pudo cambiar el estado del ingrediente."];
        }

        return ["ok" => true];
    }

    public static function eliminarJson($id)
    {
        $con = DataBase::connect();
        $id = (int) $id;

        // Comprobar si está asociado a algún producto o pedido
        $stmtCheck = $con->prepare(
            "SELECT
                (SELECT COUNT(*) FROM producto_ingrediente WHERE ingrediente_id = ?) +
                (SELECT COUNT(*) FROM pedido_detalle_ingrediente WHERE ingrediente_id = ?) AS total"
        );
        $stmtCheck->bind_param("ii", $id, $id);
        $stmtCheck->execute();
        $res = $stmtCheck->get_result()->fetch_assoc();
        $stmtCheck->close();

        if ((int) ($res['total'] ?? 0) > 0) {
            $con->close();
            return [
                "ok" => false,
                "error" => "No se puede eliminar: está asociado a productos o pedidos. Usa Desactivar."
            ];
        }

        $stmt = $con->prepare("DELETE FROM ingredientes WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        if (!$ok) {
            return ["ok" => false, "error" => "No se pudo eliminar el ingrediente."];
        }

        return ["ok" => true];
    }
}