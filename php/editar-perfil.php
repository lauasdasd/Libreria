<?php
session_start();
include '../php/conexion.php'; // conexión PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!isset($_SESSION['usuario']['idusuario'])) {
            echo json_encode(["success" => false, "message" => "Usuario no autenticado"]);
            exit;
        }

        $id_usuario = $_SESSION['usuario']['idusuario'];

        // Datos recibidos del formulario
        $nombre = $_POST['nombre'] ?? '';
        $tipo_documento = $_POST['tipo_documento'] ?? '';
        $num_documento = $_POST['num_documento'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $email = $_POST['email'] ?? '';
        $login = $_POST['login'] ?? '';
        $fecha_nac = $_POST['fecha_nac'] ?? '';
        $clave_actual = $_POST['clave_actual'] ?? '';
        $clave_nueva = $_POST['clave'] ?? '';

        // 1️⃣ Verificar contraseña actual
        $stmt = $pdo->prepare("SELECT clave FROM usuario WHERE idusuario = ?");
        $stmt->execute([$id_usuario]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario || !password_verify($clave_actual, $usuario['clave'])) {
            echo json_encode(["success" => false, "message" => "La contraseña actual es incorrecta"]);
            exit;
        }

        // 2️⃣ Armar consulta dinámica
        $sql = "UPDATE usuario SET 
                    nombre = ?, 
                    tipo_documento = ?, 
                    num_documento = ?, 
                    direccion = ?, 
                    telefono = ?, 
                    email = ?, 
                    login = ?, 
                    fecha_nac = ?";
        $params = [$nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email, $login, $fecha_nac];

        // Si se ingresa una nueva clave, la agregamos
        if (!empty($clave_nueva)) {
            $hash = password_hash($clave_nueva, PASSWORD_DEFAULT);
            $sql .= ", clave = ?";
            $params[] = $hash;
        }

        $sql .= " WHERE idusuario = ?";
        $params[] = $id_usuario;

        // 3️⃣ Ejecutar actualización
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        // 4️⃣ Actualizar sesión
        $_SESSION['usuario']['nombre'] = $nombre;
        $_SESSION['usuario']['tipo_documento'] = $tipo_documento;
        $_SESSION['usuario']['num_documento'] = $num_documento;
        $_SESSION['usuario']['direccion'] = $direccion;
        $_SESSION['usuario']['telefono'] = $telefono;
        $_SESSION['usuario']['email'] = $email;
        $_SESSION['usuario']['login'] = $login;
        $_SESSION['usuario']['fecha_nac'] = $fecha_nac;

        echo json_encode(["success" => true]);
    } catch (Exception $e) {
        echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
}
?>
