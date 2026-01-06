<?php
require 'config/config.php';
require 'config/database.php';

$db = new Database();
$con = $db->conectar();

// 🔹 Obtener parámetros de Mercado Pago
$payment_id = $_GET['payment_id'] ?? '';
$status = $_GET['status'] ?? '';
$payment_type = $_GET['payment_type'] ?? '';
$order_id = $_GET['merchant_order_id'] ?? '';

if (!$payment_id) {
    die("Error: No se recibió el ID de pago.");
}

// 🔹 Consultar la API de Mercado Pago
$access_token = "TEST-6326904195761790-011515-8cd22499824fc8f32564b5610f5545db-822169197"; // Reemplaza con tu Access Token real
$url = "https://api.mercadopago.com/v1/payments/$payment_id?access_token=$access_token";

$response = file_get_contents($url);
$data = json_decode($response, true);

if (!$data) {
    die("Error al obtener datos de Mercado Pago.");
}

// 🔹 Extraer datos del comprador
$email = $data['payer']['email'] ?? 'Sin Email';
$nombre_cliente = trim(($data['payer']['first_name'] ?? '') . ' ' . ($data['payer']['last_name'] ?? ''));
// 🔹 Validar si hay documento de identidad
$num_documento = $data['payer']['identification']['number'] ?? 'Sin DNI';
$tipo_documento = $data['payer']['identification']['type'] ?? 'Desconocido';
// 🔹 Datos del pago
$metodo_pago = $data['payment_method_id'] ?? 'Desconocido'; // Ejemplo: visa, mastercard
$id_banco = $data['issuer_id'] ?? 'Desconocido'; // ID del banco emisor
// 🔹 Cantidad de cuotas y valor de cada una
$cuotas = $data['installments'] ?? 1;
$valor_cuota = $data['transaction_details']['installment_amount'] ?? 0.00;
// 🔹 Monto total de la compra
$total = $data['transaction_amount'] ?? 0.00;

// 🔹 Si el usuario está logueado, usamos su ID almacenado en la sesión
if (isset($_SESSION['user_persona']) && !empty($_SESSION['user_persona'])) {
    $id_cliente = $_SESSION['user_persona'];
    $idusuario = $_SESSION['user_id']; // Obtener el idusuario de la sesión si el usuario está logueado
} else {
    // 🔹 Si no hay sesión, buscar el cliente por email en la base de datos
    $sql_cliente = $con->prepare("SELECT idpersona FROM persona WHERE email = ? AND tipo_persona = 'Cliente' LIMIT 1");
    $sql_cliente->execute([$email]);
    $id_cliente = $sql_cliente->fetchColumn();

    // 🔹 Si no existe, lo creamos en persona
    if (empty($id_cliente) || !$id_cliente) {
        $tipo_persona = 'Cliente';
        $sql_insert_cliente = $con->prepare("INSERT INTO persona (tipo_persona, nombre, tipo_documento, num_documento, email) VALUES (?, ?, ?, ?, ?)");
        $sql_insert_cliente->execute([$tipo_persona, $nombre_cliente, $tipo_documento, $num_documento, $email]);

        $id_cliente = $con->lastInsertId();
    }
    $idusuario = NULL; // Asignar un usuario por defecto (ajusta si es necesario)
}



$error = '';

// 🔹 Validar si la venta ya existe
$sql_check = $con->prepare("SELECT idventa FROM venta WHERE id_transaccion = ?");
$sql_check->execute([$payment_id]);
$existing = $sql_check->fetchColumn();

if (!$existing) {
    if ($status === 'approved') {
        // 🔹 Insertar la venta
        $fecha_nueva = date('Y-m-d H:i:s');
        
        $tipo_comprobante = 'Sin comprobante';
        $serie_comprobante = 'N/A';
        $num_comprobante = 'N/A';
        $impuesto = 0.00;
        $forma_entrega = 'Desconocida';

        $sql = $con->prepare("INSERT INTO venta 
            (idcliente, idusuario, tipo_comprobante, serie_comprobante, num_comprobante, fecha_hora, 
            impuesto, total_venta, estado, forma_pago, metodo_pago, id_banco, cuotas, valor_cuota, 
            forma_entrega, id_transaccion, email, nombre_cliente) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->execute([
            $id_cliente, $idusuario, $tipo_comprobante, $serie_comprobante, $num_comprobante, $fecha_nueva, 
            $impuesto, $total, $status, 'Mercado Pago', $metodo_pago, $id_banco, $cuotas, $valor_cuota, 
            $forma_entrega, $payment_id, $email, $nombre_cliente
        ]);

        $id_venta = $con->lastInsertId(); // Obtener el ID de la venta recién insertada


        // 🔹 Insertar los productos del carrito
        if ($id_venta > 0 && isset($_SESSION['carrito']['articulos'])) {
            if (!isset($_SESSION['carrito']['articulos']) || empty($_SESSION['carrito']['articulos'])) {
                die("Error: El carrito está vacío.");
            }
            
            foreach ($_SESSION['carrito']['articulos'] as $clave => $cantidad) {
                $sql = $con->prepare("SELECT a.idarticulo, a.nombre, d.precio_venta AS precio FROM articulo a INNER JOIN detalle_ingreso d ON a.idarticulo = d.idarticulo WHERE a.idarticulo = ? AND a.condicion = 1");
                $sql->execute([$clave]);
                $row_prod = $sql->fetch(PDO::FETCH_ASSOC);

                if ($row_prod) {
                     
                    $precio = $row_prod['precio'];
                    $descuento = 0; // Ajusta el descuento si es necesario
                    $sql_insert = $con->prepare("INSERT INTO detalle_venta (idventa, idarticulo, cantidad, precio_venta, descuento) 
                                                 VALUES (?, ?, ?, ?, ?)");
                    $sql_insert->execute([$id_venta, $clave, $cantidad, $precio, $descuento]);
                }
            }

            // 🔹 Enviar correo de confirmación
            include 'clases/enviar_email.php';

            // 🔹 Vaciar carrito
            unset($_SESSION['carrito']);
        }
    } else {
        $error = "El pago no fue aprobado.";
    }
} else {
    $error = "La venta ya fue registrada previamente.";
}

// 🔹 Obtener los datos para mostrar la venta
$sql = $con->prepare("SELECT idventa, fecha_hora, email, total_venta FROM venta WHERE id_transaccion = ? AND estado = ? LIMIT 1");
$sql->execute([$payment_id, 'approved']);
$row = $sql->fetch(PDO::FETCH_ASSOC);

$id_venta = $row['idventa'] ?? '';
$fecha = $row['fecha_hora'] ?? ''; 
$total = $row['total_venta'] ?? '';

$sqlDet = $con->prepare("SELECT dv.cantidad, dv.precio_venta, a.nombre 
                         FROM detalle_venta dv
                         INNER JOIN articulo a ON dv.idarticulo = a.idarticulo
                         WHERE dv.idventa = ?");
$sqlDet->execute([$id_venta]);

include 'header.php';
?>

<body>
    <main>
        <div class="container">
            <?php if ($error) { ?>
                <div class="row">
                    <div class="col">
                        <h3><?php echo $error; ?></h3>
                    </div>
                </div>
            <?php } else { ?>
                <div class="row">
                    <div class="col">
                        <b>Folio de la compra: </b><?php echo htmlspecialchars($payment_id); ?><br>
                        <b>Fecha de la compra: </b><?php echo htmlspecialchars($fecha); ?><br>
                        <b>Total: </b><?php echo MONEDA . number_format($total, 2, '.', ','); ?><br>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Cantidad</th>
                                    <th>Producto</th>
                                    <th>Importe</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row_det = $sqlDet->fetch(PDO::FETCH_ASSOC)) { 
                                    $importe = $row_det['precio_venta'] * $row_det['cantidad']; ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row_det['cantidad']); ?></td>
                                        <td><?php echo htmlspecialchars($row_det['nombre']); ?></td>
                                        <td><?php echo MONEDA . number_format($importe, 2, '.', ','); ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php } ?>
        </div>
    </main>
    <br>
    <section id="footers">
        <?php include 'footer.php'; ?>
    </section>
</body>
</html>
