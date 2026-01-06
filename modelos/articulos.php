<?php
// Incluir la conexión
require_once '../php/conexion.php';



 function getArticuloById($idarticulo) {
    global $pdo;

    $sql = "SELECT 
                a.*, 
                (SELECT nombre FROM sub_categorias WHERE idsub_categorias = a.idsub_categorias) AS sub_categoria,
                d.precio_venta AS precio, 
                l.editorial,
                l.paginas,
                GROUP_CONCAT(DISTINCT au.nombre SEPARATOR ', ') AS autor
            FROM articulo a
            JOIN detalle_ingreso d ON a.idarticulo = d.idarticulo
            LEFT JOIN libros l ON a.idarticulo = l.idarticulo
            LEFT JOIN libro_autor la ON l.idlibro = la.idlibro
            LEFT JOIN autores au ON la.idautor = au.idautor
            WHERE a.idarticulo = :id
              AND d.iddetalle_ingreso = (
                    SELECT MAX(d2.iddetalle_ingreso)
                    FROM detalle_ingreso d2
                    WHERE d2.idarticulo = a.idarticulo
              ) AND a.condicion = 1
            GROUP BY a.idarticulo, d.precio_venta, l.editorial, l.paginas
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $idarticulo, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


class ArticulosBusqueda{
    public function buscarArticulos($query) {
        global $pdo;
$sql = "SELECT 
            a.idarticulo, 
            a.nombre, 
            a.imagen, 
            c.nombre AS categoria, 
            s.nombre AS subcategorias,
            (
                SELECT d2.precio_venta
                FROM detalle_ingreso d2
                WHERE d2.idarticulo = a.idarticulo
                ORDER BY d2.iddetalle_ingreso DESC
                LIMIT 1
            ) AS precio_venta
        FROM articulo a
        INNER JOIN categoria c ON a.idcategoria = c.idcategoria
        LEFT JOIN sub_categorias s ON a.idsub_categorias = s.idsub_categorias
        WHERE a.condicion = 1
          AND (a.nombre LIKE ? 
               OR c.nombre LIKE ? 
               OR s.nombre LIKE ?)
        LIMIT 10";

        $query = "%$query%";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$query, $query, $query]);  // Ejecutamos la consulta con 4 parámetros
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


?>
