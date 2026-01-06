<?php
session_start();

if (isset($_SESSION['usuario'])) {
    // Asegúrate de que la sesión esté iniciada y que el ID del usuario esté presente.
    if (!isset($_SESSION['usuario'])) {
        echo json_encode(['success' => false, 'error' => 'ID del usuario no está en la sesión']);
        exit();
    }
}
include '../php/conexion.php';  // Conexión a la base de datos

$response = ['success' => false]; // Respuesta predeterminada
    
    // Asegurarse de que el ID del usuario está en la sesión
    if (isset($_SESSION['usuario'])) {
        global $pdo;  // Asegura que PDO sea accesible dentro de la función
        $usuarioID = $_SESSION['usuario'];  // Obtener el ID del usuario desde la sesión

        // Preparar la consulta SQL
        $query = $pdo->prepare("SELECT nombre, direccion, email, telefono, num_documento, fecha_nac FROM usuario WHERE idusuario = :idusuario");
        $query->bindParam(':idusuario', $usuarioID, PDO::PARAM_INT);
        $query->execute();

        // Obtener los datos del usuario
        $usuario = $query->fetch(PDO::FETCH_ASSOC);

        // Si se encontró el usuario, devolver los datos en formato JSON
        if ($usuario) {
            echo json_encode([
                'success' => true,
                'nombre' => $usuario['nombre'],
                'direccion' => $usuario['direccion'],
                'email' => $usuario['email'],
                'fecha_nac' => $usuario['fecha_nac'],
                'telefono' => $usuario['telefono'],
                'num_documento' => $usuario['num_documento']
            ]);            
        }
    }


// Devolver la respuesta en formato JSON
echo json_encode($response);
?>
