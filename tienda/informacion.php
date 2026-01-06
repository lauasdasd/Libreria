<?php
require 'header.php';
?>

<section class="py-5 bg-light">
  <div class="container">

    <!-- Nosotros -->
    <section id="nosotros" class="mb-5 text-center">
      <h2 class="mb-4">Sobre Nosotros</h2>
      <div class="card shadow-sm mx-auto" style="max-width: 800px;">
        <img src="../Stock_Quipu/media_quipu/logo1.jpeg" class="card-img-top img-fluid" alt="Logo Quipu">
        <div class="card-body">
          <p class="lead mb-0">
            Quipu Books es una empresa dedicada a la venta de libros de diversas categorías, ofreciendo a nuestros clientes la posibilidad de explorar y leer el primer capítulo antes de comprar. También brindamos un sistema de control de stock eficiente para facilitar la gestión de inventarios.
          </p>
        </div>
      </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="mb-5">
      <h2 class="mb-4 text-center">Contacto</h2>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title">Consultas sobre libros</h5>
              <p class="card-text mb-1">Teléfono: 364-4544099 - 364-4583919</p>
              <p class="card-text">Correo: <a href="mailto:quipu6275@gmail.com">quipu6275@gmail.com</a></p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title">Consultas sobre celulares</h5>
              <p class="card-text mb-1">Teléfono: 364-4151364</p>
              <p class="card-text">Correo: <a href="mailto:quipu6275@gmail.com">quipu6275@gmail.com</a></p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Formas de Pago y Entrega -->
    <section id="formas-pago" class="mb-5">
      <h2 class="mb-4 text-center">Formas de Pago y Entrega</h2>
      <div class="row g-4">
        <div class="col-md-6">
          <div class="card shadow-sm h-100 text-center p-3">
            <h5>Formas de Pago</h5>
            <ul class="list-unstyled mb-0">
              <li>Mercado Pago</li>
              <li>Tarjetas de crédito/débito (Unicobros)</li>
              <li>Efectivo (en tienda física)</li>
            </ul>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card shadow-sm h-100 text-center p-3">
            <h5>Formas de Entrega</h5>
            <ul class="list-unstyled mb-0">
              <li>Envios dentro de las 4 avenidas sin costo (Pcia. Roque Sáenz Peña)</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- Dirección -->
    <section id="direccion" class="mb-5 text-center">
      <h2 class="mb-4">Dirección</h2>
      <p class="mb-3">
        Calle 15 entre 0 y 00 B° Reserva Este, Presidencia Roque Sáenz Peña - Chaco, Argentina
      </p>
      <div class="map-responsive card shadow-sm">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d890.4018902967656!2d-60.43225070939949!3d-26.788776704358536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1ses-419!2sar!4v1737122526519!5m2!1ses-419!2sar" 
          width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </section>

    <!-- Preguntas Frecuentes -->
    <section id="faq" class="mb-5">
      <h2 class="mb-4 text-center">Preguntas Frecuentes</h2>
      <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
          <h2 class="accordion-header" id="faqHeading1">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
              ¿Cuánto tarda el envío?
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse show" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
            <div class="accordion-body">Los envíos demoran entre 2 y 7 días hábiles dependiendo de la ubicación.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="faqHeading2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
              ¿Cuál es el costo de envío?
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
            <div class="accordion-body">El costo de envío varía según la ubicación y debe acordarse directamente con el vendedor al momento de realizar la compra.</div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="faqHeading3">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
              ¿Puedo realizar cambios o devoluciones?
            </button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
            <div class="accordion-body">Sí, aceptamos cambios y devoluciones dentro de los primeros 30 días.</div>
          </div>
        </div>
      </div>
    </section>

  </div>
</section>

<style>
/* Map responsive */
.map-responsive {
  overflow: hidden;
  padding-bottom: 56.25%;
  position: relative;
  height: 0;
}
.map-responsive iframe {
  left: 0;
  top: 0;
  height: 100%;
  width: 100%;
  position: absolute;
}

/* Card hover efecto suave */
.card:hover {
  transform: translateY(-5px);
  transition: transform 0.3s ease;
}

/* Secciones */
section h2 {
  color: #343a40;
  font-weight: 700;
}

section p, section li {
  color: #495057;
  font-size: 1rem;
}
</style>

<?php
require_once 'footer.php';
?>
