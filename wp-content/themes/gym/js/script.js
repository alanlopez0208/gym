function gymWordPress() {
  if (document.querySelector(".swiper")) {
    const opciones = {
      loop: true,
      autoplay: {
        delay: 5000,
      },
    };
    new Swiper(".swiper", opciones);
  }

  const hamburger = document.querySelector(".hamburger-menu");
  hamburger.addEventListener("click", function () {
    const menu = document.querySelector(".contenedor-menu");
    menu.classList.toggle("mostrar");
  });
}

document.addEventListener("DOMContentLoaded", gymWordPress);

window.onscroll = function () {
  const scroll = window.scrollY;

  const barraNav = document.querySelector(".barra-navegacion");

  console.log(scroll);
  if (scroll > 300) {
    barraNav.classList.add("fixed-top");
  } else {
    barraNav.classList.remove("fixed-top");
  }
};
