document.addEventListener('DOMContentLoaded', function() {
    const misComprasDiv = document.getElementById('mis-compras');

    // Función para cargar todas las compras
    function cargarCompras() {
        fetch('../Ajax/mis_compras.php')
            .then(res => res.json())
            .then(data => {
                if(data.error) return console.error(data.error);
                misComprasDiv.innerHTML = '';

                data.forEach(compra => {
                    const card = document.createElement('div');
                    card.className = 'col-12';
                    card.innerHTML = `
                        <div class="card shadow-sm">
                            <div class="row g-0 align-items-center">
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title">Compra #${compra.idventa}</h5>
                                        <p class="card-text mb-1"><strong>Fecha:</strong> ${compra.fecha_hora}</p>
                                        <p class="card-text mb-1"><strong>Total:</strong> $${compra.total_venta}</p>
                                        <p class="card-text"><strong>Estado:</strong> ${compra.estado}</p>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end pe-3">
                                    <button class="btn btn-primary ver-detalles-btn" data-idventa="${compra.idventa}">Ver detalles</button>
                                </div>
                            </div>
                        </div>
                    `;
                    misComprasDiv.appendChild(card);
                });

                // Eventos para ver detalles
                document.querySelectorAll('.ver-detalles-btn').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const idVenta = this.dataset.idventa;
                        cargarDetallesCompra(idVenta);
                    });
                });

            }).catch(err => console.error(err));
    }

    // Función para cargar detalles de una compra en el modal
    function cargarDetallesCompra(idVenta) {
        fetch(`../Ajax/mis_compras.php?idventa=${idVenta}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) return console.error(data.error);

                document.getElementById('detalle-idventa').innerText = data.idventa;
                document.getElementById('detalle-fecha').innerText = data.fecha_hora;
                document.getElementById('detalle-estado').innerText = data.estado;
                document.getElementById('detalle-total').innerText = data.total_venta;

                const articulosDiv = document.getElementById('detalle-articulos');
                articulosDiv.innerHTML = '';
                data.articulos.forEach(art => {
                    const p = document.createElement('p');
                    p.innerHTML = `<strong>${art.nombre}</strong> (x${art.cantidad}) - $${art.precio_venta}`;
                    articulosDiv.appendChild(p);
                });

                // Mostrar modal con Bootstrap
                const detallesModal = new bootstrap.Modal(document.getElementById('modalDetallesCompra'));
                detallesModal.show();

                // Configurar botón de descargar comprobante
                const descargarBtn = document.getElementById('descargar-factura-btn');
                descargarBtn.textContent = "Descargar comprobante";
                descargarBtn.href = `../Ajax/comprobante_compra.php?idventa=${idVenta}`;
            })
            .catch(err => console.error(err));
    }

    // Cargar compras automáticamente al cargar la página
    cargarCompras();
});
