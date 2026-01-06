<?php
session_start();
include_once '../modelos/mis_compras.php';

if (!isset($_SESSION['usuario'])) {
    echo json_encode(["error" => "No has iniciado sesión."]);
    exit;
}

// Obtener el número de documento desde la sesión
$num_documento = $_SESSION['usuario']['num_documento'];

// Si se recibe un idventa, obtener los detalles de esa compra
if (isset($_GET['idventa'])) {
    $idventa = $_GET['idventa'];
    $detalles = obtenerDetallesCompra($idventa);
    echo json_encode($detalles);
    exit;
}

// Si no se recibe idventa, obtener el historial de compras
$compras = obtenerHistorialCompras($num_documento);
echo json_encode($compras);
?>
