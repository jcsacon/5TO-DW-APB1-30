/**
 * Form JavaScript - Formulario de Contacto
 * Solo para la página contacto.html
 */

"use strict";

document.addEventListener("DOMContentLoaded", () => {
  const contactForm = document.querySelector(".contactForm");
  const responseMessage = document.querySelector(".response");
  const submitBtn = contactForm?.querySelector('button[type="submit"]');

  if (!contactForm) return;

  // ========================================
  // VALIDACIÓN EN TIEMPO REAL (Cliente)
  // ========================================
  const nombreInput = contactForm.querySelector('input[name="nombre"]');
  const emailInput = contactForm.querySelector('input[name="email"]');
  const mensajeInput = contactForm.querySelector('textarea[name="mensaje"]');

  // Función para mostrar error en campo
  const mostrarError = (input, mensaje) => {
    let errorDiv = input.parentElement.querySelector('.error-message');
    
    if (!errorDiv) {
      errorDiv = document.createElement('div');
      errorDiv.className = 'error-message';
      input.parentElement.appendChild(errorDiv);
    }
    
    errorDiv.textContent = mensaje;
    input.classList.add('input-error');
  };

  // Función para limpiar error
  const limpiarError = (input) => {
    const errorDiv = input.parentElement.querySelector('.error-message');
    if (errorDiv) {
      errorDiv.remove();
    }
    input.classList.remove('input-error');
  };

  // Validar nombre
  if (nombreInput) {
    nombreInput.addEventListener('blur', () => {
      const valor = nombreInput.value.trim();
      if (valor === '') {
        mostrarError(nombreInput, 'El nombre es obligatorio');
      } else if (valor.length < 3) {
        mostrarError(nombreInput, 'El nombre debe tener al menos 3 caracteres');
      } else {
        limpiarError(nombreInput);
      }
    });

    nombreInput.addEventListener('input', () => {
      if (nombreInput.value.trim().length >= 3) {
        limpiarError(nombreInput);
      }
    });
  }

  // Validar email
  if (emailInput) {
    emailInput.addEventListener('blur', () => {
      const valor = emailInput.value.trim();
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      
      if (valor === '') {
        mostrarError(emailInput, 'El email es obligatorio');
      } else if (!emailRegex.test(valor)) {
        mostrarError(emailInput, 'Ingresa un email válido');
      } else {
        limpiarError(emailInput);
      }
    });

    emailInput.addEventListener('input', () => {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (emailRegex.test(emailInput.value.trim())) {
        limpiarError(emailInput);
      }
    });
  }

  // Validar mensaje
  if (mensajeInput) {
    mensajeInput.addEventListener('blur', () => {
      const valor = mensajeInput.value.trim();
      if (valor === '') {
        mostrarError(mensajeInput, 'El mensaje es obligatorio');
      } else if (valor.length < 10) {
        mostrarError(mensajeInput, 'El mensaje debe tener al menos 10 caracteres');
      } else {
        limpiarError(mensajeInput);
      }
    });

    mensajeInput.addEventListener('input', () => {
      if (mensajeInput.value.trim().length >= 10) {
        limpiarError(mensajeInput);
      }
    });
  }

  // ========================================
  // ENVÍO DEL FORMULARIO CON AJAX
  // ========================================
  contactForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    // Limpiar mensajes anteriores
    responseMessage.classList.remove("open", "success", "error");
    
    // Validar que no haya errores visibles
    const errores = contactForm.querySelectorAll('.error-message');
    if (errores.length > 0) {
      mostrarRespuesta('Por favor, corrige los errores antes de enviar', 'error');
      return;
    }

    // Obtener datos del formulario
    const formData = new FormData(contactForm);

    // Deshabilitar botón y mostrar mensaje de carga
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.textContent = "Enviando...";
    }

    mostrarRespuesta('Enviando mensaje, por favor espera...', 'loading');

    try {
      // Enviar datos al servidor
      const response = await fetch("process_form.php", {
        method: "POST",
        body: formData,
      });

      // Verificar si la respuesta es correcta
      if (!response.ok) {
        throw new Error(`Error HTTP: ${response.status}`);
      }

      // Obtener respuesta JSON (manejar caso donde el servidor devuelva HTML u otra respuesta)
      let result;
      try {
        result = await response.json();
      } catch (parseError) {
        const text = await response.text();
        console.error('Respuesta no JSON del servidor:', text);
        mostrarRespuesta('Respuesta inesperada del servidor. Por favor intenta nuevamente más tarde.', 'error');
        return;
      }

      // Mostrar respuesta según el resultado
      if (result.success) {
        mostrarRespuesta(result.message, 'success');
        contactForm.reset(); // Limpiar formulario
        
        // Limpiar todos los errores visuales
        const todosLosInputs = contactForm.querySelectorAll('input, textarea');
        todosLosInputs.forEach(input => limpiarError(input));
      } else {
        let mensajeError = result.message || 'Error al enviar el mensaje';
        
        if (result.errors && result.errors.length > 0) {
          mensajeError += '<br><ul>';
          result.errors.forEach(error => {
            mensajeError += `<li>${error}</li>`;
          });
          mensajeError += '</ul>';
        }
        
        mostrarRespuesta(mensajeError, 'error');
      }

    } catch (error) {
      console.error("Error:", error);
      mostrarRespuesta(
        'Error de conexión. Por favor, verifica tu conexión a internet e intenta nuevamente.',
        'error'
      );
    } finally {
      // Rehabilitar botón
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.textContent = "Enviar mensaje";
      }
    }
  });

  // ========================================
  // FUNCIÓN PARA MOSTRAR RESPUESTAS
  // ========================================
  function mostrarRespuesta(mensaje, tipo) {
    responseMessage.innerHTML = mensaje;
    responseMessage.className = 'response open ' + tipo;

    // Auto-ocultar después de 5 segundos (excepto para errores)
    if (tipo !== 'error') {
      setTimeout(() => {
        responseMessage.classList.remove("open");
      }, 5000);
    } else {
      // Los errores se ocultan después de 8 segundos
      setTimeout(() => {
        responseMessage.classList.remove("open");
      }, 8000);
    }
  }
});
