<?php
include_once '../php/conexion.php';

function obtenerHistorialCompras($num_documento) {
    global $pdo;
    $query = $pdo->prepare("
        SELECT v.*, p.*
        FROM venta v
        inner join persona p on p.idpersona =v.idcliente
        WHERE p.num_documento = :num_documento
        ORDER BY v.fecha_hora DESC
    ");
    $query->execute([':num_documento' => $num_documento]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerDetallesCompra($idventa) {
    global $pdo;
    $query = $pdo->prepare("
        SELECT v.fecha_hora, v.tipo_comprobante, v.forma_entrega, v.forma_pago, v.estado, v.total_venta,
               a.nombre, dv.cantidad, dv.precio_venta, dv.descuento
        FROM detalle_venta dv
        JOIN articulo a ON dv.idarticulo = a.idarticulo
        JOIN venta v ON v.idventa = dv.idventa
        WHERE dv.idventa = :idventa
    ");
    $query->execute([':idventa' => $idventa]);
    $detalles = $query->fetchAll(PDO::FETCH_ASSOC);

    // Obtener datos generales de la compra (los repetirá para cada artículo, pero solo necesitamos uno)
    if (!empty($detalles)) {
        $infoCompra = [
            "idventa" => $idventa,
            "fecha_hora" => $detalles[0]["fecha_hora"],
            "tipo_comprobante" => $detalles[0]["tipo_comprobante"],
            "forma_entrega" => $detalles[0]["forma_entrega"],
            "forma_pago" => $detalles[0]["forma_pago"],
            "estado" => $detalles[0]["estado"],
            "total_venta" => $detalles[0]["total_venta"],
            "articulos" => []
        ];

        foreach ($detalles as $articulo) {
            $infoCompra["articulos"][] = [
                "nombre" => $articulo["nombre"],
                "cantidad" => $articulo["cantidad"],
                "precio_venta" => $articulo["precio_venta"],
                "descuento" => $articulo["descuento"]
            ];
        }

        return $infoCompra;
    }

    return ["error" => "No se encontraron detalles para esta compra."];
}

?>
