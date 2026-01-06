<?php
session_start();
include '../php/conexion.php'; // Conexión a la base de datos

$response = ["status" => "error", "message" => "Acción no válida"];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == "login") {
        $login = $_POST['login'];
        $clave = $_POST['clave'];

        $sql = "SELECT * FROM usuario WHERE login = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$login]);

        if ($stmt->rowCount() > 0) {
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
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
                    'clave' => '' // Ocultar la contraseña por seguridad 
                ];
                $response = ["status" => "success", "usuario" => $_SESSION['usuario']];
            } else {
                $response["message"] = "Contraseña incorrecta.";
            }
        } else {
            $response["message"] = "El usuario no existe.";
        }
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

        $sql_check = "SELECT * FROM usuario WHERE login = ?";
        $stmt_check = $pdo->prepare($sql_check);
        $stmt_check->execute([$login]);

        if ($stmt_check->rowCount() > 0) {
            $response["message"] = "El nombre de usuario ya está registrado.";
        } else {
           try {
                // Iniciar transacción
                $pdo->beginTransaction();

                // Insertar en persona
                $sql_persona = "INSERT INTO persona (tipo_persona, nombre, tipo_documento, num_documento, direccion, telefono, email, estatus, fecha_alta, fecha_nac)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";
                $stmt_persona = $pdo->prepare($sql_persona);
                $stmt_persona->execute([
                    'Cliente', $nombre, $tipo_documento, $num_documento,
                    $direccion, $telefono, $email, 1, $fecha_nac
                ]);

                // Obtener el idpersona recién insertado
                $idpersona = $pdo->lastInsertId();

                // Insertar en usuario
                $sql_usuario = "INSERT INTO usuario (idpersona, nombre, tipo_documento, num_documento, direccion, telefono, email, cargo, login, clave, fecha_nac, condicion) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt_usuario = $pdo->prepare($sql_usuario);
                $stmt_usuario->execute([
                    $idpersona, $nombre, $tipo_documento, $num_documento,
                    $direccion, $telefono, $email, $cargo, $login, $clave,
                    $fecha_nac, $condicion
                ]);

                // Confirmar transacción
                $pdo->commit();
                $response = ["status" => "success", "message" => "¡Registro exitoso!"];
            } catch (Exception $e) {
                $pdo->rollBack();
                $response["message"] = "Error en el registro: " . $e->getMessage();
            }
        }
    } elseif ($action == "logout") {
        session_destroy();
        $response = ["status" => "success", "message" => "Sesión cerrada."];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit();