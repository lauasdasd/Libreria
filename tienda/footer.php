<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer Quipu</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Bootstrap JS Bundle (incluye Popper) --> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    /* Evita el scroll horizontal */
    html, body {
      overflow-x: hidden;
      margin: 0;
      padding: 0;
    }

    footer {
      background-color: #1e1e1e;
      color: #eaeaea;
      padding: 50px 0 20px;
      font-family: 'Roboto', sans-serif;
    }

    footer h5 {
      color: #ffb703;
      font-weight: 600;
      margin-bottom: 15px;
    }

    footer a {
      color: #ccc;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    footer a:hover {
      color: #ffb703;
    }

    .footer-logo img {
      max-width: 220px;
      height: auto;
      filter: brightness(1.1);
    }

    .social-icons a {
      color: #ccc;
      margin-right: 15px;
      font-size: 1.3rem;
      transition: color 0.2s;
    }

    .social-icons a:hover {
      color: #ffb703;
    }

    .copy {
      text-align: center;
      color: #999;
      font-size: 0.9rem;
      margin-top: 30px;
      border-top: 1px solid #333;
      padding-top: 15px;
    }

    .whatsapp-flotante {
      position: fixed;
      bottom: 25px;
      right: 25px;
      z-index: 1000;
      background: #25d366;
      border-radius: 50%;
      padding: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
      transition: transform 0.2s ease;
    }

    .whatsapp-flotante:hover {
      transform: scale(1.1);
    }

    .whatsapp-flotante img {
      width: 35px;
      height: 35px;
      display: block;
    }

    @media (max-width: 768px) {
      .footer-logo img {
        margin-bottom: 15px;
      }
    }
  </style>
</head>
<body>

  <footer>
    <div class="container">
      <div class="row text-center text-md-start align-items-center">
        
        <!-- Logo -->
        <div class="col-md-3 mb-4 footer-logo text-center text-md-start">
          <img src="../Stock_Quipu/media_quipu/Quipu.png" alt="Quipu Books">
        </div>

        <!-- Sección enlaces -->
        <div class="col-md-6 mb-4">
          <div class="row">
            <div class="col-6 col-md-6">
              <h5>AYUDA</h5>
              <ul class="list-unstyled">
                <li><a href="informacion.php">Nosotros</a></li>
                <li><a href="informacion.php#contacto">Contacto</a></li>
                <li><a href="informacion.php#formas-pago">Formas de pago</a></li>
                <li><a href="informacion.php#faq">Preguntas frecuentes</a></li>
              </ul>
            </div>
            <div class="col-6 col-md-6">
              <h5>LEGAL</h5>
              <ul class="list-unstyled">
                <li><a href="Terminos y Condiciones.php">Términos y Condiciones</a></li>
                <li><a href="Politica de Privacidad.php">Política de Privacidad</a></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Redes -->
        <div class="col-md-3 mb-4 text-center text-md-end">
          <div class="social-icons">
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-facebook"></i></a>
          </div>
          <p class="mt-3 mb-0 small"><i class="fa fa-envelope me-2"></i>quipu6275@gmail.com</p>
        </div>

      </div>

      <div class="copy">
        &copy; 2025 <strong>Quipu Books</strong> — Todos los derechos reservados.
      </div>
    </div>
  </footer>

  <!-- Botón flotante WhatsApp -->
  <a href="https://wa.me/xxxxxxx?text=Hola,%20quiero%20hacer%20una%20compra" 
     target="_blank" 
     class="whatsapp-flotante">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
  </a>

</body>
</html>
