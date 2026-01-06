// Inicialización del Swiper
const swiper = new Swiper('.swiper-container', {
    loop: true,  // Si quieres que el carrusel sea infinito
    autoplay: {
      delay: 5000,  // Tiempo entre imágenes en milisegundos
    },
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    },
  });
  