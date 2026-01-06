<?php 
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

class Consultas
{
    //Implementamos nuestro constructor
    public function __construct()
    {
    }

    //Implementar un método para listar los registros de compras por fecha
    public function comprasfecha($fecha_inicio, $fecha_fin)
    {
        $sql = "SELECT DATE(i.fecha_hora) AS fecha, u.nombre AS usuario, p.nombre AS proveedor, 
                i.tipo_comprobante, i.serie_comprobante, i.num_comprobante, i.total_compra, 
                i.impuesto, i.estado 
                FROM ingreso i 
                INNER JOIN persona p ON i.idproveedor = p.idpersona 
                INNER JOIN usuario u ON i.idusuario = u.idusuario 
                WHERE DATE(i.fecha_hora) >= '$fecha_inicio' AND DATE(i.fecha_hora) <= '$fecha_fin'";
        return ejecutarConsulta($sql);
    }

    //Implementar un método para listar los registros de ventas por fecha y cliente
    public function ventasfechacliente($fecha_inicio, $fecha_fin, $idcliente)
    {
        $sql = "SELECT DATE(v.fecha_hora) AS fecha, p.nombre AS cliente, 
                v.tipo_comprobante, v.serie_comprobante, v.num_comprobante, v.total_venta, 
                v.impuesto, v.estado 
                FROM venta v 
                INNER JOIN persona p ON v.idcliente = p.idpersona 
                WHERE DATE(v.fecha_hora) >= '$fecha_inicio' AND DATE(v.fecha_hora) <= '$fecha_fin' 
                AND v.idcliente = '$idcliente'";
        return ejecutarConsulta($sql);
    }

    //Obtener el total de compras de hoy
    public function totalcomprahoy()
    {
        $sql = "SELECT IFNULL(SUM(total_compra), 0) AS total_compra 
                FROM ingreso 
                WHERE DATE(fecha_hora) = CURDATE()";
        return ejecutarConsulta($sql);
    }

    //Obtener el total de ventas de hoy
    public function totalventahoy()
    {
        $sql = "SELECT IFNULL(SUM(total_venta), 0) AS total_venta 
                FROM venta 
                WHERE DATE(fecha_hora) = CURDATE()";
        return ejecutarConsulta($sql);
    }

    //Obtener las compras de los últimos 10 días
    public function comprasultimos_10dias()
	{
		$sql = "SELECT DATE(fecha_hora) AS fecha, 
					SUM(total_compra) AS total 
				FROM ingreso 
				GROUP BY DATE(fecha_hora) 
				ORDER BY fecha DESC 
				LIMIT 0, 10";
		return ejecutarConsulta($sql);
	}

    //Obtener las ventas de los últimos 12 meses
    public function ventasultimos_12meses()
    {
        $sql = "SELECT DATE_FORMAT(fecha_hora, '%Y-%m') AS fecha, 
                SUM(total_venta) AS total 
                FROM venta 
                GROUP BY DATE_FORMAT(fecha_hora, '%Y-%m') 
                ORDER BY MAX(fecha_hora) DESC 
                LIMIT 0, 10";
        return ejecutarConsulta($sql);
    }
}
?>