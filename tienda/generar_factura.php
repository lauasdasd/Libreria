<?php
require  '../vendor1/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;
include_once '../modelos/mis_compras.php';

if (!isset($_GET['idventa'])) {
    die("ID de venta no proporcionado.");
}

$idventa = $_GET['idventa'];
$compra = obtenerDetallesCompra($idventa);

if (!$compra) {
    die("No se encontraron detalles para la venta.");
}

// Opciones para Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);

// Contenido del PDF
$html = '<html><head><style>
    body { font-family: Arial, sans-serif; }
    .factura { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .factura th, .factura td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    .factura th { background-color: #f2f2f2; }
    .logo { text-align: center; margin-bottom: 20px; }
</style></head><body>';

// Agregar el logo (verifica que la ruta sea correcta)
$logoPath = '../img/logo.png';
if (file_exists($logoPath)) {
    $html .= '<div class="logo"><img src="' . $logoPath . '" width="150"></div>';
} else {
    $html .= '<div class="logo"><p>LOGO NO DISPONIBLE</p></div>';
}

$html .= "<h2>Factura de Compra</h2>";
$html .= "<p><strong>ID Venta:</strong> $idventa</p>";
$html .= "<p><strong>Fecha:</strong> " . ($compra[0]['fecha_hora'] ?? 'No disponible') . "</p>";

$html .= '<table class="factura">
    <tr>
        <th>Artículo</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Descuento</th>
        <th>Subtotal</th>
    </tr>';

$total = 0;
foreach ($compra as $item) {
    $subtotal = ($item['precio'] * $item['cantidad']) - $item['descuento'];
    $total += $subtotal;
    $html .= "<tr>
        <td>{$item['nombre']}</td>
        <td>{$item['cantidad']}</td>
        <td>$ {$item['precio_venta']}</td>
        <td>$ {$item['descuento']}</td>
        <td>$ {$subtotal}</td>
    </tr>";
}

$html .= "</table>";
$html .= "<h3>Total: $ $total</h3>";
$html .= '</body></html>';

// Generar PDF
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Factura_Compra_$idventa.pdf", ["Attachment" => true]);
?>
