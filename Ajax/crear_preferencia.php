<?php
define('ACCESS_ALLOWED', true);
require __DIR__ .'/../vendor/autoload.php';
require '../php/config.php';

use MercadoPago\SDK;
use MercadoPago\Preference;
use MercadoPago\Item;

header('Content-Type: application/json');

MercadoPago\SDK::setAccessToken(MP_ACCESS_TOKEN);

$data = json_decode(file_get_contents("php://input"), true);

$items = [];

foreach ($data['carrito'] as $producto) {
    if (empty($producto['nombre']) || $producto['cantidad'] <= 0 || $producto['precio'] <= 0) {
        continue; // Ignorar ítems inválidos
    }
    $item = new Item();
    $item->title = $producto['nombre'];
    $item->quantity = (int)$producto['cantidad'];
    $item->unit_price = (float)$producto['precio'];
    $items[] = $item;
}

if (count($items) === 0) {
    http_response_code(400);
    echo json_encode(["error" => "No hay productos válidos en el carrito."]);
    exit;
}

$preference = new Preference();
$preference->items = $items;

$preference->back_urls = [
    "success" => "https://a37e751fc9e0.ngrok-free.app/quipu/tienda/pago_exitoso.php",
    "failure" => "https://quipubooks.com.ar/index.php",
    "pending" => "https://quipubooks.com.ar/index.php"
];

$preference->auto_return = "approved";
$preference->binary_mode = true;

$preference->metadata = [
    "carrito" => $data['carrito'],
    "nombre" => $data['nombre'] ?? null,
    "direccion" => $data['direccion'] ?? null,
    "email" => $data['email'] ?? null,
    "telefono" => $data['telefono'] ?? null,
    "num_documento" => $data['num_documento'] ?? null,
    "idusuario" => $data['idusuario'] ?? null // 👈 Agregalo acá
];


$preference->save();

echo json_encode(["init_point" => $preference->init_point]);