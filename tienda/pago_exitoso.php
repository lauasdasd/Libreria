<?php
session_start();
define('ACCESS_ALLOWED', true);
require '../vendor/autoload.php';
require '../php/config.php';

use MercadoPago\SDK;
use MercadoPago\Payment;

SDK::setAccessToken(MP_ACCESS_TOKEN);

$payment_id = $_GET['payment_id'] ?? null;

if (!$payment_id) {
    echo "No se recibió el ID del pago.";
    exit;
}

$payment = Payment::find_by_id($payment_id);

$nombre_cliente = $payment->metadata->nombre ?? '';
$email = $payment->metadata->email ?? '';
$direccion = $payment->metadata->direccion ?? '';
$carrito = $payment->metadata->carrito ?? [];
$monto = $payment->transaction_amount;
$estado = $payment->status;

if ($estado === 'approved') {
    unset($_SESSION['carrito']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pago Exitoso - QuipuBooks</title>

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <?php include 'header.php'; ?>
</head>
<body class="bg-light">

<div class="container py-5" id="comprobante">
    <div class="card shadow-lg border-0 mx-auto" style="max-width:700px;">
        <div class="card-body text-center p-5">
            
            <div class="mb-3">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            </div>

            <h2 class="text-success fw-bold">¡Pago Exitoso!</h2>
            <p class="text-muted">¡Gracias por tu compra, <strong><?= htmlspecialchars($nombre_cliente) ?></strong>!</p>

            <div class="mt-4">
                <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                <p><strong>Dirección:</strong> <?= htmlspecialchars($direccion) ?></p>
                <p><strong>Monto pagado:</strong> $<?= number_format($monto, 2) ?></p>
            </div>

            <h4 class="mt-4 text-primary">Resumen de la compra</h4>
            <ul class="list-group text-start">
                <?php foreach ($carrito as $producto): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <?= htmlspecialchars($producto->nombre) ?> x <?= $producto->cantidad ?>
                        <span>$<?= number_format($producto->precio, 2) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4 d-flex gap-3 justify-content-center">
                <a href="../index.php" class="btn btn-secondary">Volver al inicio</a>
                <button onclick="imprimirComprobante()" class="btn btn-success">
                    🖨 Imprimir comprobante
                </button>
            </div>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script>
// ✅ Limpia localStorage
localStorage.removeItem('carrito');
if (typeof carrito !== 'undefined') carrito = [];
document.dispatchEvent(new CustomEvent('carritoActualizado'));

// ✅ Función para imprimir sólo el comprobante
function imprimirComprobante() {
    const contenido = document.getElementById('comprobante').innerHTML;
    const ventana = window.open('', '_blank');
    ventana.document.write(`
        <html>
            <head>
                <title>Comprobante de pago</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
            </head>
            <body class="p-4 bg-white">
                ${contenido}
            </body>
        </html>
    `);
    ventana.document.close();
    ventana.print();
}
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
