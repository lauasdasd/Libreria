<?php
require_once "../php/conexion.php";
require_once "../php/fpdf/fpdf.php";

if (!isset($_GET['idventa'])) {
    die("ID de venta no especificado.");
}

$idventa = intval($_GET['idventa']);

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // --- Obtener datos de la venta ---
    $sqlVenta = "SELECT v.*, p.nombre AS cliente_nombre, p.email AS cliente_email, p.telefono AS cliente_telefono
                 FROM venta v
                 LEFT JOIN persona p ON v.idcliente = p.idpersona
                 WHERE v.idventa = ?";
    $stmtVenta = $pdo->prepare($sqlVenta);
    $stmtVenta->execute([$idventa]);
    $venta = $stmtVenta->fetch(PDO::FETCH_ASSOC);

    if (!$venta) {
        die("Venta no encontrada.");
    }

    // --- Obtener detalles ---
    $sqlDetalles = "SELECT dv.*, a.nombre AS articulo_nombre 
                    FROM detalle_venta dv
                    INNER JOIN articulo a ON dv.idarticulo = a.idarticulo
                    WHERE dv.idventa = ?";
    $stmtDetalles = $pdo->prepare($sqlDetalles);
    $stmtDetalles->execute([$idventa]);
    $detalles = $stmtDetalles->fetchAll(PDO::FETCH_ASSOC);

    // --- Clase personalizada PDF ---
    class PDF extends FPDF {
        function Header() {
            // Logo (ajustar ruta)
            $this->Image('../Stock_Quipu/media_quipu/logo_solo.png', 10, 8, 25);
            
            // Nombre empresa
            $this->SetFont('Arial', 'B', 16);
            $this->Cell(0, 10, utf8_decode(''), 0, 1, 'C');
            
            // Subtítulo
            $this->SetFont('Arial', '', 11);
            $this->Cell(0, 6, utf8_decode('Comprobante de Compra'), 0, 1, 'C');
            
            $this->Ln(5);
            $this->Line(10, 30, 200, 30); // línea superior separadora
            $this->Ln(5);
        }

        function Footer() {
            $this->SetY(-20);
            $this->SetFont('Arial', 'I', 8);
            $this->Cell(0, 10, utf8_decode('Gracias por su compra. Este documento no es una factura fiscal.'), 0, 0, 'C');
        }

        // Título de secciones con línea superior
        function SeccionTitulo($titulo) {
            $this->Ln(3);
            $this->Line(10, $this->GetY(), 200, $this->GetY());
            $this->Ln(3);
            $this->SetFont('Arial', 'B', 12);
            $this->Cell(0, 10, utf8_decode($titulo), 0, 1);
            $this->SetFont('Arial', '', 11);
        }
    }

    // --- Crear PDF ---
    $pdf = new PDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 11);

    // --- ENCABEZADO DEL COMPROBANTE ---
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(100, 8, utf8_decode("Comprobante N°: " . $venta['idventa']), 0, 0, 'L');
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 8, utf8_decode("Fecha: " . date("d/m/Y H:i", strtotime($venta['fecha_hora']))), 0, 1, 'R');

    $pdf->Cell(100, 8, utf8_decode("Estado: " . $venta['estado']), 0, 0, 'L');
    $pdf->Cell(0, 8, utf8_decode("Método de pago: " . ($venta['metodo_pago'] ?? 'Efectivo')), 0, 1, 'R');

    $pdf->Ln(5);

    // --- DATOS DEL CLIENTE ---
    $pdf->SeccionTitulo("Datos del cliente");
    $pdf->SetFont('Arial', '', 11);
    $pdf->Cell(0, 8, utf8_decode("Nombre: " . ($venta['cliente_nombre'] ?? $venta['nombre_cliente'] ?? 'Consumidor Final')), 0, 1);
    if (!empty($venta['cliente_email'])) $pdf->Cell(0, 8, utf8_decode("Email: " . $venta['cliente_email']), 0, 1);
    if (!empty($venta['cliente_telefono'])) $pdf->Cell(0, 8, utf8_decode("Teléfono: " . $venta['cliente_telefono']), 0, 1);
    $pdf->Ln(3);

    // --- DETALLE DE ARTÍCULOS ---
    $pdf->SeccionTitulo("Detalle de artículos");
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->SetFillColor(230, 230, 230);
    $pdf->Cell(20, 10, 'Cant.', 1, 0, 'C', true);
    $pdf->Cell(95, 10, 'Articulo', 1, 0, 'C', true);
    $pdf->Cell(35, 10, 'P. Unit.', 1, 0, 'C', true);
    $pdf->Cell(35, 10, 'Subtotal', 1, 1, 'C', true);

    $pdf->SetFont('Arial', '', 11);
    foreach ($detalles as $d) {
        $subtotal = $d['cantidad'] * $d['precio_venta'] - $d['descuento'];
        $pdf->Cell(20, 8, $d['cantidad'], 1, 0, 'C');
        $pdf->Cell(95, 8, utf8_decode($d['articulo_nombre']), 1, 0, 'L');
        $pdf->Cell(35, 8, '$' . number_format($d['precio_venta'], 2), 1, 0, 'R');
        $pdf->Cell(35, 8, '$' . number_format($subtotal, 2), 1, 1, 'R');
    }

    // --- TOTALES ---
    $pdf->Ln(5);
    $pdf->Line(10, $pdf->GetY(), 200, $pdf->GetY());
    $pdf->Ln(3);
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(0, 10, utf8_decode("Total: $" . number_format($venta['total_venta'], 2)), 0, 1, 'R');

    // --- Salida ---
    $pdf->Output('I', 'comprobante_compra_' . $venta['idventa'] . '.pdf');

} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}
?>
