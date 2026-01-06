<?php
// detalles_compra.php

include '../php/conexion.php'; // Asegúrate de tener la conexión incluida

// Verificamos si se ha enviado el idventa a través de la URL
if (isset($_GET['idventa'])) {
    $idventa = $_GET['idventa'];

    try {
        // Consulta para obtener los detalles de la compra
        $query = "
            SELECT v.idventa, v.fecha_hora, c.nombre AS cliente, v.tipo_comprobante, 
                   v.forma_entrega, v.forma_pago, v.estado, v.total_venta
            FROM ventas v
            JOIN clientes c ON v.idcliente = c.idcliente
            WHERE v.idventa = :idventa
        ";
        $stmt = $pdo->prepare($query);
        $stmt->execute([':idventa' => $idventa]);
        $venta = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($venta) {
            // Obtener los detalles de los artículos comprados
            $queryArticulos = "
                SELECT a.nombre, da.cantidad, da.precio_venta, da.descuento, a.imagen
                FROM detalle_venta da
                JOIN articulo a ON da.idarticulo = a.idarticulo
                WHERE da.idventa = :idventa
            ";
            $stmtArticulos = $pdo->prepare($queryArticulos);
            $stmtArticulos->execute([':idventa' => $idventa]);
            $articulos = $stmtArticulos->fetchAll(PDO::FETCH_ASSOC);

            // Devolver los detalles como JSON
            echo json_encode([
                'idventa' => $venta['idventa'],
                'fecha_hora' => $venta['fecha_hora'],
                'cliente' => $venta['cliente'],
                'tipo_comprobante' => $venta['tipo_comprobante'],
                'forma_entrega' => $venta['forma_entrega'],
                'forma_pago' => $venta['forma_pago'],
                'estado' => $venta['estado'],
                'total_venta' => $venta['total_venta'],
                'articulos' => $articulos
            ]);
        } else {
            echo json_encode(['error' => 'Compra no encontrada']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Error en la base de datos: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'ID de venta no especificado']);
}
?>
