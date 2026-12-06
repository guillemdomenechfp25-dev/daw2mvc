<?php
include_once("config/dataBase.php");

class PedidoDAO
{
    public static function crearPedido($usuarioId, $carrito, $entrega, $metodoPago, $descuento = 0.00)
    {
        $con = DataBase::connect();

        $subtotal = 0;
        foreach ($carrito as $item) {
            $subtotal += $item['precio'] * $item['cantidad'];
        }

        $descuento = (float) $descuento;
        if ($descuento < 0) {
            $descuento = 0;
        }
        if ($descuento > $subtotal) {
            $descuento = $subtotal;
        }

        $gastosEnvio = (float) ($entrega['gastos_envio'] ?? 0);
        $total = $subtotal - $descuento + $gastosEnvio;

        $estado = 'confirmado';
        $estadoPago = ($metodoPago === 'tarjeta') ? 'pagado' : 'pendiente';
        $tipoEntrega = $entrega['tipo_entrega'] ?? 'domicilio';
        $direccionEntrega = $entrega['direccion_entrega'] ?? '';
        $ciudadEntrega = $entrega['ciudad_entrega'] ?? '';
        $codigoPostal = $entrega['codigo_postal'] ?? '';

        // 1. Insertar cabecera en pedidos
        $sqlPedido = "INSERT INTO pedidos 
            (usuario_id, estado, subtotal, descuento, gastos_envio, total, metodo_pago, estado_pago, tipo_entrega, direccion_entrega, ciudad_entrega, codigo_postal)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmtPedido = $con->prepare($sqlPedido);
        $stmtPedido->bind_param(
            "isddddssssss",
            $usuarioId,
            $estado,
            $subtotal,
            $descuento,
            $gastosEnvio,
            $total,
            $metodoPago,
            $estadoPago,
            $tipoEntrega,
            $direccionEntrega,
            $ciudadEntrega,
            $codigoPostal
        );
        $okPedido = $stmtPedido->execute();
        $pedidoId = $okPedido ? $con->insert_id : null;
        $stmtPedido->close();

        if (!$pedidoId) {
            $con->close();
            return null;
        }

        // 2. Insertar cada línea en pedido_detalle (producto suelto o menú)
        $sqlDetalle = "INSERT INTO pedido_detalle 
            (pedido_id, producto_id, menu_id, nombre_producto, precio_unitario, cantidad, subtotal)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmtDetalle = $con->prepare($sqlDetalle);

        $sqlMenuDetalle = "INSERT INTO pedido_menu_detalle
            (pedido_detalle_id, producto_id, categoria_id, nombre_producto, precio_extra)
            VALUES (?, ?, ?, ?, ?)";
        $stmtMenuDetalle = $con->prepare($sqlMenuDetalle);

        foreach ($carrito as $item) {
            $esMenu = !empty($item['menu_id']);
            $productoId = $esMenu ? null : (int) $item['producto_id'];
            $menuId = $esMenu ? (int) $item['menu_id'] : null;

            $nombreProducto = $item['nombre'];
            if (!empty($item['ingredientes'])) {
                $nombreProducto .= " (" . $item['ingredientes'] . ")";
            }
            $precioUnitario = (float) $item['precio'];
            $cantidad = (int) $item['cantidad'];
            $subtotalLinea = $precioUnitario * $cantidad;

            $stmtDetalle->bind_param(
                "iiisdid",
                $pedidoId,
                $productoId,
                $menuId,
                $nombreProducto,
                $precioUnitario,
                $cantidad,
                $subtotalLinea
            );
            $stmtDetalle->execute();
            $pedidoDetalleId = $con->insert_id;

            // Si es un menú, guardar sus productos elegidos en pedido_menu_detalle
            if ($esMenu && !empty($item['selecciones'])) {
                foreach ($item['selecciones'] as $sel) {
                    $selProdId = (int) $sel['producto_id'];
                    $selCatId = (int) $sel['categoria_id'];
                    $selNombre = $sel['nombre'];
                    if (!empty($sel['ingredientes'])) {
                        $selNombre .= " [" . $sel['ingredientes'] . "]";
                    }
                    $selExtra = (float) ($sel['precio_extra'] ?? 0);

                    $stmtMenuDetalle->bind_param(
                        "iiisd",
                        $pedidoDetalleId,
                        $selProdId,
                        $selCatId,
                        $selNombre,
                        $selExtra
                    );
                    $stmtMenuDetalle->execute();
                }
            }
        }

        $stmtMenuDetalle->close();
        $stmtDetalle->close();
        $con->close();

        return $pedidoId;
    }

    public static function getByUsuarioId($usuarioId)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha_pedido DESC, id DESC");
        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();
        $result = $stmt->get_result();

        $pedidos = [];
        while ($pedido = $result->fetch_assoc()) {
            $stmtDet = $con->prepare("SELECT * FROM pedido_detalle WHERE pedido_id = ? ORDER BY id ASC");
            $stmtDet->bind_param("i", $pedido['id']);
            $stmtDet->execute();
            $resDet = $stmtDet->get_result();

            $detalles = [];
            while ($linea = $resDet->fetch_assoc()) {
                $detalles[] = $linea;
            }
            $stmtDet->close();

            $pedido['detalles'] = $detalles;
            $pedidos[] = $pedido;
        }

        $stmt->close();
        $con->close();

        return $pedidos;
    }

    public static function getAllJson()
    {
        $con = DataBase::connect();
        $sql = "SELECT p.*, u.nombre AS usuario_nombre, u.email AS usuario_email
                FROM pedidos p
                LEFT JOIN usuarios u ON p.usuario_id = u.id
                ORDER BY p.id DESC";
        $stmt = $con->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $pedidos = [];
        while ($pedido = $result->fetch_assoc()) {
            $stmtDet = $con->prepare("SELECT * FROM pedido_detalle WHERE pedido_id = ? ORDER BY id ASC");
            $stmtDet->bind_param("i", $pedido['id']);
            $stmtDet->execute();
            $resDet = $stmtDet->get_result();

            $detalles = [];
            while ($linea = $resDet->fetch_assoc()) {
                $detalles[] = $linea;
            }
            $stmtDet->close();

            $pedido['detalles'] = $detalles;
            $pedidos[] = $pedido;
        }

        $stmt->close();
        $con->close();

        return $pedidos;
    }

    public static function actualizarJson($id, $estado, $estadoPago)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE pedidos SET estado = ?, estado_pago = ? WHERE id = ?");
        $id = (int) $id;
        $stmt->bind_param("ssi", $estado, $estadoPago, $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        return $ok;
    }

    public static function eliminarJson($id)
    {
        $con = DataBase::connect();
        $id = (int) $id;

        $stmtMenuDet = $con->prepare(
            "DELETE pmd FROM pedido_menu_detalle pmd
             INNER JOIN pedido_detalle pd ON pd.id = pmd.pedido_detalle_id
             WHERE pd.pedido_id = ?"
        );
        $stmtMenuDet->bind_param("i", $id);
        $stmtMenuDet->execute();
        $stmtMenuDet->close();

        $stmtDet = $con->prepare("DELETE FROM pedido_detalle WHERE pedido_id = ?");
        $stmtDet->bind_param("i", $id);
        $stmtDet->execute();
        $stmtDet->close();

        $stmtPed = $con->prepare("DELETE FROM pedidos WHERE id = ?");
        $stmtPed->bind_param("i", $id);
        $ok = $stmtPed->execute();
        $stmtPed->close();

        $con->close();
        return $ok;
    }
}