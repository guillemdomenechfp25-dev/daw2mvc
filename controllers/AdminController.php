<?php
include_once("daos/ProductoDAO.php");
include_once("daos/CategoriaDAO.php");
include_once("daos/PedidoDAO.php");
include_once("daos/UsuarioDAO.php");
include_once("daos/IngredienteDAO.php");
include_once("daos/MenuDAO.php");
include_once("config/dataBase.php");

class AdminController
{
    private function verificarAdmin()
    {
        if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
            header("Location: index.php?controller=home&action=index");
            exit;
        }
    }

    public function index()
    {
        $this->verificarAdmin();
        $categorias = CategoriaDAO::getAllActivas();
        $view = "views/admin.php";
        include_once 'views/main.php';
    }

    public function api()
    {
        if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['rol'] ?? '') !== 'admin') {
            http_response_code(403);
            echo json_encode(["error" => "Acceso no autorizado"]);
            exit;
        }

        header("Content-Type: application/json; charset=utf-8");

        $metodo = $_SERVER['REQUEST_METHOD'];
        $recurso = $_GET['recurso'] ?? '';
        $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
        $datos = json_decode(file_get_contents("php://input"), true) ?? [];

        switch ($recurso) {
            case 'resumen':
                $con = DataBase::connect();

                $resIngresos = $con->query("SELECT COALESCE(SUM(total), 0) AS total FROM pedidos WHERE estado != 'cancelado'");
                $ingresos = (float) ($resIngresos->fetch_assoc()['total'] ?? 0);

                $resPedidos = $con->query("SELECT COUNT(*) AS total FROM pedidos WHERE estado != 'cancelado'");
                $pedidos = (int) ($resPedidos->fetch_assoc()['total'] ?? 0);

                $resProductos = $con->query("SELECT COUNT(*) AS total FROM productos WHERE activo = 1");
                $productos = (int) ($resProductos->fetch_assoc()['total'] ?? 0);

                $resMenus = $con->query("SELECT COUNT(*) AS total FROM menus WHERE activo = 1");
                $menus = (int) ($resMenus->fetch_assoc()['total'] ?? 0);

                $resIngredientes = $con->query("SELECT COUNT(*) AS total FROM ingredientes WHERE activo = 1");
                $ingredientes = (int) ($resIngredientes->fetch_assoc()['total'] ?? 0);

                $resUsuarios = $con->query("SELECT COUNT(*) AS total FROM usuarios");
                $usuarios = (int) ($resUsuarios->fetch_assoc()['total'] ?? 0);

                $con->close();

                echo json_encode([
                    "ingresos" => $ingresos,
                    "pedidos" => $pedidos,
                    "productos" => $productos,
                    "menus" => $menus,
                    "ingredientes" => $ingredientes,
                    "usuarios" => $usuarios
                ]);
                break;

            case 'productos':
                if ($metodo === 'GET') {
                    echo json_encode(ProductoDAO::getAllJson());
                } elseif ($metodo === 'POST') {
                    $nuevoId = ProductoDAO::crearJson($datos);
                    echo json_encode(["ok" => $nuevoId !== false, "id" => $nuevoId ?: null]);
                } elseif ($metodo === 'PUT') {
                    $ok = ProductoDAO::actualizarJson($id, $datos);
                    echo json_encode(["ok" => $ok]);
                } elseif ($metodo === 'PATCH') {
                    $activo = isset($datos['activo']) ? (int) $datos['activo'] : 0;
                    $ok = ProductoDAO::cambiarEstadoJson($id, $activo);
                    echo json_encode(["ok" => $ok]);
                } elseif ($metodo === 'DELETE') {
                    $ok = ProductoDAO::eliminarJson($id);
                    if (!$ok) {
                        echo json_encode([
                            "ok" => false,
                            "error" => "No se puede eliminar porque aparece en pedidos realizados. Usa Desactivar."
                        ]);
                    } else {
                        echo json_encode(["ok" => true]);
                    }
                }
                break;

            case 'menus':
                if ($metodo === 'GET') {
                    echo json_encode(MenuDAO::getAllAdminJson());
                } elseif ($metodo === 'POST') {
                    echo json_encode(MenuDAO::crearJson($datos));
                } elseif ($metodo === 'PUT') {
                    echo json_encode(MenuDAO::actualizarJson($id, $datos));
                } elseif ($metodo === 'PATCH') {
                    $activo = isset($datos['activo']) ? (int) $datos['activo'] : 0;
                    echo json_encode(MenuDAO::cambiarEstadoJson($id, $activo));
                } elseif ($metodo === 'DELETE') {
                    echo json_encode(MenuDAO::eliminarJson($id));
                }
                break;

            case 'ingredientes':
                if ($metodo === 'GET') {
                    echo json_encode(IngredienteDAO::getAllJson());
                } elseif ($metodo === 'POST') {
                    echo json_encode(IngredienteDAO::crearJson($datos));
                } elseif ($metodo === 'PUT') {
                    echo json_encode(IngredienteDAO::actualizarJson($id, $datos));
                } elseif ($metodo === 'PATCH') {
                    $activo = isset($datos['activo']) ? (int) $datos['activo'] : 0;
                    echo json_encode(IngredienteDAO::cambiarEstadoJson($id, $activo));
                } elseif ($metodo === 'DELETE') {
                    echo json_encode(IngredienteDAO::eliminarJson($id));
                }
                break;

            case 'pedidos':
                if ($metodo === 'GET') {
                    echo json_encode(PedidoDAO::getAllJson());
                } elseif ($metodo === 'PUT') {
                    $ok = PedidoDAO::actualizarJson($id, $datos['estado'] ?? 'pendiente', $datos['estado_pago'] ?? 'pendiente');
                    echo json_encode(["ok" => $ok]);
                } elseif ($metodo === 'DELETE') {
                    $ok = PedidoDAO::eliminarJson($id);
                    echo json_encode(["ok" => $ok]);
                }
                break;

            case 'usuarios':
                if ($metodo === 'GET') {
                    echo json_encode(UsuarioDAO::getAllJson());
                } elseif ($metodo === 'POST') {
                    $ok = UsuarioDAO::crearJson($datos);
                    echo json_encode(["ok" => $ok]);
                } elseif ($metodo === 'PUT') {
                    $ok = UsuarioDAO::actualizarJson($id, $datos);
                    echo json_encode(["ok" => $ok]);
                } elseif ($metodo === 'DELETE') {
                    if ($id === (int) $_SESSION['usuario']['id']) {
                        echo json_encode(["ok" => false, "error" => "No puedes eliminar tu propio usuario administrador."]);
                        break;
                    }
                    $ok = UsuarioDAO::eliminarJson($id);
                    echo json_encode(["ok" => $ok]);
                }
                break;

            default:
                http_response_code(400);
                echo json_encode(["error" => "Recurso no válido"]);
                break;
        }
        exit;
    }
}