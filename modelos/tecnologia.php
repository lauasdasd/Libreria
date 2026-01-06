<?php
require_once '../php/conexion.php';

function obtenerTecnologia(
    $pagina_actual = 1, 
    $productos_por_pagina = 12, 
    $orden = 'nombre', 
    $filtro_subcategoria = null, 
    $filtro_precio = null, 
    $filtro_marca = null,
    $filtro_ram = null,
    $filtro_almacenamiento = null,
    $filtro_sistema_operativo = null,
    $filtro_tipo_accesorio = null,
    $filtro_resolucion = null,
    $filtro_tipo_parlante = null
) {
    global $pdo;

    $inicio = ($pagina_actual - 1) * $productos_por_pagina;

    $sql = "SELECT 
                DISTINCT a.idarticulo AS idarticulo_articulo, 
                a.nombre AS nombre, 
                di.precio_venta AS precio, 
                a.imagen,
                a.stock, 
                a.descripcion, 
                sc.nombre AS sub_categoria,
                COALESCE(c.marca, p.marca, cam.marca) AS marca,
                c.*,
                p.*,
                cam.*,
                acc.*
            FROM 
                articulo a
            JOIN 
                sub_categorias sc ON a.idsub_categorias = sc.idsub_categorias
            left JOIN 
                celulares c ON a.idarticulo = c.idarticulo
            left JOIN 
                parlantes p ON a.idarticulo = p.idarticulo
            left JOIN 
                camaras cam ON a.idarticulo = cam.idarticulo
            left Join
                accesorios acc on a.idarticulo = acc.idarticulo
            JOIN 
                detalle_ingreso di ON a.idarticulo = di.idarticulo
            WHERE 
                sc.idcategoria = 23
                AND di.iddetalle_ingreso = (
            SELECT MAX(d2.iddetalle_ingreso)
            FROM detalle_ingreso d2
            WHERE d2.idarticulo = a.idarticulo
        )
        ";

    $params = [];

    if ($filtro_subcategoria) {
        $sql .= " AND sc.nombre = :filtro_subcategoria";
        $params[':filtro_subcategoria'] = $filtro_subcategoria;
    }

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

    if ($filtro_marca) {
        $sql .= " AND (
            c.marca = :filtro_marca 
            OR p.marca = :filtro_marca 
            OR cam.marca = :filtro_marca
        )";
        $params[':filtro_marca'] = $filtro_marca;
    }
    if ($filtro_ram) {
        $sql .= " AND c.ram = :filtro_ram";
        $params[':filtro_ram'] = $filtro_ram;
    }

    if ($filtro_almacenamiento) {
        $sql .= " AND c.almacenamiento = :filtro_almacenamiento";
        $params[':filtro_almacenamiento'] = $filtro_almacenamiento;
    }

    if ($filtro_sistema_operativo) {
        $sql .= " AND c.sistema_operativo = :filtro_sistema_operativo";
        $params[':filtro_sistema_operativo'] = $filtro_sistema_operativo;
    }

    if ($filtro_tipo_accesorio) {
        $sql .= " AND acc.tipo = :filtro_tipo_accesorio";
        $params[':filtro_tipo_accesorio'] = $filtro_tipo_accesorio;
    }

    if ($filtro_resolucion) {
        $sql .= " AND cam.resolucion = :filtro_resolucion";
        $params[':filtro_resolucion'] = $filtro_resolucion;
    }

    if ($filtro_tipo_parlante) {
        $sql .= " AND p.tipo_parlante = :filtro_tipo_parlante";
        $params[':filtro_tipo_parlante'] = $filtro_tipo_parlante;
    }

    if ($orden == 'precio_asc') {
        $sql .= " ORDER BY precio ASC";
    } elseif ($orden == 'precio_desc') {
        $sql .= " ORDER BY precio DESC";
    } else {
        $sql .= " ORDER BY a.nombre ASC";
    }
    
    // Concatenar los valores directamente
    $sql .= " LIMIT $inicio, $productos_por_pagina";
    
    $stmt = $pdo->prepare($sql);
    
    // Bind para otros valores
    foreach ($params as $key => $value) {
        if (strpos($key, 'precio') !== false) {
            $stmt->bindValue($key, $value, PDO::PARAM_INT);
        } else {
            $stmt->bindValue($key, $value, PDO::PARAM_STR);
        }
    }
    

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);


}

function obtenerTotalTecnologia($filtro_subcategoria = null, $filtro_precio = null, $filtro_marca = null) {
    global $pdo;

    $sql = "SELECT COUNT(DISTINCT a.idarticulo) AS total
            FROM articulo a
            JOIN sub_categorias sc ON a.idsub_categorias = sc.idsub_categorias
            LEFT JOIN celulares c ON a.idarticulo = c.idarticulo
            LEFT JOIN parlantes p ON a.idarticulo = p.idarticulo
            LEFT JOIN camaras cam ON a.idarticulo = cam.idarticulo
            JOIN detalle_ingreso di ON a.idarticulo = di.idarticulo
            WHERE sc.idcategoria = 23 AND a.stock > 0";

    $params = [];

    if ($filtro_subcategoria) {
        $sql .= " AND sc.nombre = :filtro_subcategoria";
        $params[':filtro_subcategoria'] = $filtro_subcategoria;
    }

    if ($filtro_precio) {
        if ($filtro_precio == '0-1500') {
            $sql .= " AND di.precio_venta BETWEEN 0 AND 1500";
        } elseif ($filtro_precio == '1500-5000') {
            $sql .= " AND di.precio_venta BETWEEN 1500 AND 5000";
        } elseif ($filtro_precio == '5000-10000') {
            $sql .= " AND di.precio_venta BETWEEN 5000 AND 10000";
        } elseif ($filtro_precio == '10000-mas') {
            $sql .= " AND di.precio_venta > 10000";
        }
    }

    if ($filtro_marca) {
        $sql .= " AND (
            c.marca = :filtro_marca 
            OR p.marca = :filtro_marca 
            OR cam.marca = :filtro_marca
        )";
        $params[':filtro_marca'] = $filtro_marca;
    }

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultado['total'];
}

function obtenerSubcategoriasTecnologia() {
    global $pdo;

    $sql = "SELECT idsub_categorias, nombre FROM sub_categorias WHERE idcategoria = 23";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerMarcasTecnologia($subcategoria = null) {
    global $pdo;

    // Listado de tablas válidas para evitar inyección
    $tablasValidas = ['Celulares', 'Parlantes', 'camaras'];

    if ($subcategoria === null || $subcategoria === '') {
        // Si no se especifica subcategoría, traer todas las marcas
        $sql = "
            SELECT DISTINCT marca FROM Celulares
            UNION
            SELECT DISTINCT marca FROM Parlantes
            UNION
            SELECT DISTINCT marca FROM camaras
        ";

        $stmt = $pdo->prepare($sql);
    } elseif (in_array($subcategoria, $tablasValidas)) {
        // Si se pasa una subcategoría válida, armar la consulta directamente
        $sql = "SELECT DISTINCT marca FROM $subcategoria";
        $stmt = $pdo->prepare($sql);
    } else {
        // Si la subcategoría no es válida, retornar array vacío
        return [];
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

class Tecnologia {
        // Método para obtener los detalles de un producto tecnológico por su ID de artículo
    public function obtenerDetallesTecnologia($id_articulo) {
        global $pdo;

        // Consulta para obtener los detalles
        $query = "SELECT c.marca, c.modelo, c.sistema_operativo, c.ram, c.almacenamiento 
                  FROM celulares c
                  JOIN articulo a ON c.idarticulo = a.idarticulo
                  WHERE c.idarticulo = :id_articulo
                  UNION
                  SELECT p.marca, p.potencia, p.tipo_conexion, p.bateria, p.impedancia
                  FROM parlantes p
                  JOIN articulo a ON p.idarticulo = a.idarticulo
                  WHERE p.idarticulo = :id_articulo
                  UNION
                  SELECT cam.tipo, cam.resolucion, cam.vision_nocturna, cam.almacenamiento, cam.conectividad
                  FROM camaras cam
                  JOIN articulo a ON cam.idarticulo = a.idarticulo
                  WHERE cam.idarticulo = :id_articulo";

        $stmt = $pdo->prepare($query);
        $stmt->execute([':id_articulo' => $id_articulo]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerSubcategorias() {
        global $pdo;
        $stmt = $pdo->prepare("SELECT nombre FROM subcategoria WHERE tipo = 'tecnologia'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerMarcas() {
        global $pdo;
        $stmt = $pdo->prepare("SELECT DISTINCT marca FROM celulares ORDER BY marca ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>