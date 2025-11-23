/**
 * Main JavaScript - Portafolio Jhon Sacon
 * Funcionalidades comunes para todas las páginas
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
  // Inicializar AOS (Animate On Scroll)
  if (typeof AOS !== 'undefined') {
    AOS.init({
      once: true,
      duration: 1000,
      offset: 100
    });
  }

  // ========================================
  // MENÚ HAMBURGUESA (Responsive)
  // ========================================
  const nav = document.querySelector("#nav");
  const navBtn = document.querySelector("#nav-btn");
  const navBtnImg = document.querySelector("#nav-btn-img");

  if (navBtn && nav && navBtnImg) {
    navBtn.addEventListener("click", () => {
      if (nav.classList.toggle("open")) {
        navBtnImg.src = "img/icons/close.svg";
        navBtnImg.alt = "Cerrar menú";
      } else {
        navBtnImg.src = "img/icons/open.svg";
        navBtnImg.alt = "Abrir menú";
      }
    });

    // Cerrar menú al hacer clic en un enlace (solo en móvil)
    const navLinks = document.querySelectorAll(".nav-link");
    navLinks.forEach(link => {
      link.addEventListener("click", () => {
        if (window.innerWidth <= 977) {
          nav.classList.remove("open");
          navBtnImg.src = "img/icons/open.svg";
        }
      });
    });
  }

  // ========================================
  // HEADER STICKY AL HACER SCROLL
  // ========================================
  const header = document.querySelector("#header");
  const goToTop = document.querySelector("#goToTop");

  if (header) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 100) {
        header.classList.add("header-sticky");
        if (goToTop) goToTop.classList.add("reveal");
      } else {
        header.classList.remove("header-sticky");
        if (goToTop) goToTop.classList.remove("reveal");
      }
    });
  }

  // ========================================
  // NAVEGACIÓN ACTIVA (marca página actual)
  // ========================================
  const currentPage = window.location.pathname.split("/").pop() || "index.html";
  const navLinksAll = document.querySelectorAll(".nav-link");

  navLinksAll.forEach(link => {
    const linkPage = link.getAttribute("href");
    if (linkPage === currentPage || (currentPage === "" && linkPage === "index.html")) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });

  // ========================================
  // ANIMACIÓN DE BARRAS DE HABILIDADES
  // (Solo si existe la página "acerca.html")
  // ========================================
  const skillBars = document.querySelectorAll(".skill");
  
  if (skillBars.length > 0) {
    // Función para animar las barras
    const animateSkillBars = () => {
      skillBars.forEach(skillBar => {
        const fill = skillBar.querySelector(".skill-bar__fill");
        const percentage = skillBar.querySelector(".skill-percent");
        const progress = parseInt(fill.getAttribute("data-progress"), 10);

        // Animar el ancho de la barra
        fill.style.width = `${progress}%`;

        // Animar el contador de porcentaje
        let counter = 0;
        const interval = setInterval(() => {
          if (counter <= progress) {
            percentage.textContent = `${counter}%`;
            counter++;
          } else {
            clearInterval(interval);
          }
        }, 1500 / progress);
      });
    };

    // Observer para animar cuando las barras son visibles
    const observerOptions = {
      threshold: 0.5,
      rootMargin: "0px 0px -100px 0px"
    };

    const skillObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateSkillBars();
          skillObserver.disconnect(); // Solo animar una vez
        }
      });
    }, observerOptions);

    // Observar el contenedor de habilidades
    const skillsContainer = document.querySelector(".about-skills");
    if (skillsContainer) {
      skillObserver.observe(skillsContainer);
    }
  }

  // ========================================
  // SMOOTH SCROLL PARA BOTÓN "IR ARRIBA"
  // ========================================
  if (goToTop) {
    goToTop.addEventListener("click", (e) => {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
    });
  }
});
