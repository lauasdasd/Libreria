<?php
require_once '../php/conexion.php';

if (isset($_GET['subcategoria'])) {
    $subcategoria = $_GET['subcategoria'];
    $pdo = $conexion->conectar();

    $filtros = [];

    if ($subcategoria == 'celulares') {
        // Filtro por sistema operativo
        $stmt = $pdo->prepare("SELECT DISTINCT sistema_operativo FROM celulares ORDER BY sistema_operativo ASC");
        $stmt->execute();
        $filtros['sistema_operativo'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Filtro por RAM
        $stmt = $pdo->prepare("SELECT DISTINCT ram FROM celulares ORDER BY ram ASC");
        $stmt->execute();
        $filtros['ram'] = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // Filtro por almacenamiento
        $stmt = $pdo->prepare("SELECT DISTINCT almacenamiento FROM celulares ORDER BY almacenamiento ASC");
        $stmt->execute();
        $filtros['almacenamiento'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Agrega otros casos según las subcategorías (por ejemplo: notebooks, cámaras, etc.)
    
    echo json_encode($filtros);
}
?>
