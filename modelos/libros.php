<?php
// Incluir la conexión a la base de datos
require_once '../php/conexion.php';

// Ajustes en la consulta de libros
function obtenerLibros($pagina_actual = 1, $libros_por_pagina = 12, $orden = 'nombre', $filtro_subcategoria = null, $filtro_precio = null, $filtro_autor = null) {
    global $pdo;

    $inicio = ($pagina_actual - 1) * $libros_por_pagina;
    $params = [];

    // Subquery: obtener el último detalle_ingreso y datos del libro por artículo
    $sql = "SELECT 
                a.idarticulo,
                a.nombre AS nombre,
                a.imagen,
                a.stock,
                a.descripcion,
                sc.nombre AS sub_categoria,
                l.idlibro,
                l.editorial,
                l.paginas,
                di.precio_venta AS precio,
                GROUP_CONCAT(au.nombre SEPARATOR ', ') AS autores
            FROM articulo a
            JOIN sub_categorias sc ON a.idsub_categorias = sc.idsub_categorias
            JOIN (
                SELECT l1.idarticulo, l1.idlibro, l1.editorial, l1.paginas
                FROM libros l1
            ) l ON a.idarticulo = l.idarticulo
            JOIN (
                SELECT d1.idarticulo, d1.precio_venta
                FROM detalle_ingreso d1
                INNER JOIN (
                    SELECT idarticulo, MAX(iddetalle_ingreso) AS max_id
                    FROM detalle_ingreso
                    GROUP BY idarticulo
                ) d2 ON d1.idarticulo = d2.idarticulo AND d1.iddetalle_ingreso = d2.max_id
            ) di ON a.idarticulo = di.idarticulo
            LEFT JOIN libro_autor la ON l.idlibro = la.idlibro
            LEFT JOIN autores au ON la.idautor = au.idautor
            WHERE sc.idcategoria = 20";

    // Filtro por subcategoría
    if (!empty($filtro_subcategoria)) {
        $sql .= " AND sc.nombre = :filtro_subcategoria";
        $params[':filtro_subcategoria'] = $filtro_subcategoria;
    }

    // Filtro por precio
    if (!empty($filtro_precio)) {
        $rangoPrecios = explode(",", $filtro_precio);
        $condiciones_precio = [];
        foreach ($rangoPrecios as $index => $rango) {
            if ($rango == '0-1500') {
                $condiciones_precio[] = "(di.precio_venta BETWEEN :precio_min$index AND :precio_max$index)";
                $params[":precio_min$index"] = 0;
                $params[":precio_max$index"] = 1500;
            } elseif ($rango == '1500-5000') {
                $condiciones_precio[] = "(di.precio_venta BETWEEN :precio_min$index AND :precio_max$index)";
                $params[":precio_min$index"] = 1500;
                $params[":precio_max$index"] = 5000;
            } elseif ($rango == '5000-10000') {
                $condiciones_precio[] = "(di.precio_venta BETWEEN :precio_min$index AND :precio_max$index)";
                $params[":precio_min$index"] = 5000;
                $params[":precio_max$index"] = 10000;
            } elseif ($rango == '10000-mas') {
                $condiciones_precio[] = "(di.precio_venta > :precio_min$index)";
                $params[":precio_min$index"] = 10000;
            }
        }
        if (!empty($condiciones_precio)) {
            $sql .= " AND (" . implode(" OR ", $condiciones_precio) . ")";
        }
    }

    // Filtro por autor
    if (!empty($filtro_autor)) {
        $sql .= " AND l.idlibro IN (
                    SELECT idlibro FROM libro_autor WHERE idautor = :idautor
                  )";
        $params[':idautor'] = $filtro_autor;
    }

    // Agrupar por artículo para concatenar autores
    $sql .= " GROUP BY a.idarticulo, a.nombre, a.imagen, a.stock, a.descripcion, sc.nombre, l.idlibro, l.editorial, l.paginas, di.precio_venta";

    // Ordenamiento
    if ($orden == 'precio_asc') {
        $sql .= " ORDER BY precio ASC";
    } elseif ($orden == 'precio_desc') {
        $sql .= " ORDER BY precio DESC";
    } else {
        $sql .= " ORDER BY a.nombre ASC";
    }

    // Límite y paginación
    $sql .= " LIMIT :inicio, :libros_por_pagina";

    $stmt = $pdo->prepare($sql);

    // Bind de parámetros dinámicos
    foreach ($params as $key => $value) {
        if (strpos($key, 'precio') !== false) {
            $stmt->bindValue($key, $value, PDO::PARAM_INT);
        } else {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
    }

    $stmt->bindValue(':inicio', (int)$inicio, PDO::PARAM_INT);
    $stmt->bindValue(':libros_por_pagina', (int)$libros_por_pagina, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// ✅ Total de libros (igual que arriba pero con COUNT)
function obtenerTotalLibros($filtro_subcategoria = null, $filtro_precio = null, $filtro_autor = null) {
    global $pdo;

    $sql = "SELECT COUNT(DISTINCT a.idarticulo) AS total_libros
            FROM articulo a
            JOIN sub_categorias sc ON a.idsub_categorias = sc.idsub_categorias
            JOIN libros l ON a.idarticulo = l.idarticulo
            JOIN detalle_ingreso di ON a.idarticulo = di.idarticulo
            LEFT JOIN libro_autor la ON l.idlibro = la.idlibro
            WHERE sc.idcategoria = 20";

    $params = [];

    if ($filtro_subcategoria) {
        $sql .= " AND sc.nombre = :filtro_subcategoria";
        $params[':filtro_subcategoria'] = $filtro_subcategoria;
    }

    if ($filtro_autor) {
        $sql .= " AND la.idautor = :idautor";
        $params[':idautor'] = $filtro_autor;
    }

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->execute();
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    return $res['total_libros'];
}


function obtenerAutores($limite = 10, $buscar = null) {
    global $pdo;

    // Consulta base: contar libros por autor
    $sql = "SELECT 
                a.idautor, 
                a.nombre, 
                COUNT(la.idlibro) AS cantidad_libros
            FROM autores a
            LEFT JOIN libro_autor la ON a.idautor = la.idautor
            LEFT JOIN libros l ON la.idlibro = l.idlibro
            WHERE 1 = 1";

    $params = [];

    // 🔍 Si hay búsqueda, filtramos por nombre
    if (!empty($buscar)) {
        $sql .= " AND a.nombre LIKE :buscar";
        $params[':buscar'] = "%$buscar%";
    }

    $sql .= " GROUP BY a.idautor, a.nombre
              ORDER BY cantidad_libros DESC";

    // 🔝 Si no hay búsqueda, limitamos a los top 10
    if (empty($buscar)) {
        $sql .= " LIMIT :limite";
    }

    $stmt = $pdo->prepare($sql);

    // Vincular parámetros
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    if (empty($buscar)) {
        $stmt->bindValue(':limite', (int)$limite, PDO::PARAM_INT);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



// Función para obtener todas las subcategorías disponibles
function obtenerSubcategorias() {
    global $pdo;  // Declarar que se va a usar la variable global $pdo

    $sql = "SELECT idsub_categorias, nombre FROM sub_categorias WHERE idcategoria = 20";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

class Libros {
// Método para obtener los detalles de un libro por su ID de artículo
public function obtenerDetallesLibro($id_articulo) {
    global $pdo;  // Usar la conexión global definida en conexion.php

    // Consulta SQL para obtener los detalles del libro
    $query = "SELECT l.autor, l.editorial, l.paginas 
              FROM libros l 
              JOIN articulo a ON l.idarticulo = a.idarticulo 
              WHERE l.idarticulo = :id_articulo";

    // Preparar la consulta
    $stmt = $pdo->prepare($query);

    // Ejecutar la consulta
    $stmt->execute([':id_articulo' => $id_articulo]);

    // Retornar los resultados
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}
?>


