<?php
require ('header.php');
include_once('../php/conexion.php');

$id_articulo = isset($_GET['id']) ? $_GET['id'] : 0;

$query = "SELECT a.*, d.precio_venta, sc.nombre as sub_categoria
FROM articulo a
JOIN detalle_ingreso d ON a.idarticulo = d.idarticulo
JOIN sub_categorias sc ON a.idsub_categorias = sc.idsub_categorias
WHERE a.idarticulo = ?
  AND d.iddetalle_ingreso = (
      SELECT MAX(d2.iddetalle_ingreso)
      FROM detalle_ingreso d2
      WHERE d2.idarticulo = a.idarticulo
  )";
$stmt = $pdo->prepare($query);
$stmt->execute([$id_articulo]);
$articulo = $stmt->fetch();

if (!$articulo) die('Artículo no encontrado');

$producto_tipo = '';
$producto_detalles = [];

if ($articulo['idsub_categorias'] == 13) {
    $producto_tipo = 'camara';
    $stmt = $pdo->prepare("SELECT * FROM camaras WHERE idarticulo = ?");
    $stmt->execute([$id_articulo]);
    $producto_detalles = $stmt->fetch();
} elseif ($articulo['idsub_categorias'] == 11) {
    $producto_tipo = 'celular';
    $stmt = $pdo->prepare("SELECT * FROM celulares WHERE idarticulo = ?");
    $stmt->execute([$id_articulo]);
    $producto_detalles = $stmt->fetch();
} elseif ($articulo['idsub_categorias'] == 12) {
    $producto_tipo = 'parlante';
    $stmt = $pdo->prepare("SELECT * FROM parlantes WHERE idarticulo = ?");
    $stmt->execute([$id_articulo]);
    $producto_detalles = $stmt->fetch();
}
?>

<head>
    <style>
        .modal-backdrop.show{
            display: none;
        }
    </style>
</head>

<div class="container mt-4 mb-5">

    <h4 class="fw-bold mb-3">
        <i class="bi bi-arrow-left-circle back-icon" role="button" onclick="history.back()"></i>
        Detalles del articulo
    </h4>
    <hr>

    <div class="row g-4 articulo-detalle">
        <!-- Imagen -->
        <div class="col-md-5 text-center">
            <img src="../Stock_Quipu/files/articulos/<?php echo htmlspecialchars($articulo['imagen']); ?>" 
                 class="img-fluid rounded shadow-sm" 
                 alt="<?php echo htmlspecialchars($articulo['nombre']); ?>">
        </div>

        <!-- Detalles -->
        <div class="col-md-7 detalles">
            <h1><?php echo htmlspecialchars($articulo['nombre']); ?></h1>

            <?php if($producto_tipo == 'camara'): ?>
                <p><strong>Marca:</strong> <?php echo htmlspecialchars($producto_detalles['marca']); ?></p>
            <?php elseif($producto_tipo == 'celular'): ?>
                <p><strong>Marca:</strong> <?php echo htmlspecialchars($producto_detalles['marca']); ?></p>
                <p><strong>Modelo:</strong> <?php echo htmlspecialchars($producto_detalles['modelo']); ?></p>
            <?php elseif($producto_tipo == 'parlante'): ?>
                <p><strong>Marca:</strong> <?php echo htmlspecialchars($producto_detalles['marca']); ?></p>
            <?php endif; ?>

            <p><strong>Precio:</strong> $<?php echo number_format($articulo['precio_venta'], 2, ',', '.'); ?></p>
            <p><strong>Stock:</strong> <?php echo ($articulo['stock'] > 0) ? $articulo['stock'] : 'Sin unidades actualmente'; ?></p>

            <div class="d-flex gap-2 mt-3">
                <?php if($articulo['stock'] > 0): ?>
                    <button class="btn btn-primary comprar-btn" 
                        id="agregar-carrito"
                        data-id="<?php echo $articulo['idarticulo']; ?>"
                        data-imagen="<?php echo addslashes($articulo['imagen']); ?>"
                        data-nombre="<?php echo addslashes($articulo['nombre']); ?>"
                        data-precio="<?php echo $articulo['precio_venta']; ?>"
                        data-stock="<?php echo $articulo['stock']; ?>">
                        <i class="bi bi-cart-plus"></i> Agregar al carrito
                    </button>
                <?php else: ?>
                    <a href="https://wa.me/xxxxxx?text=Hola,%20estoy%20interesado%20en%20<?php echo urlencode($articulo['nombre']); ?>." 
                       target="_blank" class="btn btn-success">
                        <i class="bi bi-whatsapp"></i> Consultar por WhatsApp
                    </a>
                <?php endif; ?>
            </div>

            <hr style="opacity:0.25">

            <div class="d-flex gap-2 mt-3">
                <a href="informacion.php#formas-entrega" class="btn btn-outline-primary"><i class="bi bi-truck"></i> Ver formas de entrega</a>
                <a href="informacion.php#formas-pago" class="btn btn-outline-secondary"><i class="bi bi-wallet2"></i> Ver formas de pago</a>
            </div>
        </div>
    </div>

    <div class="row mt-5 detalles-adicionales">
        <div class="col">
            <h3>Detalles adicionales</h3>
            <p><strong>Categoría:</strong> 
                <?php echo htmlspecialchars($articulo['sub_categoria']); ?>
            </p>

            <p><strong>Características:</strong></p>
            <div class="detalles-table list-group list-group-flush border rounded shadow-sm p-3 mb-3">
                <p><strong>Stock:</strong> <?php echo ($articulo['stock'] > 0) ? $articulo['stock'] : 'Sin unidades actualmente'; ?></p>
                <?php if($producto_tipo == 'camara'): ?>
                    <p>Marca: <?php echo htmlspecialchars($producto_detalles['marca']); ?></p>
                    <p>Resolución: <?php echo htmlspecialchars($producto_detalles['resolucion']); ?></p>
                    <p>Tipo: <?php echo htmlspecialchars($producto_detalles['tipo']); ?></p>
                <?php elseif($producto_tipo == 'celular'): ?>
                    <p>Marca: <?php echo htmlspecialchars($producto_detalles['marca']); ?></p>
                    <p>Modelo: <?php echo htmlspecialchars($producto_detalles['modelo']); ?></p>
                    <p>Sistema Operativo: <?php echo htmlspecialchars($producto_detalles['sistema_operativo']); ?></p>
                    <p>RAM: <?php echo htmlspecialchars($producto_detalles['ram']); ?> GB</p>
                    <p>Almacenamiento: <?php echo htmlspecialchars($producto_detalles['almacenamiento']); ?> GB</p>
                <?php elseif($producto_tipo == 'parlante'): ?>
                    <p>Marca: <?php echo htmlspecialchars($producto_detalles['marca']); ?></p>
                    <p>Potencia: <?php echo htmlspecialchars($producto_detalles['potencia']); ?></p>
                    <p>Conectividad: <?php echo htmlspecialchars($producto_detalles['tipo_conexion']); ?></p>
                <?php endif; ?>
            </div>

            <p><strong>Descripción:</strong></p>
            <p id="textoDescripcion"><?php echo nl2br(htmlspecialchars($articulo['descripcion'])); ?></p>
            <button class="btn btn-link" id="toggleDescripcion">Ver más</button>
        </div>
    </div>
</div>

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
        const imagen = btn.dataset.imagen;
        const nombre = btn.dataset.nombre;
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
<script src="../js/carrito.js"></script>
<?php require ('footer.php'); ?>
