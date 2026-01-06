// modelo_cliente.php
<?php
require_once '../php/conexion.php'; // Asegúrate de incluir la conexión

function verificarClienteExistente($num_documento) {
    global $pdo;
    
    // Verificamos si el cliente ya está registrado
    $sql = "SELECT * FROM persona WHERE num_documento = :num_documento";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':num_documento', $num_documento, PDO::PARAM_STR);
    $stmt->execute();
    
    // Si encontramos el cliente, retornamos true
    return $stmt->rowCount() > 0;
}

function registrarCliente($nombre, $tipo_documento, $num_documento, $direccion, $telefono, $email) {
    global $pdo;
    
    // Verificamos si el cliente ya está registrado
    if (verificarClienteExistente($num_documento)) {
        // Cliente ya registrado, no lo insertamos de nuevo, pero devolvemos un mensaje de éxito
        return "Cliente ya registrado.";
    }
    
    // Si no está registrado, lo insertamos en la tabla persona
    $sql = "INSERT INTO persona (tipo_persona, nombre, tipo_documento, num_documento, direccion, telefono, email, estatus, fecha_alta) 
            VALUES ('Cliente', :nombre, :tipo_documento, :num_documento, :direccion, :telefono, :email, 1, NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':tipo_documento', $tipo_documento, PDO::PARAM_STR);
    $stmt->bindParam(':num_documento', $num_documento, PDO::PARAM_STR);
    $stmt->bindParam(':direccion', $direccion, PDO::PARAM_STR);
    $stmt->bindParam(':telefono', $telefono, PDO::PARAM_STR);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    
    if ($stmt->execute()) {
        return "Cliente registrado exitosamente.";
    } else {
        return "Hubo un error al registrar el cliente.";
    }
}
// Función para obtener los detalles del cliente usando su id
function obtenerDetallesClientePorId($idcliente) {
    global $pdo;
    
    // Consultamos los detalles del cliente basado en su id
    $sql = "SELECT * FROM persona WHERE idpersona = :idcliente";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':idcliente', $idcliente, PDO::PARAM_INT);
    $stmt->execute();
    
    // Verificamos si el cliente existe y retornamos los datos
    if ($stmt->rowCount() > 0) {
        return $stmt->fetch(PDO::FETCH_ASSOC); // Retorna los detalles del cliente
    } else {
        return null; // Retorna null si no existe el cliente
    }
}
?>
