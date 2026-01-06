// Número total de libros y libros por página
const librosPorPagina = 12;
let totalLibros = 0;

// Página actual desde la URL
let pagina_actual = new URLSearchParams(window.location.search).get('pagina') || 1;
pagina_actual = parseInt(pagina_actual);

// Detectar categoría desde la URL
const categoriaURL = new URLSearchParams(window.location.search).get('categoria');

// Actualizar paginación con estilo Bootstrap
function actualizarPaginacion(totalLibros) {
  const totalPaginas = Math.ceil(totalLibros / librosPorPagina);
  const paginacionDiv = document.getElementById("paginacion");
  paginacionDiv.innerHTML = "";

  const nav = document.createElement("nav");
  const ul = document.createElement("ul");
  ul.classList.add("pagination", "justify-content-center", "flex-wrap");

  // Botón "Anterior"
  if (pagina_actual > 1) {
    const li = document.createElement("li");
    li.classList.add("page-item");
    li.innerHTML = `<a class="page-link" href="#">Anterior</a>`;
    li.addEventListener("click", () => cargarPagina(pagina_actual - 1));
    ul.appendChild(li);
  }

  // Botones numéricos
  for (let i = 1; i <= totalPaginas; i++) {
    const li = document.createElement("li");
    li.classList.add("page-item");
    if (i === pagina_actual) li.classList.add("active");
    li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
    li.addEventListener("click", () => cargarPagina(i));
    ul.appendChild(li);
  }

  // Botón "Siguiente"
  if (pagina_actual < totalPaginas) {
    const li = document.createElement("li");
    li.classList.add("page-item");
    li.innerHTML = `<a class="page-link" href="#">Siguiente</a>`;
    li.addEventListener("click", () => cargarPagina(pagina_actual + 1));
    ul.appendChild(li);
  }

  nav.appendChild(ul);
  paginacionDiv.appendChild(nav);
}

// Cargar página específica
function cargarPagina(pagina) {
  pagina_actual = pagina;
  // Mantener categoría en la URL
  const cat = categoriaURL ? `&categoria=${encodeURIComponent(categoriaURL)}` : '';
  window.history.pushState(null, null, `libros.php?pagina=${pagina}${cat}`);
  cargarLibros(pagina);
}

// Cargar libros con filtros
function cargarLibros(pagina = 1) {
  const galeria = document.getElementById("galeria");
  galeria.innerHTML = `
    <div class="col-12 text-center py-4">
      <div class="spinner-border text-secondary" role="status">
        <span class="visually-hidden">Cargando...</span>
      </div>
      <p class="mt-2 text-muted">Cargando libros...</p>
    </div>
  `;

  const subcategoria = document.getElementById("categoria").value || '';
  const autor = document.getElementById("autor").value || ''; // ahora es idautor
  const orden = document.getElementById("orden").value || '';
  const preciosSeleccionados = Array.from(document.querySelectorAll('input[name="precio"]:checked'))
    .map(checkbox => checkbox.value)
    .join(",");

  const urlParams = new URLSearchParams({
    accion: 'obtener_libros',
    pagina,
    subcategoria,
    autor,   // enviamos el id del autor
    orden,
    precios: preciosSeleccionados
  });

  fetch(`../Ajax/Libros.php?${urlParams.toString()}`)
    .then(response => response.json())
    .then(data => {
      // Esperamos que el backend devuelva { libros: [...], total_libros: n }
      const libros = data.libros || [];
      totalLibros = data.total_libros || 0;
      galeria.innerHTML = "";

      if (libros.length > 0) {
        libros.forEach(libro => {
          const imagenUrl = libro.imagen
            ? `../Stock_Quipu/files/articulos/${libro.imagen}`
            : 'https://via.placeholder.com/200x250?text=Sin+Imagen';

          // Preferimos el campo 'autores' (GROUP_CONCAT en backend), si no existe usamos 'autor'
          const autoresTexto = libro.autores ?? libro.autor ?? '';

          const card = document.createElement("div");
          card.classList.add("col-6", "col-md-4", "col-lg-3", "d-flex","mt-2");
          
          card.innerHTML = `
            <div class="card shadow-sm flex-fill border-0 hover-card" style="cursor:pointer;">
              <img src="${imagenUrl}" class="card-img-top" alt="${escapeHtml(libro.nombre || libro.titulo || '')}">
              <div class="card-body d-flex flex-column">
                <h6 class="card-title text-truncate mb-1">${escapeHtml(libro.nombre || libro.titulo || '')}</h6>
                <div class="autor text-muted">${libro.autores || 'Autor desconocido'}</div>
                <small class="text-muted mb-2">Stock: ${libro.stock ?? '0'}</small>
                <p class="fw-bold text-dark mb-3">$${libro.precio ?? '0'}</p>
                <a href="../tienda/detalles_articulo.php?id=${libro.idarticulo}" 
                   class="btn btn-outline-dark btn-sm mt-auto">
                  <i class="fa-solid fa-book-open"></i> Ver más
                </a>
              </div>
            </div>
          `;

          galeria.appendChild(card);
        });

        actualizarPaginacion(totalLibros);
      } else {
        galeria.innerHTML = `
          <div class="col-12">
            <div class="alert alert-warning text-center">
              No se encontraron libros para esta búsqueda.
            </div>
          </div>
        `;
        actualizarPaginacion(0);
      }
    })
    .catch(error => {
      console.error('Error al obtener los libros:', error);
      galeria.innerHTML = `
        <div class="col-12">
          <div class="alert alert-danger text-center">
            Ocurrió un error al cargar los libros.
          </div>
        </div>
      `;
    });
}

// Cargar subcategorías
function cargarSubcategorias() {
  fetch('../Ajax/Libros.php?accion=obtener_subcategorias')
    .then(response => response.json())
    .then(data => {
      const categoriaSelect = document.getElementById('categoria');
      categoriaSelect.innerHTML = '<option value="">Todas las categorías</option>';
      data.forEach(subcategoria => {
        const option = document.createElement('option');
        option.value = subcategoria.nombre;
        option.textContent = subcategoria.nombre;
        categoriaSelect.appendChild(option);
      });

      if (categoriaURL) {
        categoriaSelect.value = categoriaURL;
        cargarLibros(1);
      }
    })
    .catch(error => console.error('Error al cargar las categorías:', error));
}
$(document).ready(function () {
  const $select = $('#autor');

  // Inicializar Select2 con búsqueda Ajax
  $select.select2({
    placeholder: 'Buscar autor...',
    allowClear: true,
    language: 'es',
    ajax: {
      url: '../Ajax/Libros.php?accion=obtener_autores',
      dataType: 'json',
      delay: 250,
      data: function (params) {
        return { buscar: params.term || '' };
      },
      processResults: function (data) {
        return {
          results: data.map(autor => ({
            id: autor.idautor,
            text: `${autor.nombre} (${autor.cantidad_libros})`
          }))
        };
      },
      cache: true
    },
    minimumInputLength: 0
  });

  // 🔹 Cargar los 10 autores top por defecto (sin seleccionar ninguno)
  fetch('../Ajax/Libros.php?accion=obtener_autores')
    .then(response => response.json())
    .then(data => {
      $select.empty(); // limpiar opciones anteriores

      // Agregar una opción vacía para que muestre el placeholder
      $select.append(new Option('', '', false, false));

      // Agregar los 10 autores top
      data.forEach(a => {
        const option = new Option(`${a.nombre} (${a.cantidad_libros})`, a.idautor, false, false);
        $select.append(option);
      });

      // Refrescar Select2 para que aplique los cambios
      $select.val(null).trigger('change');
    })
    .catch(error => console.error('Error al cargar los autores:', error));
});

// Aplicar filtros
function aplicarFiltros(event) {
  event.preventDefault();
  cargarLibros(1);
}

// Escape simple para insertar texto en HTML (previene inyección visual)
function escapeHtml(text) {
  if (!text) return '';
  return String(text)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

// Inicializar
document.addEventListener("DOMContentLoaded", () => {
  cargarLibros(pagina_actual);
  cargarSubcategorias();
  cargarAutores();
});

document.getElementById("orden").addEventListener("change", () => {
  cargarLibros(1);
});
