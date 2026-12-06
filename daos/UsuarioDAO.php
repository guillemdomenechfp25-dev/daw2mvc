<?php
include_once("config/dataBase.php");
include_once("models/Usuario.php");

class UsuarioDAO
{
    public static function getById($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM usuarios WHERE id = ? LIMIT 1");
        $id = (int) $id;
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $usuario = $result->fetch_object("Usuario");

        $stmt->close();
        $con->close();

        return $usuario ?: null;
    }

    public static function actualizarPerfil($id, $nombre, $email, $telefono, $direccion, $password)
    {
        $con = DataBase::connect();
        $sql = "UPDATE usuarios
                SET nombre = ?, email = ?, telefono = ?, direccion = ?, password = ?
                WHERE id = ?";
        $stmt = $con->prepare($sql);

        $nombre = trim($nombre);
        $email = trim($email);
        $telefono = trim($telefono);
        $direccion = trim($direccion);
        $id = (int) $id;

        $stmt->bind_param("sssssi", $nombre, $email, $telefono, $direccion, $password, $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        return $ok;
    }

    public static function getByEmail($email)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        $usuario = $result->fetch_object("Usuario");

        $stmt->close();
        $con->close();

        return $usuario ?: null;
    }

    public static function registrar(Usuario $usuario)
    {
        $con = DataBase::connect();
        $sql = "INSERT INTO usuarios (nombre, email, password, telefono, direccion, rol) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($sql);

        $nombre = $usuario->getNombre();
        $email = $usuario->getEmail();
        $password = $usuario->getPassword();
        $telefono = $usuario->getTelefono();
        $direccion = $usuario->getDireccion();
        $rol = $usuario->getRol() ?: 'usuario';

        $stmt->bind_param("ssssss", $nombre, $email, $password, $telefono, $direccion, $rol);
        $ok = $stmt->execute();
        $nuevoId = $con->insert_id;

        $stmt->close();
        $con->close();

        if ($ok) {
            $usuario->setId($nuevoId);
            return $usuario;
        }

        return null;
    }

    // JSON
    public static function getAllJson()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT id, nombre, email, password, telefono, direccion, rol FROM usuarios ORDER BY id ASC");
        $stmt->execute();
        $result = $stmt->get_result();

        $usuarios = [];
        while ($usuario = $result->fetch_assoc()) {
            $usuarios[] = $usuario;
        }
        $stmt->close();
        $con->close();

        return $usuarios;
    }

    public static function crearJson($data)
    {
        $con = DataBase::connect();
        $sql = "INSERT INTO usuarios (nombre, email, password, telefono, direccion, rol) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $con->prepare($sql);

        $nombre = trim($data['nombre']);
        $email = trim($data['email']);
        $password = $data['password'];
        $telefono = trim($data['telefono'] ?? '');
        $direccion = trim($data['direccion'] ?? '');
        $rol = ($data['rol'] ?? 'usuario') === 'admin' ? 'admin' : 'usuario';

        $stmt->bind_param("ssssss", $nombre, $email, $password, $telefono, $direccion, $rol);
        $ok = $stmt->execute();
        $nuevoId = $con->insert_id;

        $stmt->close();
        $con->close();

        return $ok ? $nuevoId : false;
    }

    public static function actualizarJson($id, $data)
    {
        $con = DataBase::connect();
        $sql = "UPDATE usuarios
                SET nombre = ?, email = ?, password = ?, telefono = ?, direccion = ?, rol = ?
                WHERE id = ?";
        $stmt = $con->prepare($sql);

        $nombre = trim($data['nombre']);
        $email = trim($data['email']);
        $password = $data['password'];
        $telefono = trim($data['telefono'] ?? '');
        $direccion = trim($data['direccion'] ?? '');
        $rol = ($data['rol'] ?? 'usuario') === 'admin' ? 'admin' : 'usuario';
        $id = (int) $id;

        $stmt->bind_param("ssssssi", $nombre, $email, $password, $telefono, $direccion, $rol, $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        return $ok;
    }

    public static function eliminarJson($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM usuarios WHERE id = ?");
        $id = (int) $id;
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();

        $stmt->close();
        $con->close();

        return $ok;
    }
}