<?php
define('ACCESS_ALLOWED', true);
require '../vendor/autoload.php';
require '../php/config.php';
require '../php/conexion.php'; // Tu conexión con PDO

use MercadoPago\SDK;
use MercadoPago\Payment;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Configura el token de Mercado Pago
MercadoPago\SDK::setAccessToken(MP_ACCESS_TOKEN);

// Log para debug
file_put_contents(__DIR__ . '/webhook_log.txt', date('Y-m-d H:i:s') . " - Payload recibido: " . file_get_contents('php://input') . "\n", FILE_APPEND);

// Decodifica el JSON del webhook
$body = json_decode(file_get_contents('php://input'), true);

// Validación básica
if (!isset($body['type']) || $body['type'] !== 'payment') {
    http_response_code(400);
    echo 'Tipo de evento no válido';
    exit;
}

// Obtiene el ID del pago
$payment_id = $body['data']['id'];

try {
    $payment = Payment::find_by_id($payment_id);
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/webhook_log.txt', "ERROR al buscar pago: " . $e->getMessage() . "\n", FILE_APPEND);
    http_response_code(500);
    exit;
}

if (!$payment || $payment->status !== 'approved') {
    http_response_code(200);
    echo 'Pago no aprobado aún';
    exit;
}

// === METADATA Y DATOS DEL CLIENTE ===
$metadata = $payment->metadata;
file_put_contents(__DIR__ . '/webhook_log.txt', "METADATA: " . print_r($metadata, true) . "\n", FILE_APPEND);

$idusuario = $_SESSION['idusuario'] ?? null;
$nombre = $metadata->nombre ?? '';
$direccion = $metadata->direccion ?? '';
$email = $metadata->email ?? $payment->payer->email ?? '';
$telefono = $metadata->telefono ?? '';
$num_documento = $metadata->num_documento ?? '';
$idusuario = $payment->metadata->idusuario ?? null;
// Intentá primero traer desde metadata, si no existe, usar payer
$nombre_cliente = $metadata->nombre ?? trim(($payment->payer->first_name ?? '') . ' ' . ($payment->payer->last_name ?? ''));


// === DATOS DE VENTA ===
$forma_pago = $payment->payment_type_id ?? '';
$metodo_pago = $payment->payment_method_id ?? '';
$id_transaccion = $payment->id;
$fecha_hora = date('Y-m-d H:i:s', strtotime($payment->date_approved));
$carrito = $payment->metadata->carrito ?? [];
$subtotal = $payment->transaction_amount;
$total_venta = $payment->transaction_details->total_paid_amount;
$impuesto = $total_venta - $subtotal;
$cuotas = $payment->installments ?? 1;
$valor_cuota = $payment->transaction_details->installment_amount ?? $total;

try {
    $pdo->beginTransaction();

    // 1. Buscar cliente por num_documento y tipo_persona 'Cliente'
    $stmt = $pdo->prepare("SELECT idpersona FROM persona WHERE num_documento = :num_documento AND tipo_persona = 'Cliente' LIMIT 1");
    $stmt->execute([':num_documento' => $num_documento]);
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cliente) {
        $id_cliente = $cliente['idpersona'];
    } else {
        // 2. Insertar nuevo cliente
        $fecha_actual = date('Y-m-d H:i:s');
        $stmt = $pdo->prepare("
            INSERT INTO persona 
            (tipo_persona, nombre, tipo_documento, num_documento, direccion, telefono, email, estatus, fecha_alta) 
            VALUES ('Cliente', :nombre, 'DNI', :num_documento, :direccion, :telefono, :email, 1, :fecha_alta)
        ");
        $stmt->execute([
            ':nombre' => $nombre_cliente ?: 'Sin Nombre',
            ':num_documento' => $num_documento,
            ':direccion' => $direccion ?: '',
            ':telefono' => $telefono ?: '',
            ':email' => $email ?: '',
            ':fecha_alta' => $fecha_actual
        ]);
        $id_cliente = $pdo->lastInsertId();
    }

    // 3. Guardar venta usando $id_cliente
$stmt = $pdo->prepare("
    INSERT INTO venta (
        idcliente, idusuario, tipo_comprobante, serie_comprobante, num_comprobante,
        fecha_hora, subtotal, impuesto, total_venta, estado,
        forma_pago, metodo_pago, id_banco, cuotas, valor_cuota,
        forma_entrega, id_transaccion, email, nombre_cliente
    ) VALUES (
        :idcliente, :idusuario, 'Ticket', '', '', :fecha_hora, :subtotal, :impuesto, :total_venta, 'Aceptado',
        :forma_pago, :metodo_pago, '', :cuotas, :valor_cuota,
        'envio', :id_transaccion, :email, :nombre_cliente
    )
");

$stmt->execute([
    ':idcliente' => $id_cliente,
    ':idusuario' => $idusuario,
    ':fecha_hora' => $fecha_hora,
    ':subtotal' => $subtotal,
    ':impuesto' => $impuesto,
    ':total_venta' => $total_venta,
    ':forma_pago' => $forma_pago,
    ':metodo_pago' => $metodo_pago,
    ':cuotas' => $cuotas,
    ':valor_cuota' => $valor_cuota,
    ':id_transaccion' => $id_transaccion,
    ':email' => $email,
    ':nombre_cliente' => $nombre_cliente
]);


    $idventa = $pdo->lastInsertId();

foreach ($carrito as $producto) {
    // Insertar detalle de venta
    $stmt = $pdo->prepare("
        INSERT INTO detalle_venta (idventa, idarticulo, cantidad, precio_venta, descuento)
        VALUES (:idventa, :idarticulo, :cantidad, :precio_venta, 0.00)
    ");
    $stmt->execute([
        ':idventa' => $idventa,
        ':idarticulo' => $producto->id,
        ':cantidad' => $producto->cantidad,
        ':precio_venta' => $producto->precio
    ]);

    // ACTUALIZAR STOCK
    $stmt = $pdo->prepare("UPDATE articulo SET stock = stock - :cantidad WHERE idarticulo = :idarticulo");
    $stmt->execute([
        ':cantidad' => $producto->cantidad,
        ':idarticulo' => $producto->id
    ]);
}



    $pdo->commit();

require '../vendor/autoload.php'; // Asegurate que PHPMailer esté incluido

$mail = new PHPMailer(true);

try {
    // Configuración del servidor SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Cambialo si usás otro proveedor
    $mail->SMTPAuth = true;
    $mail->Username = 'quipu6275@gmail.com'; // Tu correo
    $mail->Password = 'uhzd ktze snvp jipi';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

$mail->setFrom('quipu6275@gmail.com', 'Ventas Quipu');
$mail->addAddress('quipu6275@gmail.com'); // también tu correo, si querés que te llegue a vos
$mail->addAddress($email);

    // Contenido
    $mail->isHTML(true);
    $mail->Subject = 'Nueva venta registrada en Quipu';
    
    $detalleProductos = '';
    foreach ($carrito as $producto) {
        $detalleProductos .= "- {$producto->nombre} x {$producto->cantidad} = $" . ($producto->precio * $producto->cantidad) . "<br>";
    }

$mail->Body = "
        <h2>¡Nueva venta registrada!</h2>
        <p>Gracias por tu compra en <strong>Quipu Books</strong>. Te confirmamos que tu pedido fue recibido correctamente y ya se encuentra en proceso.</p>

        <p><strong>Cliente:</strong> {$nombre_cliente}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Teléfono:</strong> {$telefono}</p>
        <p><strong>Dirección:</strong> {$direccion}</p>
        <p><strong>DNI:</strong> {$num_documento}</p>
        <p><strong>Total:</strong> \${$total_venta}</p>

        <h3>Productos:</h3>
        <p>{$detalleProductos}</p>
        <p><small>Fecha: {$fecha_hora}</small></p>

        <hr>

        <p><strong>Factura:</strong> En los próximos días recibirás por este mismo medio la factura correspondiente, una vez emitida desde nuestro sistema.</p>

        <p><strong>Envíos:</strong> Para coordinar el envío, podés contactarnos por:</p>
        <ul>
            <li>WhatsApp: <a href='https://wa.me/5493644544099'>+54 9 364 454 4099</a></li>
            <li>Email: <a href='mailto:quipu6725@gmail.com'>quipu6725@gmail.com</a></li>
        </ul>

        <p>Ante cualquier duda, estamos a disposición.</p>
        <p>¡Gracias por confiar en nosotros!</p>

        <p><strong>Quipu Books</strong></p>
    ";
    $mail->send();
    file_put_contents(__DIR__ . '/webhook_log.txt', "Correo de venta enviado con éxito\n", FILE_APPEND);
} catch (Exception $e) {
    file_put_contents(__DIR__ . '/webhook_log.txt', "ERROR al enviar correo: {$mail->ErrorInfo}\n", FILE_APPEND);
}

    // resto del código (mail, log, etc.)

} catch (Exception $e) {
    $pdo->rollBack();
    file_put_contents(__DIR__ . '/webhook_log.txt', "ERROR al guardar venta: " . $e->getMessage() . "\n", FILE_APPEND);
    http_response_code(500);
    echo "Error al guardar";
}