<?php
require_once '../modelos/articulos.php';

if (isset($_GET['id_articulo'])) {
    $idArticulo = $_GET['id_articulo'];  // Recibe el parámetro 'id_articulo' desde la URL
    
    $articuloModel = new Articulos();  // Instancia del modelo
    $detalles = $articuloModel->obtenerArticuloPorId($idArticulo);  // Obtenemos los detalles del artículo
    
    if ($detalles) {
        // Aseguramos que la respuesta esté en formato JSON
        header('Content-Type: application/json');
        echo json_encode($detalles);  // Envía los detalles como JSON
    } else {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'No se encontraron detalles para este artículo']);
    }
} else {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'ID de artículo no válido']);
}

?> 