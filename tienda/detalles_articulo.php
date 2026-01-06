<?php 
require 'header.php';
require_once '../modelos/articulos.php';

$id = $_GET['id'] ?? 0;
$articulo = getArticuloById(intval($id));

if (!$articulo) {
    echo "<p>Artículo no encontrado.</p>";
    exit;
}
?>

<head>
    <link rel="stylesheet" href="../Stock_Quipu/public/css/detalles_articulo.css">
</head>

<div class="container mt-4 mb-5">
    <h4 class="fw-bold"><i class="bi bi-arrow-left-circle back-icon" role="button" onclick="history.back()"></i> Detalles del libro</h4>
    <hr>
    <div class="row">
        <!-- Imagen -->
        <div class="col-md-5">
            <img src="../Stock_Quipu/files/articulos/<?php echo htmlspecialchars($articulo['imagen']); ?>" 
                 class="img-fluid rounded shadow" 
                 alt="<?php echo htmlspecialchars($articulo['nombre']); ?>">
        </div>

        <!-- Detalles -->
        <div class="col-md-7">
            <h1><?php echo htmlspecialchars($articulo['nombre']); ?></h1>
            <?php if(!empty($articulo['autor'])): ?>
                <p><strong>Autor:</strong> <?php echo htmlspecialchars($articulo['autor']); ?></p>
                <p><strong>Editorial:</strong> <?php echo htmlspecialchars($articulo['editorial']); ?></p>
                <p><strong>Páginas:</strong> <?php echo htmlspecialchars($articulo['paginas']); ?></p>
            <?php endif; ?>

            <p><strong>Precio:</strong> $<?php echo number_format($articulo['precio'], 2, ',', '.'); ?></p>
            <p><strong>Stock:</strong> 
                <?php echo ($articulo['stock'] > 0) ? $articulo['stock'] : 'Sin unidades actualmente'; ?>
            </p>

            <div class="d-flex gap-2 mt-3">
                <?php if($articulo['stock'] > 0): ?>
                    <button class="btn btn-primary" 
                        id="agregar-carrito"
                        data-id="<?php echo $articulo['idarticulo']; ?>"
                        data-imagen="<?php echo addslashes($articulo['imagen']); ?>"
                        data-nombre="<?php echo addslashes($articulo['nombre']); ?>"
                        data-precio="<?php echo $articulo['precio']; ?>"
                        data-stock="<?php echo $articulo['stock']; ?>"><i class="bi bi-cart-plus"></i> 
                        Agregar al carrito
                    </button>
                <?php else: ?>
                    <a href="https://wa.me/xxxxx?text=Hola,%20estoy%20interesado%20en%20<?php echo urlencode($articulo['nombre']); ?>." 
                       target="_blank" class="btn btn-success"><i class="bi bi-whatsapp"></i>
                        Consultar por WhatsApp
                    </a>
                <?php endif; ?>
            </div>
            <hr style="color: black !important; opacity: 0.25 !important;">
            <div class="d-flex gap-2 mt-3">
                    <a href="informacion.php#formas-entrega"><button class="btn forma-entrega"><i class="bi bi-truck"></i> Ver formas de entrega</button></a>
                    <a href="informacion.php#formas-pago"><button class="btn forma-pago"><i class="bi bi-wallet2"></i> Ver formas de pago</button></a>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col">
            <h3>Detalles adicionales</h3>
            <p><strong>Categoría:</strong> <?php echo htmlspecialchars($articulo['sub_categoria']); ?></p>
            <p><strong>Descripción:</strong></p>
            <p id="textoDescripcion"><?php echo nl2br(htmlspecialchars($articulo['descripcion'])); ?></p>
            <button class="btn btn-link" id="toggleDescripcion">Ver más</button>
        </div>
    </div>
</div>

<!-- Script de descripción expandible -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const descripcion = document.getElementById('textoDescripcion');
    const boton = document.getElementById('toggleDescripcion');

    if (!descripcion || !boton) return;

    // Verificar si el contenido es más grande que su altura visible
    if (descripcion.scrollHeight <= descripcion.clientHeight) {
        boton.style.display = 'none'; // Oculta el botón si no es necesario
    }

    boton.addEventListener('click', () => {
        descripcion.classList.toggle('expandida');
        boton.textContent = descripcion.classList.contains('expandida')
            ? 'Ver menos'
            : 'Ver más';
    });
});
</script>


<!-- Script carrito -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('agregar-carrito');
    if (!btn) return;

    btn.addEventListener('click', () => {
        const id = parseInt(btn.dataset.id);
        const nombre = btn.dataset.nombre;
        const imagen = btn.dataset.imagen;
        const precio = parseFloat(btn.dataset.precio);
        const stock = parseInt(btn.dataset.stock);

        if (typeof agregarAlCarrito === 'function') {
            const resultado = agregarAlCarrito(id, nombre, imagen, precio, stock);

            // SweetAlert dinámico según resultado
            if (resultado === 'agregado') {
                Swal.fire({
                    toast: true,
                    icon: 'success',
                    title: `${nombre} agregado al carrito`,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1800,
                    timerProgressBar: true
                });
            } else if (resultado === 'limite') {
                Swal.fire({
                    toast: true,
                    icon: 'warning',
                    title: '¡Stock máximo alcanzado!',
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
            } else if (resultado === 'sin_stock') {
                Swal.fire({
                    toast: true,
                    icon: 'error',
                    title: 'Sin stock disponible',
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
            }
        } else {
            console.error('Función agregarAlCarrito no definida en carrito.js');
        }
    });
});
</script>
<?php require 'footer.php'; ?>
