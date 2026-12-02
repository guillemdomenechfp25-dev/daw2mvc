<?php
include_once("daos/ProductoDAO.php");
include_once("daos/IngredienteDAO.php");
include_once("daos/UsuarioDAO.php");
include_once("daos/PedidoDAO.php");
include_once("daos/CategoriaDAO.php");

class AdminController
{
    private function verificarAdmin($esApi = false)
    {
        if (($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
            if ($esApi) {
                http_response_code(403);
                echo json_encode(['ok' => false, 'error' => 'Acceso denegado']);
                exit;
            }
            header("Location: index.php?controller=home&action=index");
            exit;
        }
    }

    public function index()
    {
        $this->verificarAdmin(false);
        $categorias = CategoriaDAO::getAllActivas();
        $view = "views/admin.php";
        include_once 'views/main.php';
    }

    public function api()
    {
        $this->verificarAdmin(true);

        $metodo = $_SERVER['REQUEST_METHOD'];
        $recurso = $_GET['recurso'] ?? 'productos';
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $body = json_decode(file_get_contents("php://input"), true) ?? [];

        switch ($recurso) {
            case 'resumen':
                if ($metodo === 'GET') {
                    $con = DataBase::connect();
                    $sql = "SELECT
                                COALESCE((SELECT SUM(total) FROM pedidos WHERE estado = 'entregado'), 0) AS ingresos,
                                (SELECT COUNT(*) FROM pedidos WHERE estado = 'entregado') AS pedidos,
                                (SELECT COUNT(*) FROM productos WHERE activo = 1) AS productos,
                                (SELECT COUNT(*) FROM ingredientes WHERE activo = 1) AS ingredientes,
                                (SELECT COUNT(*) FROM usuarios) AS usuarios";
                    $datos = $con->query($sql)->fetch_assoc();
                    $con->close();
                    echo json_encode($datos);
                }
                break;

            case 'productos':
                if ($metodo === 'GET') {
                    echo json_encode(ProductoDAO::getAllJson());
                } elseif ($metodo === 'POST') {
                    $nuevoId = ProductoDAO::crearJson($body);
                    echo json_encode(['ok' => (bool) $nuevoId, 'id' => $nuevoId]);
                } elseif ($metodo === 'PUT' && $id > 0) {
                    echo json_encode(['ok' => ProductoDAO::actualizarJson($id, $body)]);
                } elseif ($metodo === 'PATCH' && $id > 0) {
                    $activo = isset($body['activo']) ? (int) $body['activo'] : 1;
                    echo json_encode(['ok' => ProductoDAO::cambiarEstadoJson($id, $activo)]);
                } elseif ($metodo === 'DELETE' && $id > 0) {
                    $ok = ProductoDAO::eliminarJson($id);
                    if (!$ok) {
                        http_response_code(409);
                        echo json_encode(['ok' => false, 'error' => 'No se puede eliminar porque aparece en pedidos realizados.']);
                    } else {
                        echo json_encode(['ok' => true]);
                    }
                }
                break;

            case 'ingredientes':
                if ($metodo === 'GET') {
                    echo json_encode(IngredienteDAO::getAllJson());
                } elseif ($metodo === 'POST') {
                    $nuevoId = IngredienteDAO::crearJson($body);
                    if (!$nuevoId) {
                        http_response_code(409);
                        echo json_encode(['ok' => false, 'error' => 'Ya existe un ingrediente con ese nombre.']);
                    } else {
                        echo json_encode(['ok' => true, 'id' => $nuevoId]);
                    }
                } elseif ($metodo === 'PUT' && $id > 0) {
                    $ok = IngredienteDAO::actualizarJson($id, $body);
                    if (!$ok) {
                        http_response_code(409);
                        echo json_encode(['ok' => false, 'error' => 'No se pudo actualizar (comprueba que el nombre no esté repetido).']);
                    } else {
                        echo json_encode(['ok' => true]);
                    }
                } elseif ($metodo === 'PATCH' && $id > 0) {
                    $activo = isset($body['activo']) ? (int) $body['activo'] : 1;
                    $ok = IngredienteDAO::cambiarEstadoJson($id, $activo);
                    if (!$ok) {
                        http_response_code(409);
                        echo json_encode(['ok' => false, 'error' => 'No se puede desactivar porque hay productos activos usándolo.']);
                    } else {
                        echo json_encode(['ok' => true]);
                    }
                } elseif ($metodo === 'DELETE' && $id > 0) {
                    $ok = IngredienteDAO::eliminarJson($id);
                    if (!$ok) {
                        http_response_code(409);
                        echo json_encode(['ok' => false, 'error' => 'No se puede eliminar porque está asociado a productos o pedidos.']);
                    } else {
                        echo json_encode(['ok' => true]);
                    }
                }
                break;

            case 'pedidos':
                if ($metodo === 'GET') {
                    echo json_encode(PedidoDAO::getAllJson());
                } elseif ($metodo === 'PUT' && $id > 0) {
                    echo json_encode(['ok' => PedidoDAO::actualizarJson($id, $body['estado'] ?? 'confirmado', $body['estado_pago'] ?? 'pendiente')]);
                } elseif ($metodo === 'DELETE' && $id > 0) {
                    echo json_encode(['ok' => PedidoDAO::eliminarJson($id)]);
                }
                break;

            case 'usuarios':
                if ($metodo === 'GET') {
                    echo json_encode(UsuarioDAO::getAllJson());
                } elseif ($metodo === 'POST') {
                    $nuevoId = UsuarioDAO::crearJson($body);
                    echo json_encode(['ok' => (bool) $nuevoId, 'id' => $nuevoId]);
                } elseif ($metodo === 'PUT' && $id > 0) {
                    echo json_encode(['ok' => UsuarioDAO::actualizarJson($id, $body)]);
                } elseif ($metodo === 'DELETE' && $id > 0) {
                    if ($id === (int) ($_SESSION['usuario']['id'] ?? 0)) {
                        http_response_code(400);
                        echo json_encode(['ok' => false, 'error' => 'No puedes eliminar tu propio usuario']);
                        return;
                    }
                    echo json_encode(['ok' => UsuarioDAO::eliminarJson($id)]);
                }
                break;

            default:
                http_response_code(400);
                echo json_encode(['ok' => false, 'error' => 'Recurso no válido']);
                break;
        }
    }
}