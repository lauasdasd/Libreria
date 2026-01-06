<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario = $_SESSION['usuario'] ?? null;
define('ACCESS_ALLOWED', true);
include '../php/conexion.php';
require '../php/config.php';
include 'header.php';
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar Compra</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../Stock_Quipu/public/css/finalizar_compra.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- JS externos -->
    <script src="https://sdk.mercadopago.com/js/v2"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
</head>

<div class="container my-5">

        <h2>
            <i class="bi bi-arrow-left-circle back-icon" role="button" onclick="history.back()"></i>
            Finalizar la compra   
        </h2>    
    <hr>
        <p class="text-muted small">
            * Para continuar con la compra por favor complete el formulario.
        </p>
    <div class="row g-4 align-items-stretch">
        <!-- 🛒 Resumen del carrito -->
        <div class="col-lg-8">
            <div class="card card-resumen shadow-sm h-100">
                <h3 class="card-title mb-3">
                    <i class="bi bi-bag-fill custom-icon"></i> Resumen de mi carrito
                </h3>
                <hr>
                <div class="card-body">
                    <div id="lista-carrito" class="cart-list">
                        <!-- Productos cargados dinámicamente -->
                    </div>

                    <hr>
                    <div class="d-flex justify-content-end">
                        <h5>Total: $<span id="total-compra">0.00</span></h5>
                    </div>
                </div>
            </div>
        </div>

        <!-- 🧍 Datos y botones -->
        <div class="col-lg-4">
            <div class="card card-datos shadow-sm h-100">
                <h3 class="card-title mb-3">
                    <i class="bi bi-person-vcard custom-icon"></i> Tus datos
                </h3>
                <hr>
                <div class="card-body d-flex flex-column justify-content-between">
                    <form id="form-datos">
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre y Apellido</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                value="<?php echo $usuario['nombre'] ?? ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="direccion" class="form-label">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" 
                                value="<?php echo $usuario['direccion'] ?? ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                value="<?php echo $usuario['email'] ?? ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" 
                                value="<?php echo $usuario['telefono'] ?? ''; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="num_documento" class="form-label">Número de Documento</label>
                            <input type="text" class="form-control" id="num_documento" name="num_documento" 
                                value="<?php echo $usuario['num_documento'] ?? ''; ?>" required>
                        </div>

                        <?php if (!$usuario): ?>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="checkbox-terminos" required>
                            <label class="form-check-label" for="checkbox-terminos">
                                He leído y acepto los 
                                <a href="Terminos y Condiciones.php" target="_blank">Términos y Condiciones</a> y la 
                                <a href="Politica de Privacidad.php" target="_blank">Política de Privacidad</a>.
                            </label>
                        </div>
                        <?php endif; ?>

                        <p class="text-muted small">
                            📦 Para coordinar envíos, comunicate por WhatsApp.
                        </p>
                    </form>

                    <!-- Botones -->
                    <div class="mt-3">
                            <!-- Contenedor para Mercado Pago -->
                    <button class="btn-mercadopago" id="btn-mercadopago" style="color: rgb(0, 158, 227)">
                        <img src="https://www.mercadopago.com/org-img/MP3/home/logomp3.gif" alt="Mercado Pago" disabled>
                    </button>                        
                    <button class="btn btn-success w-100 mb-2" id="btn-whatsapp">Terminar compra por WhatsApp</button>
                        <button class="btn btn-info w-100 text-white" id="btn-descargar-pdf">Descargar orden de compra (PDF)</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="../js/finalizar_compra.js"></script>

<?php include 'footer.php'?>
