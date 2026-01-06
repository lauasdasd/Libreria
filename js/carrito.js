// carrito.js
document.addEventListener('DOMContentLoaded', () => {

    // ---------------- CARRITO ----------------
    window.carrito = JSON.parse(localStorage.getItem('carrito')) || [];
    const cartModalEl = document.getElementById('cartModal');
    const cartModal = new bootstrap.Modal(cartModalEl);
    const cartIconBtn = document.getElementById('cart-icon');

    if (cartIconBtn) {
        cartIconBtn.addEventListener('click', () => {
            mostrarCarrito();
            cartModal.show();
        });
    }

    // 🔔 Configuración base de SweetAlert Toasts
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 1800,
        timerProgressBar: true,
        background: '#343104',
        color: '#FFFF67',
        customClass: {
            popup: 'shadow-lg rounded-3'
        }
    });

    // ---------------- FUNCIONES GLOBALES ----------------
    window.agregarAlCarrito = function(id, nombre, imagen, precio, stock) {
        const p = carrito.find(i => i.id === id);

        if (p) {
            if (p.cantidad < stock) {   
                p.cantidad++;
                guardarYActualizar();
                Toast.fire({
                    icon: 'info',
                    title: `Se agregó otra unidad de ${nombre}`
                });
            } else {
                Toast.fire({
                    icon: 'warning',
                    title: `Solo hay ${stock} unidades disponibles`
                });
                return;
            }
        } else {
            if (stock > 0) {
                carrito.push({ id, nombre, imagen, precio, cantidad: 1, stock });
                guardarYActualizar();
                Toast.fire({
                    icon: 'success',
                    title: `${nombre} agregado al carrito`
                });
            } else {
                Toast.fire({
                    icon: 'error',
                    title: 'Este producto no tiene stock disponible'
                });
                return;
            }
        }
    };

    window.incrementarCantidad = function(id) { 
        const p = carrito.find(i => i.id === id); 
        if(p){
            if(p.cantidad < p.stock){ 
                p.cantidad++; 
                guardarYActualizar();
            } else {
                Toast.fire({
                    icon: 'warning',
                    title: `No puedes agregar más unidades (${p.stock} máximo)`
                });
            }
        }
    };

    window.disminuirCantidad = function(id) { 
        const p = carrito.find(i => i.id === id); 
        if(p && p.cantidad > 1){ 
            p.cantidad--; 
            guardarYActualizar(); 
        }
    };

    window.eliminarProducto = function(id) { 
        carrito = carrito.filter(i => i.id !== id); 
        guardarYActualizar(); 
        Toast.fire({
            icon: 'info',
            title: 'Producto eliminado del carrito'
        });
    };

    window.vaciarCarrito = function() { 
        carrito = []; 
        localStorage.removeItem('carrito'); 
        guardarYActualizar(); 
        Toast.fire({
            icon: 'info',
            title: 'Carrito vaciado'
        });
    };

    function guardarYActualizar() {
        localStorage.setItem('carrito', JSON.stringify(carrito));
        actualizarContadorCarrito();
        mostrarCarrito();
    }
    window.guardarYActualizar = guardarYActualizar;

    function actualizarContadorCarrito() {
        const contadores = document.querySelectorAll('.cart-count');
        contadores.forEach(span => {
            span.textContent = carrito.reduce((sum, i) => sum + i.cantidad, 0);
        });
    }
    function mostrarCarrito() {
        const cartItems = document.getElementById('cart-items');
        const cartTotal = document.getElementById('cart-total');
        const finalizarBtn = document.getElementById('finalizar-compra');
        if(!cartItems) return;

        cartItems.innerHTML = '';
        let total = 0;

        carrito.forEach(item => {
            const div = document.createElement('div');
            div.classList.add('cart-item', 'mb-2', 'border-bottom', 'pb-2');
            div.innerHTML = `
                <img src="../Stock_Quipu/files/articulos/${item.imagen}" alt="${item.nombre}" class="item-img">
                <div class="item-info flex-grow-1">
                    <p class="item-name mb-1">${item.nombre}</p>
                    <p class="item-precio mb-1">$${item.precio.toFixed(2)}</p>
                    <div class="item-controls d-flex align-items-center gap-2 mb-1">
                        <button class="btn btn-sm btn-outline-secondary decrease-quantity" data-id="${item.id}">−</button>
                        <span class="item-quantity">${item.cantidad}</span>
                        <button class="btn btn-sm btn-outline-secondary increase-quantity" data-id="${item.id}">+</button>
                    </div>
                    <button class="btn btn-sm btn-danger remove-item" data-id="${item.id}">Eliminar</button>
                </div>
            `;
            cartItems.appendChild(div);
            total += item.precio * item.cantidad;
        });

        if (cartTotal) cartTotal.textContent = total.toFixed(2);
        if (finalizarBtn) finalizarBtn.style.display = carrito.length > 0 ? 'block' : 'none';
    }

    // ---------------- EVENTOS DE BOTONES EN EL CARRITO ----------------
    const cartItemsContainer = document.getElementById('cart-items');
    if (cartItemsContainer) {
        cartItemsContainer.addEventListener('click', e => {
            const id = parseInt(e.target.dataset.id);
            if (e.target.classList.contains('remove-item')) eliminarProducto(id);
            if (e.target.classList.contains('increase-quantity')) incrementarCantidad(id);
            if (e.target.classList.contains('decrease-quantity')) disminuirCantidad(id);
        });
    }

    const finalizarCompraBtn = document.getElementById('finalizar-compra');
    if (finalizarCompraBtn) finalizarCompraBtn.addEventListener('click', () => window.location.href='../tienda/finalizar_compra.php');

    actualizarContadorCarrito();
    mostrarCarrito();

    // ---------------- BÚSQUEDA ----------------
    const searchInput = document.getElementById("buscar");
    const resultsContainer = document.querySelector(".resultados-busqueda");
    if(searchInput && resultsContainer){
        let debounceTimer;

        function mostrarResultados(data){
            resultsContainer.innerHTML = "";
            if(data.length > 0){
                resultsContainer.style.display = "block";
                data.forEach(item => {
                    const div = document.createElement("div");
                    div.classList.add("list-group-item","list-group-item-action");
                    div.innerHTML = `
                        <div class="flex-grow-1">
                            <strong>${item.nombre}</strong>
                            <p class="mb-0 small">${item.categoria} - ${item.subcategorias || "Sin subcategoría"} - $${item.precio_venta}</p>
                        </div>
                        <div>
                            <img src="../Stock_Quipu/files/articulos/${item.imagen}" alt="${item.nombre}">
                        </div>
                    `;
                    div.addEventListener('click', () => window.location.href=`../tienda/detalles_articulo.php?id=${item.idarticulo}`);
                    resultsContainer.appendChild(div);
                });
            } else {
                resultsContainer.innerHTML = `<div class="list-group-item">No se encontraron resultados</div>`;
                resultsContainer.style.display = "block";
            }
        }

        searchInput.addEventListener('keyup', () => {
            const query = searchInput.value.trim();
            if(query.length < 3){ resultsContainer.style.display='none'; return; }
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                fetch(`../Ajax/busqueda.php?action=buscar&query=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => mostrarResultados(data))
                .catch(err => console.error(err));
            }, 300);
        });

        document.addEventListener('click', e => {
            if(!resultsContainer.contains(e.target) && e.target !== searchInput){
                resultsContainer.style.display = 'none';
            }
        });

        resultsContainer.addEventListener('click', e => e.stopPropagation());
    }

    // ---------------- MODAL USUARIO ----------------
    const usuarioModalEl = document.getElementById('usuarioModal');
    if(usuarioModalEl){
        usuarioModalEl.addEventListener('show.bs.modal', () => {
            const resultsContainer = document.querySelector(".resultados-busqueda");
            if(resultsContainer) resultsContainer.style.display = 'none';
        });
    }

});
