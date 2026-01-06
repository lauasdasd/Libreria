// busqueda.js
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("buscar");
    const resultsContainer = document.querySelector(".resultados-busqueda");

    if (!searchInput || !resultsContainer) return;

    // Overlay semitransparente detrás de resultados
    const overlay = document.createElement("div");
    overlay.classList.add("position-fixed", "top-0", "start-0", "w-100", "h-100");
    overlay.style.backgroundColor = "rgba(0,0,0,0.3)";
    overlay.style.zIndex = "1040";
    overlay.style.display = "none";
    document.body.appendChild(overlay);

    let debounceTimer;

    function mostrarResultados(data) {
        resultsContainer.innerHTML = "";
        if (data.length > 0) {
            resultsContainer.style.display = "block";
            overlay.style.display = "block";

            data.forEach(item => {
                const div = document.createElement("div");
                div.classList.add("list-group-item", "list-group-item-action", "d-flex", "align-items-center", "gap-2");

                div.innerHTML = `
                    <div class="flex-grow-1">
                        <strong>${item.nombre}</strong>
                        <p class="mb-0 small">${item.categoria} - ${item.subcategorias ? item.subcategorias : "Sin subcategoría"} - $${item.precio_venta}</p>
                    </div>
                    <div>
                        <img src="../Stock_Quipu/files/articulos/${item.imagen}" alt="${item.nombre}" style="width:50px; height:50px; object-fit:cover;">
                    </div>
                `;

                div.addEventListener("click", () => {
                    window.location.href = `../vistas/detalles_articulo.php?id=${item.idarticulo}`;
                });

                resultsContainer.appendChild(div);
            });
        } else {
            resultsContainer.innerHTML = `<div class="list-group-item">No se encontraron resultados</div>`;
            resultsContainer.style.display = "block";
            overlay.style.display = "block";
        }
    }

    searchInput.addEventListener("keyup", function () {
        const query = searchInput.value.trim();
        if (query.length < 3) {
            resultsContainer.innerHTML = "";
            resultsContainer.style.display = "none";
            overlay.style.display = "none";
            return;
        }

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            fetch(`../Ajax/busqueda.php?action=buscar&query=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => mostrarResultados(data))
                .catch(err => console.error("Error en la búsqueda:", err));
        }, 300);
    });

    // Cerrar resultados al hacer clic en overlay
    overlay.addEventListener("click", () => {
        resultsContainer.innerHTML = "";
        resultsContainer.style.display = "none";
        overlay.style.display = "none";
    });

    // Cerrar resultados al hacer clic fuera del input y contenedor
    document.addEventListener("click", function (e) {
        if (!resultsContainer.contains(e.target) && e.target !== searchInput) {
            resultsContainer.innerHTML = "";
            resultsContainer.style.display = "none";
            overlay.style.display = "none";
        }
    });

    // Asegurarse de que los resultados estén sobre el overlay
    resultsContainer.style.zIndex = "1050";
});
