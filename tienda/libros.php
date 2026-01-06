<?php include 'header.php'; ?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Libros - Quipu</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Estilos personalizados -->
  <link rel="stylesheet" href="../Stock_Quipu/public/css/libros.css">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

</head>

<?php
$categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';
?>

<div class="container-fluid py-4">
  <h4 class="fw-bold">
    <i class="bi bi-arrow-left-circle back-icon" role="button" onclick="history.back()"></i>
    Libros disponibles
  </h4>
  <hr>

  <div class="row">
    <!-- Filtros (sidebar + collapse en móvil) -->
    <aside class="col-12 col-lg-3 mb-4 mt-2">

      <!-- Botón para mostrar filtros solo en móvil -->
      <button class="btn btn-outline-secondary w-100 mb-3 d-lg-none" 
              type="button" 
              data-bs-toggle="collapse" 
              data-bs-target="#filtrosCollapse" 
              aria-expanded="false" 
              aria-controls="filtrosCollapse">
        <i class="fa-solid fa-sliders"></i> Mostrar filtros
      </button>

      <!-- Contenedor de filtros colapsable -->
      <div class="collapse d-lg-block" id="filtrosCollapse">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-light fw-semibold">
            <i class="fa-solid fa-filter me-1"></i> Filtros
          </div>
          <div class="card-body">
            <form id="filtros">
              <div class="mb-3">
                <label for="orden" class="form-label fw-semibold">Ordenar por</label>
                <select id="orden" name="orden" class="form-select">
                  <option value="titulo">Ordenar por Nombre</option>
                  <option value="precio_asc">Menor Precio</option>
                  <option value="precio_desc">Mayor Precio</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="categoria" class="form-label fw-semibold">Categoría</label>
                <select id="categoria" name="categoria" class="form-select">
                  <option value="">Todas las categorías</option>
                  <option value="<?php echo htmlspecialchars($categoriaSeleccionada); ?>" selected>
                    <?php echo htmlspecialchars($categoriaSeleccionada); ?>
                  </option>
                </select>
              </div>
              <div class="mb-3">
                <label for="autor" class="form-label">Autor:</label>
                <select id="autor" class="form-select" style="width:100%;"></select>
              </div>

              <div class="d-grid">
                <button type="submit" onclick="aplicarFiltros(event)" class="btn btn-dark">
                  <i class="fa-solid fa-filter"></i> Aplicar Filtros
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </aside>

    <!-- Contenido principal -->
    <section class="col-12 col-lg-9 mt-4">
      <div class="row g-4" id="galeria">
        <!-- Libros generados dinámicamente -->
      </div>

      <div class="mt-4 d-flex justify-content-center" id="paginacion"></div>
    </section>
  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/libros.js"></script>

<?php include 'footer.php'; ?>
