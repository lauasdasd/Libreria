<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Si no hay usuario logueado, definimos $usuario como array vacío
$usuario = $_SESSION['usuario'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quipu</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="icon" href="../Stock_Quipu/media_quipu/Quipu.ico" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Swiper y Font Awesome -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Estilos personalizados -->
  <link rel="stylesheet" href="../Stock_Quipu/public/css/headerTienda.css">

  <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
  /* Header móvil */
  .mobile-header {
      display: none;
      align-items: center;
      justify-content: space-between;
      padding: 10px 15px;
      
  }

  /* Buscador móvil oculto */
  #mobile-search {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: #fff;
      padding: 5px 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      z-index: 1050;
      
  }
  #mobile-search input {
      width: 100%;
      padding: 8px;
  }
  /* Fondo del header para móvil */
  header {
      background-image: url('../Stock_Quipu/media_quipu/libro_diario.png');
  }

  /* Fondo blanco que contiene logo, lupa y carrito solo en móvil */
  .mobile-header-bg {
      display: none; /* se mostrará solo en móvil */
      background-color: rgba(255,255,255,0.95);
      padding: 5px 5px;
      border-radius: 5px;
      margin: 15px; /* opcional, separa del borde del header */
      z-index: 0;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 10px;
  }

  @media (max-width: 768px) {
      
      .container-general { display: none !important; } /* Oculta header desktop en móvil */
  }
  @media (max-width: 768px){
      .mobile-header-bg { display: flex; }
  }
  </style>

</head>
<body>

<header class="bg-light">
  <!-- Header móvil con fondo blanco sobre la imagen -->
  <div class="mobile-header-bg d-md-none">
      <!-- Menú hamburguesa -->
      <button class="btn btn-outline-custom" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
          <i class="fas fa-bars"></i>
      </button>

      <!-- Logo centrado -->
      <div class="logo text-center flex-grow-1">
          <a href="home.php">
              <img src="../Stock_Quipu/media_quipu/Quipu-neg-adm-tec.jpg" alt="Quipu Books" height="40">
          </a>
      </div>

      <!-- Lupa y carrito -->
      <div class="d-flex align-items-center gap-2">
          <button id="search-btn-mobile" class="btn btn-outline-custom">
              <i class="fas fa-search"></i>
          </button>
          <button class="btn btn-outline-custom" data-bs-toggle="modal" data-bs-target="#cartModal">
              <i class="fas fa-shopping-cart"></i>
              <!-- Contador del carrito -->
              <span class="cart-count badge bg-warning text-dark position-absolute top-0 start-100 translate-middle">0</span>
          </button>
      </div>
  </div>

  <!-- Buscador móvil oculto -->
  <div id="mobile-search" class="d-md-none">
      <form action="busqueda.php" method="GET">
          <input type="text" name="query" class="form-control" placeholder="Buscar...">
      </form>
  </div>


  <div class="container-general">
    <div class="container d-flex align-items-center py-2" style="margin-left: 50px; margin-right: 50px;">
      
      <!-- Logo -->
      <div class="logo">
        <a href="home.php">
          <img src="../Stock_Quipu/media_quipu/Quipu-neg-adm-tec.jpg" alt="Quipu Books" height="50">
        </a>
      </div>

    <!-- Buscador -->
      <div class="buscador flex-grow-1 ms-5 position-relative">
        <form action="busqueda.php" method="GET" class="d-flex">
          <input type="text" id="buscar" name="query" class="form-control" placeholder="Buscar...">
          <button type="submit" class="btn btn-outline-secondary ms-2">
            <i class="fas fa-search"></i>
          </button>
          <!-- Contenedor de resultados tipo Bootstrap -->
          <div class="resultados-busqueda position-absolute w-100 mt-1" style="display: none; z-index: 1050;">
            <!-- Los resultados se generan dinámicamente con JS -->
          </div>
        </form>

      </div>

      <!-- Usuario y carrito -->
      <div class="ms-3 d-flex align-items-center gap-3">
      <!-- Botón usuario -->
      <?php if (isset($_SESSION['usuario'])): ?>
        <a href="#" 
          class="btn btn-outline-custom logueado" 
          data-bs-toggle="modal" 
          data-bs-target="#usuarioModal"
          title="Mi cuenta">
          <i class="fas fa-user"></i>
        </a>
      <?php else: ?>
        <a href="mi_cuenta.php" 
          id="usuario-toggle" 
          class="btn btn-outline-custom" 
          title="Iniciar sesión">
          <i class="fas fa-user user-icon"></i>
        </a>
      <?php endif; ?>

      <!-- Carrito -->
      <div class="position-relative">
        <button class="btn btn-outline-custom" 
                data-bs-toggle="modal" 
                data-bs-target="#cartModal" 
                id="cart-icon" 
                title="Carrito">
          <i class="fas fa-shopping-cart cart-icon"></i>
          <span class="cart-count badge bg-warning text-dark position-absolute top-0 start-100 translate-middle">0</span>

        </button>
      </div>

      <!-- Menú hamburguesa (mobile) -->
      <div class="d-md-none">
        <button class="btn btn-outline-custom" 
                type="button" 
                data-bs-toggle="offcanvas" 
                data-bs-target="#mobileMenu" 
                title="Menú">
          <i class="fas fa-bars"></i>
        </button>
      </div>

      </div>
    </div>
  </div>

  <!-- Menú secundario (debajo del header principal) -->
  <nav class="nav-secundaria d-none d-md-flex">
    <div class="container d-flex gap-4 py-2">
      <a href="libros.php" class="nav-item">Libros</a>
      <a href="tecnologia.php" class="nav-item">Tecnología</a>
      <a href="home.php#novedades" class="nav-item">Novedades</a>
      <a href="informacion.php" class="nav-item">Información</a>
      <a href="mi_cuenta.php" class="nav-item">Mi cuenta</a>
    </div>
  </nav>

  <!-- Offcanvas para menú mobile -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
      <div class="offcanvas-header">
          <h5 class="offcanvas-title">Menú</h5>
          <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
      </div>
      <div class="offcanvas-body">
          <a href="mi_cuenta.php" class="d-block mb-2">Mi cuenta</a>
          <a href="libros.php" class="d-block mb-2">Libros</a>
          <a href="tecnologia.php" class="d-block mb-2">Tecnología</a>
          <a href="home.php#nuestros-programas" class="d-block mb-2">Novedades</a>
          <a href="informacion.php" class="d-block mb-2">Información</a>
      </div>
  </div>

</header>
      <!-- Modal del carrito -->
      <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="cartModalLabel">Mi Carrito</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <div id="cart-items"></div>
              <hr>
              <p>Total: $<span id="cart-total">0.00</span></p>
            </div>
            <div class="modal-footer">
              <button id="finalizar-compra" class="btn btn-primary">Finalizar Compra</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Bootstrap -->
      <div class="modal fade" id="usuarioModal" tabindex="-1" aria-labelledby="usuarioModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-end"> <!-- ajusta el tamaño y posición -->
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="usuarioModalLabel">Mi perfil</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="usuario-info">
              <div class="datos">
                <p><strong>Nombre:</strong> <?php echo $_SESSION['usuario']['nombre']; ?></p>
                <p><strong>Email:</strong> <?php echo $_SESSION['usuario']['email']; ?></p>
                <p><strong>Teléfono:</strong> <?php echo $_SESSION['usuario']['telefono']; ?></p>
                <p><strong>Dirección:</strong> <?php echo $_SESSION['usuario']['direccion']; ?></p>
              </div>
              <div class="btn-user-head d-flex justify-content-between mt-3">
                <a href="mi_cuenta.php" class="gestionar-btn btn btn-primary btn-sm">Gestionar cuenta</a>
                <a href="logout.php" class="logout-btn-h btn btn-danger btn-sm">Cerrar sesión</a>
              </div>
            </div>
          </div>
        </div>
      </div>
<!-- Scripts de Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../js/carrito.js"></script>
<script>
  // Cuando se abre el modal de usuario, escondemos overlay de búsqueda
const usuarioToggle = document.getElementById('usuario-toggle');
const usuarioModalEl = document.getElementById('usuarioModal');
if (usuarioToggle && usuarioModalEl) {
    usuarioModalEl.addEventListener('show.bs.modal', () => {
        overlay.style.display = 'none';
    });
}

</script>
<script>
const searchBtnMobile = document.getElementById('search-btn-mobile');
const mobileSearch = document.getElementById('mobile-search');

searchBtnMobile.addEventListener('click', (e) => {
    e.stopPropagation();
    mobileSearch.style.display = 'block';
    mobileSearch.querySelector('input').focus();
});

document.addEventListener('click', (e) => {
    if (!mobileSearch.contains(e.target) && e.target !== searchBtnMobile) {
        mobileSearch.style.display = 'none';
    }
});
</script>
