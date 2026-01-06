<?php
require_once "../php/conexion.php";

$subcategoria = $_GET['subcategoria'] ?? '';
$filtros = [];

switch ($subcategoria) {
    case 'Celulares':
        $filtros['marca'] = obtenerValoresUnicos($pdo, 'articulo', 'marca', "JOIN celulares c ON a.idarticulo = c.idarticulo");
        $filtros['ram'] = obtenerValoresUnicos($pdo, 'celulares', 'ram');
        $filtros['almacenamiento'] = obtenerValoresUnicos($pdo, 'celulares', 'almacenamiento');
        $filtros['sistema_operativo'] = obtenerValoresUnicos($pdo, 'celulares', 'sistema_operativo');
        break;

    case 'Accesorios':
        $filtros['tipo'] = obtenerValoresUnicos($pdo, 'accesorios', 'tipo');
         $filtros['marca'] = obtenerValoresUnicos($pdo, 'accesorios', 'marca');
        break;

    case 'Camaras':
        $filtros['marca'] = obtenerValoresUnicos($pdo, 'articulo', 'marca', "JOIN camaras c ON a.idarticulo = c.idarticulo");
        $filtros['conectividad'] = obtenerValoresUnicos($pdo, 'camaras', 'conectividad');
        $filtros['resolucion'] = obtenerValoresUnicos($pdo, 'camaras', 'resolucion');
        break;

    case 'Parlantes':
        $filtros['marca'] = obtenerValoresUnicos($pdo, 'articulo', 'marca', "JOIN parlantes p ON a.idarticulo = p.idarticulo");
        $filtros['potencia'] = obtenerValoresUnicos($pdo, 'parlantes', 'potencia');
        $filtros['tipo_conexion'] = obtenerValoresUnicos($pdo, 'parlantes', 'tipo_conexion');
        $filtros['bateria'] = obtenerValoresUnicos($pdo, 'parlantes', 'bateria');
        break;
}

echo json_encode($filtros);

function obtenerValoresUnicos($pdo, $tabla, $columna, $join = '') {
    try {
        $sql = "SELECT DISTINCT $columna FROM $tabla";
        if ($join) {
            $sql = "SELECT DISTINCT $columna FROM articulo a $join";
        }
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        return [];
    }
}
