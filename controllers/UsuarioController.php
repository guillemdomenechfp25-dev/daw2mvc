<?php
include_once("daos/UsuarioDAO.php");
include_once("daos/PedidoDAO.php");

class UsuarioController
{
    public function login()
    {
        $view = "views/login.php";
        include_once 'views/main.php';
    }

    public function registro()
    {
        $view = "views/registro.php";
        include_once 'views/main.php';
    }

    public function procesarLogin()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $redirect = $_POST['redirect'] ?? '';

        $usuario = UsuarioDAO::getByEmail($email);

        if (!$usuario || $password !== $usuario->getPassword()) {
            $error = "Email o contraseña incorrectos.";
            $view = "views/login.php";
            include_once 'views/main.php';
            return;
        }

        $this->guardarSesionYRedirigir($usuario, $redirect);
    }

    public function procesarRegistro()
    {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $password = $_POST['password'] ?? '';
        $redirect = $_POST['redirect'] ?? '';

        if ($nombre === '' || $email === '' || $telefono === '' || $direccion === '' || $password === '') {
            $error = "Por favor, rellena todos los campos.";
            $view = "views/registro.php";
            include_once 'views/main.php';
            return;
        }

        if (UsuarioDAO::getByEmail($email)) {
            $error = "Ya existe una cuenta registrada con ese email.";
            $view = "views/registro.php";
            include_once 'views/main.php';
            return;
        }

        $nuevoUsuario = new Usuario();
        $nuevoUsuario->setNombre($nombre)
            ->setEmail($email)
            ->setPassword($password)
            ->setTelefono($telefono)
            ->setDireccion($direccion)
            ->setRol('usuario');

        $creado = UsuarioDAO::registrar($nuevoUsuario);

        if (!$creado) {
            $error = "No se pudo crear la cuenta. Inténtalo de nuevo.";
            $view = "views/registro.php";
            include_once 'views/main.php';
            return;
        }

        $this->guardarSesionYRedirigir($creado, $redirect);
    }

    public function logout()
    {
        unset($_SESSION['usuario']);
        header("Location: index.php?controller=home&action=index");
        exit;
    }

    private function guardarSesionYRedirigir(Usuario $usuario, $redirect = '')
    {
        $_SESSION['usuario'] = [
            'id' => $usuario->getId(),
            'nombre' => $usuario->getNombre(),
            'email' => $usuario->getEmail(),
            'telefono' => $usuario->getTelefono(),
            'direccion' => $usuario->getDireccion(),
            'rol' => $usuario->getRol()
        ];

        unset($_SESSION['redirect_after_login']);

        if ($redirect === 'entrega') {
            header("Location: index.php?controller=carrito&action=entrega");
        } else {
            header("Location: index.php?controller=carta&action=index");
        }
        exit;
    }

    public function actualizarPerfil()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?controller=usuario&action=login");
            exit;
        }

        $id = (int) $_SESSION['usuario']['id'];
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nombre === '' || $email === '') {
            $error = "El nombre y el email son obligatorios.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "El email no tiene un formato válido.";
        } else {
            $usuarioConEmail = UsuarioDAO::getByEmail($email);
            if ($usuarioConEmail && (int) $usuarioConEmail->getId() !== $id) {
                $error = "Ya existe otra cuenta registrada con ese email.";
            } else {
                $usuarioActual = UsuarioDAO::getById($id);
                $passwordFinal = $password !== ''
                    ? $password
                    : ($usuarioActual ? $usuarioActual->getPassword() : '');

                $ok = UsuarioDAO::actualizarPerfil(
                    $id,
                    $nombre,
                    $email,
                    $telefono,
                    $direccion,
                    $passwordFinal
                );

                if ($ok) {
                    $_SESSION['usuario']['nombre'] = $nombre;
                    $_SESSION['usuario']['email'] = $email;
                    $_SESSION['usuario']['telefono'] = $telefono;
                    $_SESSION['usuario']['direccion'] = $direccion;
                    $mensaje = "Perfil actualizado correctamente.";
                } else {
                    $error = "No se pudo actualizar el perfil. Inténtalo de nuevo.";
                }
            }
        }

        $usuario = $_SESSION['usuario'];
        $pedidos = PedidoDAO::getByUsuarioId((int) $usuario['id']);

        $view = "views/perfil.php";
        include_once 'views/main.php';
    }

    public function perfil()
    {
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?controller=usuario&action=login");
            exit;
        }

        $usuario = $_SESSION['usuario'];
        $pedidos = PedidoDAO::getByUsuarioId((int) $usuario['id']);

        $view = "views/perfil.php";
        include_once 'views/main.php';
    }
}