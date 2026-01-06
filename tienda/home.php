<?php include 'header.php'; ?>
<?php
include "../Stock_Quipu/config/conexion.php";
$subcategoria = isset($_GET['subcategoria']) && $_GET['subcategoria'] !== '' ? (int)$_GET['subcategoria'] : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Página Principal</title>
  <link rel="stylesheet" href="../Stock_Quipu/public/css/main.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">
</head>

<body>
<main>

<!-- 🖼 Banner principal con Bootstrap Carousel -->
<section id="inicio" class="mb-5">
    <div id="carouselLibros" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicadores -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselLibros" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselLibros" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselLibros" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <!-- Slides -->
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="../Stock_Quipu/media_quipu/banners/banner1.png" class="d-block w-100 banner-img" alt="Destacado 1">
            </div>
            <div class="carousel-item">
                <img src="../Stock_Quipu/media_quipu/banners/banner2.png" class="d-block w-100 banner-img" alt="Destacado 2">
            </div>
            <div class="carousel-item">
                <img src="../Stock_Quipu/media_quipu/banners/1.png" class="d-block w-100 banner-img" alt="Destacado 3">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Título del Banner 3</h5>
                    <p>Descripción opcional para el banner 3.</p>
                </div>
            </div>
        </div>

        <!-- Controles -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselLibros" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselLibros" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
</section>


    <section id="cat-libros" class="mb-5">
<div class="container-libros d-flex flex-wrap gap-3 justify-content-center">

    <!-- 📘 Card Libro Destacado -->
<div class="card shadow-sm libro-card">
    <div class="card-body d-flex flex-column align-items-center">
        <h2 class="card-title mb-3 text-center">Libro Destacado</h2>
        <?php
        // Libro destacado random con autores concatenados
        $sql = "SELECT a.idarticulo,
                       a.nombre,
                       a.imagen,
                       MAX(di.precio_venta) AS precio,
                       GROUP_CONCAT(au.nombre SEPARATOR ', ') AS autores
                FROM articulo a
                INNER JOIN detalle_ingreso di ON a.idarticulo = di.idarticulo
                INNER JOIN libros l ON a.idarticulo = l.idarticulo
                LEFT JOIN libro_autor la ON l.idlibro = la.idlibro
                LEFT JOIN autores au ON la.idautor = au.idautor
                WHERE a.idcategoria = ?
                GROUP BY a.idarticulo, a.nombre, a.imagen
                ORDER BY RAND()
                LIMIT 1";

        if ($stmt = $conexion->prepare($sql)) {
            $categoriaId = 20;
            $stmt->bind_param("i", $categoriaId);
            $stmt->execute();
            $resultado = $stmt->get_result();
            if ($libro = $resultado->fetch_assoc()) {
                echo '<a href="detalles_articulo.php?id=' . (int)$libro['idarticulo'] . '" class="text-decoration-none text-dark">';
                echo '<img src="../Stock_Quipu/files/articulos/' . htmlspecialchars($libro['imagen']) . '" class="card-img-top libro-destacado-img" alt="Imagen del libro">';
                echo '<div class="card-body text-center">';
                echo '<h5 class="card-title">' . htmlspecialchars($libro['nombre']) . '</h5>';
                echo '<p class="card-text"><strong>Autor:</strong> ' . htmlspecialchars($libro['autores']) . '</p>';
                echo '<p class="card-text"><strong>Precio:</strong> $' . number_format($libro['precio'], 2, ',', '.') . '</p>';
                echo '<a href="detalles_articulo.php?id=' . (int)$libro['idarticulo'] . '" class="btn btn-primary mt-2">Ver detalles</a>';
                echo '</div></a>';
            } else {
                echo '<p class="p-3">No hay libros disponibles.</p>';
            }
            $stmt->close();
        }
        ?>
    </div>
</div>
        <!-- 🗂 Card Categorías -->
<div class="card shadow-sm categorias-card">
    <div class="card-body">
        <h2 class="card-title mb-3 text-center text-md-start">Nuestras Categorías de Libros</h2>
        <div class="categorias-list">
            <?php
            $colores = ['#461d1d', '#930000', '#88b258', '#d56825', '#7509a0', '#b99400', '#1e90ff', '#ff1493'];
            $sqlCat = "SELECT nombre FROM sub_categorias WHERE idcategoria = ?";
            if ($stmtCat = $conexion->prepare($sqlCat)) {
                $stmtCat->bind_param("i", $categoriaId);
                $stmtCat->execute();
                $resCat = $stmtCat->get_result();

                if ($resCat->num_rows > 0) {
                    $index = 0;
                    while ($categoria = $resCat->fetch_assoc()) {
                        $color = $colores[$index % count($colores)];
                        echo '<a href="libros.php?categoria=' . urlencode($categoria['nombre']) . '" 
                                class="categoria-btn text-white fw-bold" 
                                style="background-color:' . $color . ';">'
                                . htmlspecialchars($categoria['nombre']) .
                            '</a>';
                        $index++;
                    }
                } else {
                    echo '<p class="p-3">No hay categorías disponibles.</p>';
                }
                $stmtCat->close();
            }
            ?>
        </div>
    </div>
</div>

    </div>
    <section id="novedades" class="mb-5">
  <div class="container-novedades">
    <h2 class="mb-4 text-center text-white">Novedades</h2>
    <div class="row g-3">
      
      <div class="col-md-4">
        <a href="https://www.afip.gob.ar/monotributo/categorias.asp" class="card-novedad text-decoration-none" target="_blank">
          <div class="card-content" style="background-image: url('../media_quipu/monotributo.jpg');">
            <div class="overlay">
              <h5>Categorías Monotributo 2025</h5>
              <p>Conoce los montos actualizados por categoría del monotributo.</p>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="https://dolarhoy.com/" class="card-novedad text-decoration-none" target="_blank">
          <div class="card-content" style="background-image: url('../media_quipu/dolar.jpg');">
            <div class="overlay">
              <h5>Dólar HOY</h5>
              <p>Cotización actualizada todos los días.</p>
            </div>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="#" class="card-novedad text-decoration-none">
          <div class="card-content" style="background-image: url('../media_quipu/python.jpg');">
            <div class="overlay">
              <h5>Programador Python</h5>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit...</p>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>
</section>
<section id="recientes" class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Libros que fueron agregados recientemente</h2>
        <hr>

        <div id="carousel-recientes" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

            <?php
            // 🔹 Consulta para traer los últimos 12 libros agregados
            $sqlRecientes = "
                SELECT ultimos.idarticulo, ultimos.nombre, ultimos.imagen, ultimos.precio,
                       GROUP_CONCAT(au.nombre SEPARATOR ', ') AS autores
                FROM (
                    SELECT a.idarticulo, a.nombre, a.imagen, di.precio_venta AS precio, l.idlibro
                    FROM articulo a
                    INNER JOIN detalle_ingreso di ON a.idarticulo = di.idarticulo
                    INNER JOIN libros l ON a.idarticulo = l.idarticulo
                    WHERE a.idcategoria = ?
                    ORDER BY di.iddetalle_ingreso DESC
                    LIMIT 9
                ) AS ultimos
                LEFT JOIN libro_autor la ON ultimos.idlibro = la.idlibro
                LEFT JOIN autores au ON la.idautor = au.idautor
                GROUP BY ultimos.idarticulo, ultimos.nombre, ultimos.imagen, ultimos.precio
            ";

            if ($stmt = $conexion->prepare($sqlRecientes)) {
                $categoriaId = 20;
                $stmt->bind_param("i", $categoriaId);
                $stmt->execute();
                $resultado = $stmt->get_result();

                $libros = [];
                while ($row = $resultado->fetch_assoc()) {
                    $libros[] = $row;
                }

                // Dividir en grupos de 3 para cada carousel-item
                $chunks = array_chunk($libros, 3);
                foreach ($chunks as $index => $grupo) {
                    $active = $index === 0 ? 'active' : '';
                    echo '<div class="carousel-item ' . $active . '">';
                    echo '<div class="row justify-content-center">';
                    foreach ($grupo as $libro) {
                        echo '<div class="col-md-4 mb-3">';
                        echo '<div class="card h-100 shadow-sm">';
                        echo '<a href="detalles_articulo.php?id=' . (int)$libro['idarticulo'] . '" class="text-decoration-none text-dark">';
                        echo '<img src="../Stock_Quipu/files/articulos/' . htmlspecialchars($libro['imagen']) . '" class="card-img-top" alt="' . htmlspecialchars($libro['nombre']) . '">';
                        echo '<div class="card-body">';
                        echo '<h5 class="card-title">' . htmlspecialchars($libro['nombre']) . '</h5>';
                        echo '<p class="card-text"><strong>Autor:</strong> ' . htmlspecialchars($libro['autores']) . '</p>';
                        echo '<p class="card-text"><strong>Precio:</strong> $' . number_format($libro['precio'], 2, ',', '.') . '</p>';
                        echo '</div></a>';
                        echo '</div>';
                        echo '</div>';
                    }
                    echo '</div></div>'; // row + carousel-item
                }

                $stmt->close();
            } else {
                echo '<p class="p-3">No hay libros recientes disponibles.</p>';
            }
            ?>

            </div>

            <!-- Controles -->
            <button class="carousel-control-prev" type="button" data-bs-target="#carousel-recientes" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: invert(100%);"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carousel-recientes" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true" style="filter: invert(100%);"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </div>
</section>


<!-- Script para cargar el carrusel dinámicamente -->

</main>

<?php include 'footer.php'; ?>

<script src="../Stock_Quipu/vistas/scripts/articulo.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
<script>
  const swiper = new Swiper(".mySwiper", {
    pagination: { el: ".swiper-pagination", clickable: true },
    autoplay: { delay: 3000 },
    loop: true
  });
</script>

</body>
</html>
