<?php
require_once 'header.php';
require_once '../php/conexion.php';

$query = isset($_GET['query']) ? $_GET['query'] : '';
$resultados = [];

try {
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 16;
    $offset = ($page - 1) * $limit;

    // 🚀 Consulta principal con paginación real
    $sql = "
        SELECT *
        FROM (
            SELECT 
                ROW_NUMBER() OVER (ORDER BY a.idarticulo DESC) AS row_num,
                'Libro' AS categoria,
                a.idarticulo,
                a.nombre,
                GROUP_CONCAT(DISTINCT au.nombre SEPARATOR ', ') AS descripcion,
                di.precio_venta,
                a.imagen
            FROM articulo a
            INNER JOIN (
                SELECT d1.idarticulo, d1.precio_venta
                FROM detalle_ingreso d1
                INNER JOIN (
                    SELECT idarticulo, MAX(iddetalle_ingreso) AS max_id
                    FROM detalle_ingreso
                    GROUP BY idarticulo
                ) d2 ON d1.idarticulo = d2.idarticulo AND d1.iddetalle_ingreso = d2.max_id
            ) di ON di.idarticulo = a.idarticulo
            INNER JOIN libros l ON a.idarticulo = l.idarticulo
            LEFT JOIN libro_autor la ON l.idlibro = la.idlibro
            LEFT JOIN autores au ON la.idautor = au.idautor
            INNER JOIN sub_categorias sc ON sc.idsub_categorias = a.idsub_categorias
            INNER JOIN categoria c ON c.idcategoria = sc.idcategoria
            WHERE a.nombre LIKE :query
               OR c.nombre LIKE :query
               OR sc.nombre LIKE :query
               OR au.nombre LIKE :query
            GROUP BY a.idarticulo

            UNION ALL

            SELECT 
                ROW_NUMBER() OVER (ORDER BY a.idarticulo DESC) AS row_num,
                'Celular' AS categoria,
                a.idarticulo,
                a.nombre,
                ce.marca AS descripcion,
                di.precio_venta,
                a.imagen
            FROM articulo a
            INNER JOIN (
                SELECT d1.idarticulo, d1.precio_venta
                FROM detalle_ingreso d1
                INNER JOIN (
                    SELECT idarticulo, MAX(iddetalle_ingreso) AS max_id
                    FROM detalle_ingreso
                    GROUP BY idarticulo
                ) d2 ON d1.idarticulo = d2.idarticulo AND d1.iddetalle_ingreso = d2.max_id
            ) di ON di.idarticulo = a.idarticulo
            INNER JOIN celulares ce ON a.idarticulo = ce.idarticulo
            WHERE a.nombre LIKE :query OR ce.marca LIKE :query

            UNION ALL

            SELECT 
                ROW_NUMBER() OVER (ORDER BY a.idarticulo DESC) AS row_num,
                'Cámara' AS categoria,
                a.idarticulo,
                a.nombre,
                ca.marca AS descripcion,
                di.precio_venta,
                a.imagen
            FROM articulo a
            INNER JOIN (
                SELECT d1.idarticulo, d1.precio_venta
                FROM detalle_ingreso d1
                INNER JOIN (
                    SELECT idarticulo, MAX(iddetalle_ingreso) AS max_id
                    FROM detalle_ingreso
                    GROUP BY idarticulo
                ) d2 ON d1.idarticulo = d2.idarticulo AND d1.iddetalle_ingreso = d2.max_id
            ) di ON di.idarticulo = a.idarticulo
            INNER JOIN camaras ca ON a.idarticulo = ca.idarticulo
            WHERE a.nombre LIKE :query OR ca.marca LIKE :query

            UNION ALL

            SELECT 
                ROW_NUMBER() OVER (ORDER BY a.idarticulo DESC) AS row_num,
                'Parlante' AS categoria,
                a.idarticulo,
                a.nombre,
                p.marca AS descripcion,
                di.precio_venta,
                a.imagen
            FROM articulo a
            INNER JOIN (
                SELECT d1.idarticulo, d1.precio_venta
                FROM detalle_ingreso d1
                INNER JOIN (
                    SELECT idarticulo, MAX(iddetalle_ingreso) AS max_id
                    FROM detalle_ingreso
                    GROUP BY idarticulo
                ) d2 ON d1.idarticulo = d2.idarticulo AND d1.iddetalle_ingreso = d2.max_id
            ) di ON di.idarticulo = a.idarticulo
            INNER JOIN parlantes p ON a.idarticulo = p.idarticulo
            WHERE a.nombre LIKE :query OR p.marca LIKE :query
        ) AS resultados
        WHERE row_num > :offset AND row_num <= (:offset + :limit)
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':query', "%$query%", PDO::PARAM_STR);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 🔢 Conteo total (igual que antes)
    $countSql = "
        SELECT COUNT(*) FROM (
            (SELECT a.idarticulo
             FROM articulo a
             INNER JOIN libros l ON a.idarticulo = l.idarticulo
             LEFT JOIN libro_autor la ON l.idlibro = la.idlibro
             LEFT JOIN autores au ON la.idautor = au.idautor
             WHERE a.nombre LIKE :query OR au.nombre LIKE :query)
            UNION
            (SELECT a.idarticulo
             FROM articulo a
             INNER JOIN celulares ce ON a.idarticulo = ce.idarticulo
             WHERE a.nombre LIKE :query OR ce.marca LIKE :query)
            UNION
            (SELECT a.idarticulo
             FROM articulo a
             INNER JOIN camaras ca ON a.idarticulo = ca.idarticulo
             WHERE a.nombre LIKE :query OR ca.marca LIKE :query)
            UNION
            (SELECT a.idarticulo
             FROM articulo a
             INNER JOIN parlantes p ON a.idarticulo = p.idarticulo
             WHERE a.nombre LIKE :query OR p.marca LIKE :query)
        ) AS total
    ";
    $countStmt = $pdo->prepare($countSql);
    $countStmt->bindValue(':query', "%$query%", PDO::PARAM_STR);
    $countStmt->execute();
    $totalResults = $countStmt->fetchColumn();
    $totalPages = ceil($totalResults / $limit);

} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error en la consulta: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultados de búsqueda</title>
  <link rel="stylesheet" href="../Stock_Quipu/public/css/busqueda.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<div class="container my-4">
    <h2 class="text-center mb-4">
        <i class="bi bi-arrow-left-circle back-icon" role="button" onclick="history.back()"></i>
        Resultados de búsqueda para: "<?php echo htmlspecialchars($query); ?>"
    </h2>

    <?php if (count($resultados) > 0): ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            <?php foreach ($resultados as $resultado): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <img src="../Stock_Quipu/files/articulos/<?php echo htmlspecialchars($resultado['imagen']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($resultado['nombre']); ?>">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate"><?php echo htmlspecialchars($resultado['nombre']); ?></h5>
                            <p class="card-text text-truncate"><?php echo htmlspecialchars($resultado['descripcion']); ?></p>
                            <p class="fw-bold text-success">$<?php echo htmlspecialchars($resultado['precio_venta']); ?></p>
                            <?php
                                $archivo_detalle = match($resultado['categoria']) {
                                    'Libro' => 'detalles_articulo.php',
                                    'Celular' => 'detalles_tecnologia.php',
                                    'Cámara' => 'detalles_tecnologia.php',
                                    'Parlante' => 'detalles_tecnologia.php',
                                    default => 'detalles_articulo.php',
                                };
                            ?>
                            <a href="<?php echo $archivo_detalle; ?>?id=<?php echo $resultado['idarticulo']; ?>" class="btn btn-warning mt-auto">Ver detalles</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Paginación -->
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?query=<?php echo urlencode($query); ?>&page=<?php echo $page - 1; ?>">Anterior</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                        <a class="page-link" href="?query=<?php echo urlencode($query); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?query=<?php echo urlencode($query); ?>&page=<?php echo $page + 1; ?>">Siguiente</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

    <?php else: ?>
        <div class="alert alert-warning text-center">No se encontraron resultados para la búsqueda.</div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>
