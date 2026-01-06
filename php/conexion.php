<?php
// Configuración de la base de datos
$host = ""; // Cambia si tu servidor es remoto
$dbname = ""; // Nombre de la base de datos
$username = ""; // Usuario de la base de datos
$password = ""; // Contraseña del usuario


// Crear la conexión
try {
    // Establecer conexión usando PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // Establecer el modo de error a excepción
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Si la conexión es exitosa, podrías poner un mensaje para confirmar
    // echo "Conectado a la base de datos correctamente"; 
} catch (PDOException $e) {
    // Si hay un error en la conexión, mostrarlo
    echo "Error de conexión: " . $e->getMessage();
    exit();
}
?>

