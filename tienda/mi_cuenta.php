<?php
session_start();
$usuario = $_SESSION['usuario'] ?? null;
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - Quipu</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <?php include 'header.php'; ?>
    <link rel="stylesheet" href="../Stock_Quipu/public/css/mi_cuenta.css">
    
</head>

<div class="container my-5">
    <h2>
        <i class="bi bi-arrow-left-circle back-icon" role="button" onclick="history.back()"></i>
        Mi cuenta
    </h2>
        <hr>
    <?php if ($usuario): ?>

        <div class="row">
            <!-- Mis Compras (70%) -->
            <div class="col-lg-8 mb-4" id="mis-compras-container">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="card-title mb-3">
                            <i class="bi bi-bag-fill custom-icon"></i> Mis compras
                        </h3>
                        <div class="row" id="mis-compras"></div>
                    </div>
                </div>
            </div>

            <!-- Datos del Usuario (30%) -->
            <div class="col-lg-4 mb-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="card-title mb-3">Mi Perfil</h3>
                        <p><strong>Nombre:</strong> <?php echo $usuario['nombre']; ?></p>
                        <p><strong>Email:</strong> <?php echo $usuario['email']; ?></p>
                        <p><strong>Teléfono:</strong> <?php echo $usuario['telefono']; ?></p>
                        <p><strong>Usuario:</strong> <?php echo $usuario['login']; ?></p>
                        <div class="d-grid gap-2 mt-3">
                            <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#editProfileModal">Editar perfil</button>
                            <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Editar Perfil -->
        <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Editar Perfil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="edit-profile-form">
                <div class="row g-3">
                    <div class="col-md-6">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $usuario['nombre']; ?>">
                    </div>

                    <div class="col-md-6">
                    <label for="tipo_documento" class="form-label">Tipo de Documento</label>
                    <input type="text" class="form-control" id="tipo_documento" name="tipo_documento" value="<?php echo $usuario['tipo_documento']; ?>">
                    </div>

                    <div class="col-md-6">
                    <label for="num_documento" class="form-label">N° Documento</label>
                    <input type="text" class="form-control" id="num_documento" name="num_documento" value="<?php echo $usuario['num_documento']; ?>">
                    </div>

                    <div class="col-md-6">
                    <label for="fecha_nac" class="form-label">Fecha de Nacimiento</label>
                    <input type="date" class="form-control" id="fecha_nac" name="fecha_nac" value="<?php echo $usuario['fecha_nac']; ?>">
                    </div>

                    <div class="col-md-12">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" value="<?php echo $usuario['direccion']; ?>">
                    </div>

                    <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" value="<?php echo $usuario['telefono']; ?>">
                    </div>

                    <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $usuario['email']; ?>">
                    </div>

                    <div class="col-md-6">
                    <label for="login" class="form-label">Usuario</label>
                    <input type="text" class="form-control" id="login" name="login" value="<?php echo $usuario['login']; ?>">
                    </div>

                    <div class="col-md-6">
                    <label for="clave" class="form-label">Nueva Contraseña (opcional)</label>
                    <input type="password" class="form-control" id="clave" name="clave" placeholder="Dejar en blanco si no desea cambiarla">
                    </div>

                    <div class="col-md-12">
                    <label for="clave_actual" class="form-label text-danger">Contraseña actual (requerida)</label>
                    <input type="password" class="form-control" id="clave_actual" name="clave_actual" required>
                    </div>
                </div>

                <div class="modal-footer mt-4">
                    <button type="submit" class="btn btn-primary">Guardar cambios</button>
                </div>
                </form>
            </div>
            </div>
        </div>
        </div>
        <!-- Modal Detalles de Compra -->
        <div class="modal fade" id="modalDetallesCompra" tabindex="-1" aria-labelledby="modalDetallesCompraLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalDetallesCompraLabel">Detalles de la Compra</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>ID Venta:</strong> <span id="detalle-idventa"></span></p>
                        <p><strong>Fecha:</strong> <span id="detalle-fecha"></span></p>
                        <p><strong>Estado:</strong> <span id="detalle-estado"></span></p>
                        <p><strong>Total:</strong> $<span id="detalle-total"></span></p>
                        <hr>
                        <h6>Artículos Comprados:</h6>
                        <div id="detalle-articulos"></div>
                    </div>
                    <div class="modal-footer">
                        <a href="#" id="descargar-factura-btn" class="btn btn-success">Descargar Factura</a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>


    <?php else: ?>
        <div class="row justify-content-center">
            <!-- Login -->
            <div class="col-md-5" id="login-form-container">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="card-title mb-3">Iniciar sesión</h2>
                        <form id="login-form">
                            <div class="mb-3">
                                <label for="login" class="form-label">Usuario:</label>
                                <input type="text" id="login" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="clave" class="form-label">Contraseña:</label>
                                <input type="password" id="clave" class="form-control" required>
                            </div>
                            <button type="submit" id="login-btn" class="btn btn-primary w-100">Iniciar sesión</button>
                        </form>
                        <p class="mt-3">¿No tienes cuenta? <a href="#" id="show-register-btn">Regístrate</a></p>
                        <p>¿Olvidaste tu contraseña? <a href="recupera.php" id="btn-contraseña">Recuperar Contraseña</a></p>
                    </div>
                </div>
            </div>

            <!-- Registro -->
            <div class="col-md-5" id="register-form-container" style="display:none;">
                <div class="card shadow">
                    <div class="card-body">
                        <h2 class="card-title mb-3">Registrarse</h2>
                        <form id="register-form">
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre y Apellido:</label>
                                <input type="text" id="nombre" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="tipo-documento" class="form-label">Tipo de Documento:</label>
                                <select id="tipo-documento" class="form-select" required>
                                    <option value="DNI">DNI</option>
                                    <option value="Pasaporte">Pasaporte</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="num-documento" class="form-label">Número de Documento:</label>
                                <input type="text" id="num-documento" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="direccion" class="form-label">Dirección:</label>
                                <input type="text" id="direccion" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono:</label>
                                <input type="text" id="telefono" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email:</label>
                                <input type="email" id="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="fecha_nac" class="form-label">Fecha de nacimiento:</label>
                                <input type="date" id="fecha_nac" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="login-register" class="form-label">Usuario:</label>
                                <input type="text" id="login-register" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="clave-register" class="form-label">Contraseña:</label>
                                <input type="password" id="clave-register" class="form-control" required>
                            </div>
                            <div class="form-check mb-3">
                                <input type="checkbox" id="terms" class="form-check-input" required>
                                <label class="form-check-label">He leído y acepto los <a href="Terminos y Condiciones.php" target="_blank">Términos y Condiciones</a> y la <a href="Politica de Privacidad.php" target="_blank">Política de Privacidad</a>.</label>
                            </div>
                            <button type="submit" id="register-btn" class="btn btn-success w-100" disabled>Registrarse</button>
                        </form>
                        <p class="mt-3">¿Ya tienes cuenta? <a href="#" id="show-login-btn">Inicia sesión</a></p>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<!-- Modal Detalles de Compra -->
<div class="modal fade" id="modalDetallesCompra" tabindex="-1" aria-labelledby="modalDetallesCompraLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetallesCompraLabel">Detalles de la Compra</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <p><strong>ID Venta:</strong> <span id="detalle-idventa"></span></p>
        <p><strong>Fecha:</strong> <span id="detalle-fecha"></span></p>
        <p><strong>Estado:</strong> <span id="detalle-estado"></span></p>
        <p><strong>Total:</strong> $<span id="detalle-total"></span></p>
        <hr>
        <h6>Artículos Comprados:</h6>
        <div id="detalle-articulos"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/mi_cuenta.js"></script>
<script src="../js/editar-perfil.js"></script>
<script src="../js/mis_compras.js"></script>

<?php include 'footer.php'; ?>
