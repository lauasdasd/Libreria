// controlador_cliente.php
<?php
require_once '../modelos/guardar_cliente.php'; // Incluimos el modelo

// Suponiendo que los datos vienen de un formulario
$nombre = $_POST['nombre'];
$tipo_documento = $_POST['tipo_documento'] ?? '';
$num_documento = $_POST['num_documento'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];

// Llamamos a la función para registrar el cliente
$resultado = registrarCliente($nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email);

// Mostramos el resultado
echo $resultado;
// ajax_obtener_detalles.php

// Verificamos si el id_cliente se pasó por POST
if (isset($_POST['idcliente'])) {
    $id_cliente = $_POST['idcliente'];  // Obtenemos el id_cliente

    // Llamamos a la función del modelo para obtener los datos del cliente
    $cliente = obtenerDetallesClientePorId($idcliente);

    // Verificamos si encontramos al cliente
    if ($cliente) {
        // Si el cliente existe, lo enviamos como respuesta JSON
        echo json_encode(['success' => true, 'data' => $cliente]);
    } else {
        // Si no se encuentra el cliente, devolvemos un mensaje de error
        echo json_encode(['success' => false, 'message' => 'Cliente no encontrado']);
    }
} else {
    // Si no se pasa el id_cliente, devolvemos un error
    echo json_encode(['success' => false, 'message' => 'ID de cliente no proporcionado']);
}
?>


