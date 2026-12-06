<?php
include_once("daos/MenuDAO.php");
include_once("daos/ProductoDAO.php");
include_once("daos/HamburguesaDAO.php");
include_once("daos/ComplementoDAO.php");
include_once("daos/PostreDAO.php");
include_once("daos/BebidaDAO.php");

class OfertasController
{
    public function index()
    {
        $menus = MenuDAO::getAllActivos();
        $view = "views/ofertas.php";
        include_once 'views/main.php';
    }

    public function iniciar()
    {
        $claveEditando = $_GET['clave'] ?? '';

        // Si viene desde el carrito para editar un menú ya guardado
        if ($claveEditando !== '' && isset($_SESSION['carrito'][$claveEditando]['menu_id'])) {
            $item = $_SESSION['carrito'][$claveEditando];
            $menu = MenuDAO::getById((int) $item['menu_id']);

            if ($menu) {
                $_SESSION['menu_en_curso'] = [
                    'menu_id' => (int) $menu['id'],
                    'nombre' => $menu['nombre'],
                    'descripcion' => $menu['descripcion'],
                    'precio_base' => (float) $menu['precio'],
                    'imagen' => $menu['imagen'] ?: 'img/carta/formentor-vz.webp',
                    'pasos' => $menu['pasos'],
                    'selecciones' => $item['selecciones'] ?? [],
                    'clave_editando' => $claveEditando,
                    'cantidad' => (int) $item['cantidad']
                ];

                header("Location: index.php?controller=ofertas&action=configurar&paso=0");
                exit;
            }
        }

        // Si empieza un menú nuevo desde Ofertas
        $menuId = (int) ($_GET['id'] ?? 0);
        $menu = MenuDAO::getById($menuId);

        if (!$menu || empty($menu['pasos'])) {
            header("Location: index.php?controller=ofertas&action=index");
            exit;
        }

        $_SESSION['menu_en_curso'] = [
            'menu_id' => (int) $menu['id'],
            'nombre' => $menu['nombre'],
            'descripcion' => $menu['descripcion'],
            'precio_base' => (float) $menu['precio'],
            'imagen' => $menu['imagen'] ?: 'img/carta/formentor-vz.webp',
            'pasos' => $menu['pasos'],
            'selecciones' => [],
            'clave_editando' => '',
            'cantidad' => 1
        ];

        header("Location: index.php?controller=ofertas&action=configurar&paso=0");
        exit;
    }

    public function configurar()
    {
        if (empty($_SESSION['menu_en_curso'])) {
            header("Location: index.php?controller=ofertas&action=index");
            exit;
        }

        $menuCurso = $_SESSION['menu_en_curso'];
        $totalPasos = count($menuCurso['pasos']);
        $pasoActual = max(0, min($totalPasos - 1, (int) ($_GET['paso'] ?? 0)));

        $pasoInfo = $menuCurso['pasos'][$pasoActual];
        $categoriaId = (int) $pasoInfo['categoria_id'];

        switch ($categoriaId) {
            case 1:
                $productos = HamburguesaDAO::getAll();
                break;
            case 2:
                $productos = ComplementoDAO::getAll();
                break;
            case 3:
                $productos = PostreDAO::getAll();
                break;
            case 4:
                $productos = BebidaDAO::getAll();
                break;
            default:
                $productos = ProductoDAO::getByCategoria($categoriaId);
                break;
        }

        $personalizables = ProductoDAO::getIdsPersonalizables();
        $view = "views/configurar_menu.php";
        include_once 'views/main.php';
    }

    public function seleccionar()
    {
        if (empty($_SESSION['menu_en_curso'])) {
            header("Location: index.php?controller=ofertas&action=index");
            exit;
        }

        $pasoActual = (int) ($_GET['paso'] ?? 0);
        $productoId = (int) ($_GET['producto_id'] ?? 0);
        $menuCurso = &$_SESSION['menu_en_curso'];

        if (!isset($menuCurso['pasos'][$pasoActual])) {
            header("Location: index.php?controller=ofertas&action=configurar&paso=0");
            exit;
        }

        $producto = ProductoDAO::getById($productoId);
        if (!$producto) {
            header("Location: index.php?controller=ofertas&action=configurar&paso=" . $pasoActual);
            exit;
        }

        $menuCurso['selecciones'][$pasoActual] = [
            'producto_id' => $producto->getId(),
            'categoria_id' => (int) $producto->getCategoriaId(),
            'nombre' => $producto->getNombre(),
            'imagen' => $producto->getImagen(),
            'precio_extra' => 0.00,
            'ingredientes' => '',
            'cantidades' => [],
            'es_modificado' => false
        ];

        $siguientePaso = self::buscarSiguientePasoIncompleto($menuCurso, $pasoActual);

        if ($siguientePaso !== null) {
            header("Location: index.php?controller=ofertas&action=configurar&paso=" . $siguientePaso);
            exit;
        }

        self::finalizarMenuEnCarrito();
        header("Location: index.php?controller=carrito&action=index");
        exit;
    }

    public static function buscarSiguientePasoIncompleto($menuCurso, $pasoActual)
    {
        $totalPasos = count($menuCurso['pasos']);

        // Primero mirar pasos posteriores aún sin elegir
        for ($i = $pasoActual + 1; $i < $totalPasos; $i++) {
            if (!isset($menuCurso['selecciones'][$i])) {
                return $i;
            }
        }

        // Por si saltó hacia atrás y quedó algún paso anterior vacío
        for ($i = 0; $i < $totalPasos; $i++) {
            if (!isset($menuCurso['selecciones'][$i])) {
                return $i;
            }
        }

        return null;
    }

    public static function finalizarMenuEnCarrito()
    {
        if (empty($_SESSION['menu_en_curso'])) {
            return;
        }

        $menuCurso = $_SESSION['menu_en_curso'];
        $menuId = (int) $menuCurso['menu_id'];
        $precioTotalMenu = (float) $menuCurso['precio_base'];
        $resumenPartes = [];
        $seleccionesOrdenadas = [];

        foreach ($menuCurso['pasos'] as $idx => $paso) {
            if (!isset($menuCurso['selecciones'][$idx])) {
                continue;
            }
            $sel = $menuCurso['selecciones'][$idx];
            $seleccionesOrdenadas[$idx] = $sel;
            $precioTotalMenu += (float) ($sel['precio_extra'] ?? 0);

            $textoItem = $sel['nombre'];
            if (!empty($sel['ingredientes'])) {
                $textoItem .= " [" . $sel['ingredientes'] . "]";
            }
            $resumenPartes[] = $textoItem;
        }

        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        $claveAnterior = $menuCurso['clave_editando'] ?? '';
        $cantidad = max(1, (int) ($menuCurso['cantidad'] ?? 1));

        if ($claveAnterior !== '' && isset($_SESSION['carrito'][$claveAnterior])) {
            unset($_SESSION['carrito'][$claveAnterior]);
        }

        $claveNueva = 'menu_' . $menuId . '_' . md5(json_encode($seleccionesOrdenadas));

        if (isset($_SESSION['carrito'][$claveNueva])) {
            $_SESSION['carrito'][$claveNueva]['cantidad'] += $cantidad;
        } else {
            $_SESSION['carrito'][$claveNueva] = [
                'id' => $claveNueva,
                'producto_id' => 0,
                'menu_id' => $menuId,
                'nombre' => $menuCurso['nombre'],
                'descripcion' => $menuCurso['descripcion'],
                'ingredientes' => implode(' • ', $resumenPartes),
                'selecciones' => $seleccionesOrdenadas,
                'precio' => $precioTotalMenu,
                'cantidad' => $cantidad,
                'imagen' => $menuCurso['imagen']
            ];
        }

        unset($_SESSION['menu_en_curso']);
    }
}