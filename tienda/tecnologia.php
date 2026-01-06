<?php include 'header.php'; ?>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tecnología - Quipu</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- CSS propio -->
  <link rel="stylesheet" href="../Stock_Quipu/public/css/tecnologia.css">
</head>

<?php
$categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';
?>

<div class="container-fluid py-4">
  <h4 class="fw-bold">
    <i class="bi bi-arrow-left-circle back-icon" role="button" onclick="history.back()"></i>
    Tecnología
  </h4>
  <hr style="margin-bottom: 10px;">

  <div class="row mt-4">
    <!-- Columna lateral: filtros -->
    <aside class="col-12 col-lg-3 mb-4">

      <!-- Botón visible solo en móvil -->
      <button class="btn btn-outline-secondary w-100 mb-3 d-lg-none"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#filtrosCollapse"
              aria-expanded="false"
              aria-controls="filtrosCollapse">
        <i class="fa-solid fa-sliders me-2"></i> Mostrar filtros
      </button>

      <!-- Caja de filtros colapsable -->
      <div class="collapse d-lg-block" id="filtrosCollapse">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-light fw-semibold">
            <i class="fa-solid fa-filter me-1"></i> Filtros
          </div>

          <div class="card-body p-3">
            <form id="filtros">
              <div class="mb-3">
                <label for="orden" class="form-label fw-semibold">Ordenar por</label>
                <select id="orden" name="orden" class="form-select">
                  <option value="nombre">Ordenar por Nombre</option>
                  <option value="precio_asc">Menor Precio</option>
                  <option value="precio_desc">Mayor Precio</option>
                </select>
              </div>

              <div class="mb-3">
                <label for="subcategoria" class="form-label fw-semibold">Categoría</label>
                <select id="subcategoria" name="subcategoria" class="form-select">
                  <option value="">Todas las categorías</option>
                </select>
              </div>

              <div class="filtros-especificos" id="filtros-especificos">
                <!-- Filtros dinámicos específicos -->
              </div>
            </form>
          </div>
        </div>
      </div>
    </aside>

    <!-- Columna principal: galería -->
    <div class="col-12 col-lg-9 galeria-tecnologia">
      <div class="galeria-contenido card border-0">
        <div id="galeria" class="row g-4">
          <!-- Aquí se cargarán los artículos -->
        </div>

        <div id="paginacion" class="d-flex justify-content-center mt-4">
          <!-- Aquí se generará la paginación -->
        </div>
      </div>
    </div>
  </div>
</div>

<div id="overlay"></div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/tecnologia.js"></script>

<script>
  // Cargar filtros dinámicos cuando cambia la subcategoría
  document.getElementById("subcategoria").addEventListener("change", function () {
    const subcategoria = this.value;

    if (subcategoria) {
      fetch(`../ajax/filtros_tecnologia.php?subcategoria=${subcategoria}`)
        .then(response => response.json())
        .then(data => {
          const filtrosDiv = document.getElementById("filtros-especificos");
          filtrosDiv.innerHTML = ""; // Limpiar filtros anteriores

          for (const [filtro, opciones] of Object.entries(data)) {
            const label = document.createElement("label");
            label.classList.add("form-label", "fw-semibold", "mt-2");
            label.textContent = `Filtrar por ${filtro.charAt(0).toUpperCase() + filtro.slice(1)}`;
            filtrosDiv.appendChild(label);

            const select = document.createElement("select");
            select.name = filtro;
            select.id = filtro;
            select.classList.add("form-select", "mb-2");

            const optionDefault = document.createElement("option");
            optionDefault.value = "";
            optionDefault.textContent = `Todos los ${filtro}`;
            select.appendChild(optionDefault);

            opciones.forEach(opcion => {
              const option = document.createElement("option");
              option.value = opcion;
              option.textContent = opcion;
              select.appendChild(option);
            });

            filtrosDiv.appendChild(select);
          }
        });
    } else {
      document.getElementById("filtros-especificos").innerHTML = "";
    }
  });
</script>

<?php include 'footer.php'; ?>

