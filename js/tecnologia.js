// Número total de artículos y artículos por página
const articulosPorPagina = 12;
let totalArticulos = 0;

// Página actual desde la URL
let pagina_actual = new URLSearchParams(window.location.search).get('pagina') || 1;
pagina_actual = parseInt(pagina_actual);

// Detectar subcategoría desde la URL
const subcategoriaURL = new URLSearchParams(window.location.search).get('subcategoria');

// 🔹 Actualizar paginación con estilo Bootstrap
function actualizarPaginacion(totalArticulos) {
    const totalPaginas = Math.ceil(totalArticulos / articulosPorPagina);
    const paginacionDiv = document.getElementById("paginacion");
    paginacionDiv.innerHTML = "";

    if (totalPaginas <= 1) return;

    const nav = document.createElement("nav");
    const ul = document.createElement("ul");
    ul.classList.add("pagination", "justify-content-center", "flex-wrap");

    // Botón anterior
    if (pagina_actual > 1) {
        const li = document.createElement("li");
        li.classList.add("page-item");
        const btn = document.createElement("button");
        btn.classList.add("page-link");
        btn.textContent = "Anterior";
        btn.addEventListener("click", () => cargarPagina(pagina_actual - 1));
        li.appendChild(btn);
        ul.appendChild(li);
    }

    // Números de página
    for (let i = 1; i <= totalPaginas; i++) {
        const li = document.createElement("li");
        li.classList.add("page-item");
        if (i === pagina_actual) li.classList.add("active");

        const btn = document.createElement("button");
        btn.classList.add("page-link");
        btn.textContent = i;
        btn.addEventListener("click", () => cargarPagina(i));

        li.appendChild(btn);
        ul.appendChild(li);
    }

    // Botón siguiente
    if (pagina_actual < totalPaginas) {
        const li = document.createElement("li");
        li.classList.add("page-item");
        const btn = document.createElement("button");
        btn.classList.add("page-link");
        btn.textContent = "Siguiente";
        btn.addEventListener("click", () => cargarPagina(pagina_actual + 1));
        li.appendChild(btn);
        ul.appendChild(li);
    }

    nav.appendChild(ul);
    paginacionDiv.appendChild(nav);
}

// 🔹 Cargar página específica
function cargarPagina(pagina) {
    pagina_actual = pagina;
    window.history.pushState(null, null, `tecnologia.php?pagina=${pagina}&subcategoria=${subcategoriaURL || ''}`);
    cargarTecnologia(pagina);
}

// 🔹 Cargar artículos con filtros
function cargarTecnologia(pagina = 1) {
    const galeria = document.getElementById("galeria");
    galeria.innerHTML = `
        <div class="text-center py-4 w-100">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-2">Cargando artículos...</p>
        </div>`;

    const subcategoria = document.getElementById("subcategoria").value;
    const orden = document.getElementById("orden")?.value || "";
    const preciosSeleccionados = Array.from(document.querySelectorAll('input[name="precio"]:checked'))
        .map(checkbox => checkbox.value)
        .join(",");

    // Filtros específicos
    const filtros = ["marca", "ram", "almacenamiento", "sistema_operativo", "conectividad", "tipo", "resolucion", "potencia", "bateria"];
    const params = {
        accion: 'obtener_tecnologia',
        pagina,
        subcategoria,
        orden,
        precios: preciosSeleccionados
    };
    filtros.forEach(f => params[f] = document.getElementById(f)?.value || "");

    const urlParams = new URLSearchParams(params);

    fetch(`../Ajax/tecnologia.php?${urlParams.toString()}`)
        .then(response => response.json())
        .then(data => {
            const articulos = data.articulos;
            totalArticulos = data.total_articulos;
            galeria.innerHTML = "";

            if (articulos.length > 0) {
                const row = document.createElement("div");
                row.classList.add("row", "g-4");

                articulos.forEach(articulo => {
                    const imagenUrl = articulo.imagen
                        ? `../Stock_Quipu/files/articulos/${articulo.imagen}`
                        : 'https://via.placeholder.com/300x200?text=Sin+imagen';

                    const col = document.createElement("div");
                    col.classList.add("col-12", "col-sm-6", "col-md-4", "col-lg-3", "mt-2");

                    const card = document.createElement("div");
                    card.classList.add("card", "h-100", "shadow-sm", "tarjeta-articulo");

                    card.innerHTML = `
                        <img src="${imagenUrl}" class="card-img-top" alt="${articulo.nombre}">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-truncate">${articulo.nombre}</h5>
                            <p class="card-text mb-1 text-muted">Stock: ${articulo.stock}</p>
                            <p class="card-text fw-bold text-black fs-5">$${articulo.precio}</p>
                            <button class="btn btn-outline-dark btn-sm mt-auto ver-mas">
                                <i class="fa-solid fa-eye"></i> Ver más
                            </button>
                        </div>
                    `;

                    // 🔸 Evento: solo el botón "Ver más" redirige
                    const btnVerMas = card.querySelector(".ver-mas");
                    btnVerMas.addEventListener("click", (e) => {
                        e.stopPropagation(); // evita que se propague el click al card
                        window.location.href = `../tienda/detalles_tecnologia.php?id=${articulo.idarticulo_articulo}`;
                    });

                    col.appendChild(card);
                    row.appendChild(col);
                });

                galeria.appendChild(row);
                actualizarPaginacion(totalArticulos);

            } else {
                galeria.innerHTML = `
                    <div class="alert alert-warning text-center w-100 mt-4">
                        No se encontraron artículos para esta búsqueda.
                    </div>`;
            }
        })
        .catch(error => {
            console.error('Error al obtener los artículos:', error);
            galeria.innerHTML = `
                <div class="alert alert-danger text-center mt-4">
                    Error al cargar los artículos. Intente nuevamente.
                </div>`;
        });
}

// 🔹 Cargar subcategorías
function cargarSubcategorias() {
    fetch('../Ajax/tecnologia.php?accion=obtener_subcategorias_tecnologia')
        .then(response => response.json())
        .then(data => {
            const subcategoriaSelect = document.getElementById('subcategoria');
            subcategoriaSelect.innerHTML = '<option value="">Todas las categorías</option>';
            data.forEach(subcategoria => {
                const option = document.createElement('option');
                option.value = subcategoria.nombre;
                option.textContent = subcategoria.nombre;
                subcategoriaSelect.appendChild(option);
            });

            if (subcategoriaURL) {
                subcategoriaSelect.value = subcategoriaURL;
                mostrarFiltrosEspecificos(subcategoriaURL);
                cargarTecnologia(1);
            }
        })
        .catch(error => console.error('Error al cargar las subcategorías:', error));
}

// 🔹 Cargar marcas
function cargarMarcas() {
    fetch('../Ajax/tecnologia.php?accion=obtener_marcas_tecnologia')
        .then(response => response.json())
        .then(data => {
            const marcaSelect = document.getElementById('marca');
            if (!marcaSelect) return;
            marcaSelect.innerHTML = '<option value="">Todas las marcas</option>';

            data.forEach(marca => {
                const option = document.createElement('option');
                option.value = marca.marca;
                option.textContent = marca.marca;
                marcaSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error al cargar las marcas:', error));
}

// 🔹 Mostrar filtros dinámicos
function mostrarFiltrosEspecificos(subcategoriaSeleccionada) {
    const filtrosDiv = document.getElementById("filtros-especificos");
    filtrosDiv.innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 mb-0">Cargando filtros...</p>
        </div>`;

    fetch(`../modelos/filtros_tecnologia.php?subcategoria=${encodeURIComponent(subcategoriaSeleccionada)}`)
        .then(res => res.json())
        .then(data => {
            filtrosDiv.innerHTML = "";
            for (const campo in data) {
                const label = document.createElement("label");
                label.classList.add("form-label", "fw-semibold", "mt-2");
                label.textContent = `Filtrar por ${formatearTexto(campo)}:`;

                const select = document.createElement("select");
                select.name = campo;
                select.id = campo;
                select.classList.add("form-select", "mb-2");

                const opcionDefault = document.createElement("option");
                opcionDefault.value = "";
                opcionDefault.textContent = "Todos";
                select.appendChild(opcionDefault);

                data[campo].forEach(valor => {
                    const option = document.createElement("option");
                    option.value = valor;
                    option.textContent = valor;
                    select.appendChild(option);
                });

                filtrosDiv.appendChild(label);
                filtrosDiv.appendChild(select);

                select.addEventListener("change", () => cargarTecnologia(1));
            }
        })
        .catch(error => {
            console.error("Error cargando filtros:", error);
            filtrosDiv.innerHTML = `<div class="alert alert-danger text-center mt-3">Error al cargar filtros.</div>`;
        });
}

function formatearTexto(texto) {
    return texto.replace(/_/g, " ").replace(/\b\w/g, l => l.toUpperCase());
}

// 🔹 Eventos
document.getElementById('subcategoria').addEventListener('change', function () {
    const subcategoriaSeleccionada = this.value;
    mostrarFiltrosEspecificos(subcategoriaSeleccionada);
    cargarTecnologia(1);
});

document.getElementById("orden").addEventListener("change", () => cargarTecnologia(1));

// 🔹 Al cargar la página
document.addEventListener("DOMContentLoaded", () => {
    cargarTecnologia(pagina_actual);
    cargarSubcategorias();
    cargarMarcas();
});
