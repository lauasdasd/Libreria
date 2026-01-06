<?php
session_start();
require_once '../config/conexion.php'; // Conexión a la base de datos

$response = ["status" => "error", "message" => "Acción no válida"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == "login") {
        $login = $_POST['login'];
        $clave = $_POST['clave'];

        $stmt = $conexion->prepare("SELECT * FROM usuario WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        $usuario = $result->fetch_assoc();

        if ($usuario) {
            if (password_verify($clave, $usuario['clave'])) {
                $_SESSION['usuario'] = [
                    'idusuario' => $usuario['idusuario'],
                    'nombre' => $usuario['nombre'],
                    'login' => $usuario['login'],
                    'cargo' => $usuario['cargo'],
                    'condicion' => $usuario['condicion'],
                    'email' => $usuario['email'],
                    'fecha_nac' => $usuario['fecha_nac'],
                    'telefono' => $usuario['telefono'],
                    'direccion' => $usuario['direccion'],
                    'num_documento' => $usuario['num_documento'],
                    'tipo_documento' => $usuario['tipo_documento'],
                    'clave' => ''
                ];
                $response = ["status" => "success", "usuario" => $_SESSION['usuario']];
            } else {
                $response["message"] = "Contraseña incorrecta.";
            }
        } else {
            $response["message"] = "El usuario no existe.";
        }

        $stmt->close();

    } elseif ($action == "register") {
        $nombre = $_POST['nombre'];
        $tipo_documento = $_POST['tipo_documento'];
        $num_documento = $_POST['num_documento'];
        $direccion = $_POST['direccion'];
        $telefono = $_POST['telefono'];
        $email = $_POST['email'];
        $fecha_nac = $_POST['fecha_nac'];
        $login = $_POST['login'];
        $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);
        $cargo = 'cliente';
        $condicion = 1;

        // Verificar si el login ya existe
        $stmt_check = $conexion->prepare("SELECT idusuario FROM usuario WHERE login = ?");
        $stmt_check->bind_param("s", $login);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $response["message"] = "El nombre de usuario ya está registrado.";
        } else {
            $conexion->begin_transaction();
            try {
                // Insertar en persona
                $stmt_persona = $conexion->prepare("INSERT INTO persona (tipo_persona, nombre, tipo_documento, num_documento, direccion, telefono, email, estatus, fecha_alta, fecha_nac)
                                                    VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW(), ?)");
                $tipo_persona = "Cliente";
                $stmt_persona->bind_param("ssssssss", $tipo_persona, $nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $fecha_nac);
                $stmt_persona->execute();
                $idpersona = $conexion->insert_id;
                $stmt_persona->close();

                // Insertar en usuario
                $stmt_usuario = $conexion->prepare("INSERT INTO usuario (idpersona, nombre, tipo_documento, num_documento, direccion, telefono, email, cargo, login, clave, fecha_nac, condicion)
                                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt_usuario->bind_param("issssssssssi", $idpersona, $nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $cargo, $login, $clave, $fecha_nac, $condicion);
                $stmt_usuario->execute();
                $stmt_usuario->close();

                $conexion->commit();
                $response = ["status" => "success", "message" => "¡Registro exitoso!"];
            } catch (Exception $e) {
                $conexion->rollback();
                $response["message"] = "Error en el registro: " . $e->getMessage();
            }
        }

        $stmt_check->close();

    } elseif ($action == "logout") {
        session_destroy();
        $response = ["status" => "success", "message" => "Sesión cerrada."];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit();
