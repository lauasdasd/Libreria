<?php
require_once '../modelos/conexion.php';

if (isset($_GET['accion']) && $_GET['accion'] === 'obtener_filtros_tecnologia') {
    $idsubcategoria = isset($_GET['subcategoria']) ? $_GET['subcategoria'] : null;

    if ($idsubcategoria) {
        $pdo = Conexion::conectar();
        $sql = "SELECT nombre FROM sub_categorias WHERE idsub_categorias = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idsubcategoria]);
        $sub = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($sub) {
            $nombreSub = strtolower($sub['nombre']);
            $filtros = [];

            if ($nombreSub === 'celulares') {
                $filtros = [
                    'ram' => ['2GB', '4GB', '6GB'],
                    'almacenamiento' => ['16GB', '32GB', '64GB'],
                    'sistema_operativo' => ['Android', 'iOS']
                ];
            } elseif ($nombreSub === 'parlantes') {
                $filtros = [
                    'potencia' => ['10W', '20W', '30W'],
                    'tipo_conexion' => ['Bluetooth', 'AUX', 'USB']
                ];
            } elseif ($nombreSub === 'camaras') {
                $filtros = [
                    'resolucion' => ['720p', '1080p', '4K'],
                    'vision_nocturna' => ['Sí', 'No']
                ];
            }

            if (!empty($filtros)) {
                echo json_encode($filtros);
            } else {
                echo json_encode(['mensaje' => 'Subcategoría válida pero sin filtros definidos']);
            }
        } else {
            echo json_encode(['error' => 'Subcategoría no encontrada en la base de datos']);
        }
    } else {
        echo json_encode(['error' => 'Subcategoría no definida']);
    }
}
