// Sofia Contreras Rodriguez y Andres Gonzalez 2848527 C //

// Esperamos a que el DOM esté completamente cargado antes de ejecutar el script
document.addEventListener("DOMContentLoaded", () => {
  // Obtenemos el contenedor principal (aunque en este fragmento no lo usamos directamente)
  const main = document.getElementById("main-content");

  // ----- CARRUSEL -----

  // Variable para llevar la cuenta del índice del slide actual
  let currentSlide = 0;

  // Seleccionamos todas las imágenes dentro del carrusel (con clase 'carrusel')
  const slides = document.querySelectorAll('.carrusel img');

  // Función para mostrar un slide según el índice que recibe
  function showSlide(index) {
    // Recorremos todas las imágenes y removemos la clase 'active'
    slides.forEach((slide, i) => {
      slide.classList.remove('active');
      // Al slide que coincide con el índice actual le agregamos la clase 'active' para mostrarlo
      if (i === index) slide.classList.add('active');
    });
  }

  // Función para avanzar al siguiente slide (circular, vuelve al primero al llegar al final)
  function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
  }

  // Solo si hay imágenes en el carrusel, iniciamos el ciclo automático
  if (slides.length > 0) {
    // Cada 3 segundos avanzamos al siguiente slide
    setInterval(nextSlide, 3000);
    // Mostramos el slide inicial al cargar la página
    showSlide(currentSlide);
  }


// Delegación de eventos para manejar clics en enlaces y botones con clase 'nav-link'
document.body.addEventListener("click", function (e) {
  // Obtener el contenedor principal donde se cargará el contenido dinámico
  const main = document.getElementById("main-content");

  // Buscar si el clic fue en un elemento (o padre cercano) con la clase 'nav-link'
  const link = e.target.closest(".nav-link");

  // Si encontramos un enlace con atributo data-page
  if (link && link.dataset.page) {
    e.preventDefault(); // Prevenir comportamiento por defecto (navegación tradicional)

    // Obtener la ruta de la página a cargar desde el atributo data-page
    let page = link.dataset.page;

    // Si el enlace es para la página de inicio y el usuario está logueado,
    // en vez de cargar inicio cargamos el dashboard
    if (page === "/postresdemama/views/inicio.php" && typeof isLoggedIn !== "undefined" && isLoggedIn) {
      page = "/postresdemama/views/productos/dashboard.php";
    }

    // Usamos fetch para cargar el contenido de la página solicitada sin recargar toda la página
    fetch(page)
      .then(res => {
        if (!res.ok) throw new Error("No se pudo cargar la página");
        return res.text(); // Convertir la respuesta a texto (HTML)
      })
      .then(html => {
        // Insertar el HTML recibido dentro del contenedor principal
        main.innerHTML = html;

        // Si cargamos el dashboard, queremos que automáticamente se cargue la categoría "Promociones"
        if (page === "/postresdemama/views/productos/dashboard.php") {
          // Pequeño retardo para asegurarnos que el DOM ya fue actualizado
          setTimeout(() => {
            // Buscar el botón "Promociones" dentro del contenedor principal
            const btnPromociones = main.querySelector('.categorias button:nth-child(1)');
            if (btnPromociones) {
              // Llamar a la función para cargar la categoría promocionada y pasar el botón para activar estilos
              cargarCategoria('/postresdemama/views/productos/categorias/promociones.php', btnPromociones);
            }
          }, 50); // retardo corto para asegurar que el contenido está listo
        }
      })
      .catch(err => {
        // En caso de error, mostrar mensaje simple en el contenedor principal
        main.innerHTML = "<p>Error al cargar el contenido.</p>";
        // También imprimir el error en consola para depuración
        console.error(err);
      });

    // Terminar aquí para que no se propague el evento
    return;
  }
});


// Botón cancelar
if (btnCancelar) {
  e.preventDefault(); // Evitar la acción por defecto del botón (ej. submit o navegación)

  // Mostrar un diálogo de confirmación para que el usuario confirme si quiere cancelar
  const confirmar = confirm("¿Estás seguro de que quieres cancelar los cambios?");

  if (confirmar) {
    // Si el usuario confirma, obtener la página a cargar desde el atributo data-page del botón
    const page = btnCancelar.dataset.page;

    // Hacer una petición fetch para cargar esa página sin recargar toda la web
    fetch(page)
      .then(res => res.text()) // Obtener el contenido HTML como texto
      .then(html => {
        // Insertar el contenido recibido dentro del contenedor principal 'main'
        main.innerHTML = html;
      })
      .catch(err => console.error("Error al cargar la página:", err)); // Mostrar error en consola si falla
  }
}
});

// Escuchar clics en todo el cuerpo para delegar eventos
document.body.addEventListener("click", function (e) {
  const target = e.target;

  // --- Abrir modal para agregar (botón con clase .btn-agregar) ---
  if (target.classList.contains("btn-agregar")) {
    e.preventDefault();
    const page = target.getAttribute("data-page"); // Obtener URL desde atributo data-page
    fetch(page) // Cargar contenido del formulario
      .then(res => res.text())
      .then(html => {
        document.getElementById("contenido-modal").innerHTML = html; // Insertar contenido en modal
        document.getElementById("modal-formulario").style.display = "flex"; // Mostrar modal
      });
  }

  // --- Botón carrito ---
  if (e.target.closest("#btn-carrito")) {
    e.preventDefault();

    // Validar sesión con llamada a PHP que retorna JSON
    fetch("/postresdemama/controllers/sesion/validarSesion.php")
      .then(res => res.json())
      .then(data => {
        if (!data.logueado) {
          // No está logueado → mostrar mensaje e invitación a iniciar sesión o registrarse
          document.getElementById("main-content").innerHTML = `
            <div class="mensaje-roja" style="text-align:center; padding: 20px;">
              <p>⚠️ Debes iniciar sesión para ver el carrito.</p>
              <div style="margin-top: 15px;">
                <button class="btn nav-link" data-page="/postresdemama/views/auth/loginForm.php">🔑 Iniciar Sesión</button>
                <button class="btn nav-link" data-page="/postresdemama/views/auth/registerForm.php">📝 Registrarse</button>
              </div>
            </div>
          `;
        } else if (data.rol === 1) {
          // Si es cliente (rol 1), cargar el carrito dinámicamente
          fetch("/postresdemama/views/carrito/carrito.php")
            .then(res => res.text())
            .then(html => {
              document.getElementById("main-content").innerHTML = html;
            })
            .catch(err => {
              console.error("Error cargando carrito.php", err);
              document.getElementById("main-content").innerHTML = `
                <div class="mensaje-roja" style="text-align:center; padding: 20px;">
                  <p>🚫 No se pudo cargar el carrito.</p>
                </div>
              `;
            });
        } else {
          // Si es otro rol (ej. admin), mostrar mensaje de acceso denegado
          document.getElementById("main-content").innerHTML = `
            <div class="mensaje-roja" style="text-align:center; padding: 20px;">
              <p>🚫 Tu rol no tiene acceso al carrito.</p>
            </div>
          `;
        }
      })
      .catch(err => {
        console.error("Error al validar sesión", err);
        document.getElementById("main-content").innerHTML = `
          <div class="mensaje-roja" style="text-align:center; padding: 20px;">
            <p>❌ Error al validar la sesión.</p>
          </div>
        `;
      });
  }

  document.addEventListener("click", function(e){
  // --- Agregar producto al carrito ---
  if (e.target.closest("#btn-agregar-carrito")) {
    const idProducto = e.target.getAttribute("data-id");
    const cantidadEl = document.getElementById("modal-cantidad");
    const cantidad = cantidadEl ? parseInt(cantidadEl.value) : 1;

    fetch("controllers/carrito/agregarCarrito.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "id=" + encodeURIComponent(idProducto) + "&cantidad=" + encodeURIComponent(cantidad),
      credentials: "include"
    })
    .then(res => res.json())
    .then(data => {
      console.log("Respuesta PHP:", data);
      if (data.ok) {
        // Cerrar modal
        const modal = document.getElementById("modal-producto");
        if(modal) modal.style.display = "none";

        // Recargar carrito
        fetch("views/carrito/carrito.php", { credentials: "include" })
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });

        // Actualizar variable global carrito
        carrito = data.carrito;
      } else {
        Swal.fire("❌ Error", data.mensaje, "error");
      }
    })
    .catch(err => console.error("Error al agregar al carrito", err));
  }
});


  // --- Botón seguir comprando en carrito ---
  if (e.target.closest("#btn-seguir-comprando")) {
    e.preventDefault();

    // Recargar el dashboard con productos
    fetch("/postresdemama/views/productos/dashboard.php")
      .then(res => res.text())
      .then(html => {
        document.querySelector("main").innerHTML = html;
      })
      .catch(err => console.error("Error al recargar productos:", err));

    return;
  }

  // --- Abrir modal para editar (botón con clase .btn-editar) ---
  if (target.classList.contains("btn-editar")) {
    e.preventDefault();
    const page = target.getAttribute("data-page");
    fetch(page)
      .then(res => res.text())
      .then(html => {
        document.getElementById("contenido-modal").innerHTML = html;
        document.getElementById("modal-formulario").style.display = "flex";
      })
      .catch(err => {
        console.error("Error al cargar el formulario de edición:", err);
        alert("❌ Error al cargar el formulario de edición.");
      });
  }

  // --- Cerrar modal (clic en botón cerrar o fondo del modal) ---
  if (target.id === "cerrar-modal" || target.id === "modal-formulario") {
    document.getElementById("modal-formulario").style.display = "none";
    document.getElementById("contenido-modal").innerHTML = "";
  }
});


/* Delegación: actualizar cantidad */
// Escucho cambios en todo el documento para detectar cuando se modifica un input con clase 'input-cantidad'
document.addEventListener('change', function (e) {
  const target = e.target;

  // Solo continuar si el elemento que cambió tiene la clase 'input-cantidad'
  if (!target.classList.contains('input-cantidad')) return;

  // Obtengo el id del producto desde el atributo data-id del input
  const id = target.dataset.id;

  // Leo la cantidad ingresada y la convierto a número entero
  let cantidad = parseInt(target.value, 10);

  // Validación: si la cantidad no es un número o es menor que 1, la ajusto a 1
  if (isNaN(cantidad) || cantidad < 1) {
    cantidad = 1;
    target.value = 1; // Actualizo el input para que muestre el valor corregido
  }

  // Opcional: deshabilito el input para evitar que el usuario cambie la cantidad mientras se procesa la petición
  target.disabled = true;

  // Envío la actualización al servidor mediante fetch con método POST y datos codificados en formato URL
  fetch('/postresdemama/controllers/carrito/actualizarCarrito.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    // Paso el id y la cantidad como parámetros
    body: 'id=' + encodeURIComponent(id) + '&cantidad=' + encodeURIComponent(cantidad),
    credentials: 'include' // Incluyo cookies para mantener sesión activa
  })
    .then(res => {
      // Verifico que la respuesta sea correcta
      if (!res.ok) throw new Error('Error en la respuesta del servidor');
      // Retorno el texto HTML de la respuesta
      return res.text();
    })
    .then(html => {
      // Reemplazo el contenido del <main> con el carrito actualizado recibido desde el servidor
      const main = document.querySelector('main');
      if (main) main.innerHTML = html;
    })
    .catch(err => {
      // En caso de error, muestro un mensaje en consola y alerta para el usuario
      console.error('Error al actualizar cantidad:', err);
      alert('No se pudo actualizar la cantidad. Intenta de nuevo.');
    })
    .finally(() => {
      // Siempre vuelvo a habilitar el input, aunque haya habido error o éxito
      target.disabled = false;
    });
});


/* Delegación: eliminar producto */
document.addEventListener('click', function (e) {
  // Busco si el elemento clicado o algún ancestro tiene la clase 'btn-eliminar'
  const btn = e.target.closest('.btn-eliminar');
  if (!btn) return; // Si no es un botón eliminar, salgo

  e.preventDefault(); // Evito la acción por defecto (por ejemplo, un enlace)

  // Obtengo el id del producto que se quiere eliminar, desde data-id del botón
  const id = btn.dataset.id;

  // Confirmo con el usuario si realmente quiere eliminar el producto
  if (!confirm('¿Eliminar este producto del carrito?')) return; // Si cancela, no hago nada

  // Deshabilito el botón para evitar clicks repetidos mientras se procesa la petición
  btn.disabled = true;

  // Envío la solicitud al servidor para eliminar el producto del carrito
  fetch('/postresdemama/controllers/carrito/eliminarCarrito.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    // Solo mando el id del producto
    body: 'id=' + encodeURIComponent(id),
    credentials: 'include' // Incluyo cookies para mantener la sesión
  })
    .then(res => {
      // Verifico que la respuesta sea exitosa
      if (!res.ok) throw new Error('Error en la respuesta del servidor');
      // Devuelvo el HTML actualizado del carrito
      return res.text();
    })
    .then(html => {
      // Reemplazo el contenido del <main> con el carrito actualizado después de eliminar el producto
      const main = document.querySelector('main');
      if (main) main.innerHTML = html;
    })
    .catch(err => {
      // En caso de error, muestro mensaje en consola y alerta para el usuario
      console.error('Error al eliminar producto:', err);
      alert('No se pudo eliminar el producto. Intenta de nuevo.');
    })
    .finally(() => {
      // Siempre vuelvo a habilitar el botón, para permitir nuevas acciones
      btn.disabled = false;
    });
});


// Escucho el evento "submit" en todo el body para manejar el envío de formularios usando delegación de eventos
document.body.addEventListener("submit", function (e) {
  const form = e.target; // Obtengo el formulario que se está enviando (evento submit)

  // -------- ACTUALIZAR CUENTA DE USUARIO --------
  if (form.id === "formActualizarCuenta") {
    e.preventDefault(); // Evito que la página se recargue al enviar el formulario

    const formData = new FormData(form); // Obtengo los datos del formulario en formato FormData

    // Envío los datos al servidor para actualizar la cuenta (mediante fetch con método POST)
    fetch(BASE_URL + "controllers/usuario/actualizarCuentaController.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text()) // Espero la respuesta como texto
      .then(response => {
        // Si la respuesta es "OK" (sin espacios), entonces...
        if (response.trim() === "OK") {
          // Cargo la vista "miCuenta.php" para actualizar la sección de contenido principal
          fetch("/postresdemama/views/auth/miCuenta.php")
            .then(res => res.text())
            .then(html => {
              const main = document.getElementById("main-content");
              main.innerHTML = html; // Reemplazo el contenido principal con la nueva vista

              // Creo un mensaje de confirmación y lo agrego al inicio del contenedor de cuenta
              const mensaje = document.createElement("div");
              mensaje.className = "mensaje-verde";
              mensaje.textContent = "✅ Cambios guardados correctamente.";
              main.querySelector(".cuenta-container")?.prepend(mensaje);
            });
        } else {
          // Si la respuesta no es OK, muestro una alerta con el error que envió el servidor
          alert("❌ Error al guardar: " + response);
        }
      })
      .catch(err => {
        // Si ocurre un error en la petición fetch, lo muestro en consola y muestro alerta al usuario
        console.error("Error:", err);
        alert("❌ Hubo un error al guardar los cambios.");
      });
  }

  // -------- EDITAR USUARIO --------
  if (form.id === "formEditarUsuario") {
    e.preventDefault();

    const formData = new FormData(form);

    // Envío datos para actualizar usuario
    fetch("/postresdemama/controllers/usuarios/actualizar_usuario.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        alert(response); // Muestro el mensaje que regresa el servidor

        // Cierro el modal y limpio su contenido
        document.getElementById("modal-formulario").style.display = "none";
        document.getElementById("contenido-modal").innerHTML = "";

        // Recargo la lista de usuarios para reflejar los cambios
        fetch("/postresdemama/views/admin/usuarios/usuarios.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      })
      .catch(err => {
        console.error("Error al actualizar usuario:", err);
        alert("❌ Error al actualizar usuario.");
      });
  }

  // -------- EDITAR PRODUCTO --------
  if (form.id === "formEditarProducto") {
    e.preventDefault();

    const formData = new FormData(form);

    // Actualizo producto enviando datos al servidor
    fetch("/postresdemama/controllers/productos/actualizar_producto.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        alert(response); // Muestro respuesta

        // Cierro modal y limpio contenido
        document.getElementById("modal-formulario").style.display = "none";
        document.getElementById("contenido-modal").innerHTML = "";

        // Recargo listado de productos para reflejar cambios
        fetch("/postresdemama/views/admin/productos/productos.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      })
      .catch(err => {
        console.error("Error al actualizar producto:", err);
        alert("❌ Error al actualizar producto.");
      });
  }

  // -------- EDITAR VENTA --------
  if (form.id === "formEditarVenta") {
    e.preventDefault();

    const formData = new FormData(form);

    // Envío datos para actualizar venta
    fetch("/postresdemama/controllers/ventas/actualizar_venta.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        alert(response); // Muestro mensaje del servidor

        // Cierro modal y limpio contenido
        document.getElementById("modal-formulario").style.display = "none";
        document.getElementById("contenido-modal").innerHTML = "";

        // Recargo listado de ventas
        fetch("/postresdemama/views/admin/ventas/ventas.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      })
      .catch(err => {
        console.error("Error al actualizar venta:", err);
        alert("❌ Error al actualizar venta.");
      });
  }

  // -------- EDITAR PEDIDO --------
  if (form.id === "formEditarPedido") {
    e.preventDefault();

    const formData = new FormData(form);

    // Envío datos para actualizar pedido
    fetch("/postresdemama/controllers/pedidos/actualizar_pedido.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        // Si respuesta es OK, recargo tabla pedidos y cierro modal
        if (response.trim() === "OK") {
          fetch("/postresdemama/views/admin/pedidos/pedidos.php")
            .then(res => res.text())
            .then(html => {
              document.getElementById("main-content").innerHTML = html;
            });

          document.getElementById("modal-formulario").style.display = "none";
          document.getElementById("contenido-modal").innerHTML = "";
        } else {
          // Si no OK, muestro error
          alert("❌ Error al guardar: " + response);
        }
      })
      .catch(err => {
        console.error("Error:", err);
        alert("❌ Error al guardar cambios.");
      });
  }

  // -------- EDITAR DOMICILIO --------
  if (form.id === "formEditarDomicilio") {
    e.preventDefault();

    const formData = new FormData(form);

    // Envío datos para actualizar domicilio
    fetch("/postresdemama/controllers/domicilios/actualizar_domicilio.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        if (response.trim() === "OK") {
          alert("✅ Domicilio actualizado correctamente.");

          // Cierro modal y limpio contenido
          document.getElementById("modal-formulario").style.display = "none";
          document.getElementById("contenido-modal").innerHTML = "";

          // Recargo tabla domicilios
          fetch("/postresdemama/views/admin/domicilios/domicilios.php")
            .then(res => res.text())
            .then(html => {
              document.getElementById("main-content").innerHTML = html;
            });
        } else {
          alert(response); // Muestro mensaje de error o información que envía el servidor
        }
      })
      .catch(err => {
        console.error("Error:", err);
        alert("❌ Error al guardar los cambios.");
      });
  }

  // -------- EDITAR PAGO --------
  if (form.id === "formEditarPago") {
    e.preventDefault();

    const formData = new FormData(form);

    // Envío datos para actualizar pago
    fetch("/postresdemama/controllers/pagos/actualizar_pago.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        if (response.trim() === "OK") {
          // Si OK, recargo listado de pagos y cierro modal
          fetch("/postresdemama/views/admin/pagos/pagos.php")
            .then(res => res.text())
            .then(html => {
              document.getElementById("main-content").innerHTML = html;
              document.getElementById("modal-formulario").style.display = "none";
              document.getElementById("contenido-modal").innerHTML = "";
            });
        } else {
          alert("❌ Error al actualizar: " + response);
        }
      })
      .catch(err => {
        console.error("Error:", err);
        alert("❌ Error al enviar datos.");
      });
  }

});


// Captura global de envíos de formularios de filtros en toda la página
document.addEventListener("submit", function (e) {
  // Compruebo que el evento fue disparado por un formulario cuyo id empieza con "formFiltros"
  if (e.target && e.target.id.startsWith("formFiltros")) {
    e.preventDefault(); // Evito que la página se recargue al enviar el formulario

    // Defino variable para identificar el módulo según el formulario que se envió
    let modulo = "";

    // Según el id del formulario, asigno el nombre del módulo correspondiente
    switch (e.target.id) {
      case "formFiltrosUsuarios":
        modulo = "usuarios";
        break;
      case "formFiltrosPedidos":
        modulo = "pedidos";
        break;
      case "formFiltrosPagos":
        modulo = "pagos";
        break;
      case "formFiltrosVentas":
        modulo = "ventas";
        break;
      case "formFiltrosDomicilios":
        modulo = "domicilios";
        break;
      case "formFiltrosProductos":
        modulo = "productos";
        break;
    }

    // Si encontré un módulo válido (que corresponde a un formulario conocido)
    if (modulo !== "") {
      // Creo un objeto FormData con los datos del formulario enviado
      const formData = new FormData(e.target);

      // Convierto esos datos a formato URL con query parameters (clave=valor&...)
      const query = new URLSearchParams(formData).toString();

      // Armo la URL para hacer la petición GET a la página del módulo con los filtros aplicados
      const url = `/postresdemama/views/admin/${modulo}/${modulo}.php?${query}`;


      // Realizo la petición fetch para obtener la vista filtrada
      fetch(url)
        .then((res) => res.text()) // Espero el contenido HTML como texto
        .then((html) => {
          // Inserto el HTML recibido dentro del contenedor principal para actualizar la vista
          document.getElementById("main-content").innerHTML = html;
        })
        .catch((err) =>
          // Si ocurre un error, lo muestro en consola con el módulo afectado
          console.error(`Error cargando filtros de ${modulo}:`, err)
        );
    }
  }
});


// Captura global de clics para limpiar filtros en cualquier módulo
document.addEventListener("click", function (e) {
  // Verifico que el elemento clickeado tenga un id que empiece con "btnLimpiarFiltros"
  if (e.target && e.target.id.startsWith("btnLimpiarFiltros")) {
    // Variables para guardar el nombre del módulo y el id del formulario correspondiente
    let modulo = "";
    let formId = "";

    // Según el id del botón que fue clickeado, asigno el módulo y formulario relacionado
    switch (e.target.id) {
      case "btnLimpiarFiltrosUsuarios":
        modulo = "usuarios";
        formId = "formFiltrosUsuarios";
        break;
      case "btnLimpiarFiltrosPedidos":
        modulo = "pedidos";
        formId = "formFiltrosPedidos";
        break;
      case "btnLimpiarFiltrosPagos":
        modulo = "pagos";
        formId = "formFiltrosPagos";
        break;
      case "btnLimpiarFiltrosVentas":
        modulo = "ventas";
        formId = "formFiltrosVentas";
        break;
      case "btnLimpiarFiltrosDomicilios":
        modulo = "domicilios";
        formId = "formFiltrosDomicilios";
        break;
      case "btnLimpiarFiltrosProductos":
        modulo = "productos";
        formId = "formFiltrosProductos";
        break;
    }

    // Si encontré un módulo válido para limpiar filtros
    if (modulo !== "") {
      // Obtengo el formulario de filtros correspondiente
      const form = document.getElementById(formId);

      // Si el formulario existe, reseteo sus campos para limpiar los filtros
      if (form) {
        form.reset();
      }

      // Luego hago una petición fetch para recargar la vista sin filtros
      fetch(`/postresdemama/views/admin/${modulo}/${modulo}.php`)

        .then((res) => res.text()) // Espero la respuesta en texto (HTML)
        .then((html) => {
          // Actualizo el contenido principal con la vista limpia
          document.getElementById("main-content").innerHTML = html;
        })
        .catch((err) =>
          // Si ocurre un error en la petición, lo muestro en consola
          console.error(`Error al limpiar filtros de ${modulo}:`, err)
        );
    }
  }
});


// Escucho envío de formularios en toda la página
document.addEventListener("submit", function(e) {

    // Si el formulario enviado es para actualizar la cuenta
    if (e.target.id === "formActualizarCuenta") {
        e.preventDefault(); // Evito que se recargue la página

        // Creo un objeto con los datos del formulario
        const formData = new FormData(e.target);

        // Envío los datos al controlador PHP para actualizar la cuenta
        fetch("/postresdemama/controllers/usuario/actualizarCuentaController.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text()) // Espero respuesta en texto
        .then(data => {
            // Si la respuesta es "OK", muestro mensaje de éxito; si no, muestro error
            alert(data === "OK" ? "✅ Datos actualizados" : data);
        });
    }

    // Si el formulario es para cambiar contraseña
    if (e.target.id === "formCambiarPassword") {
        e.preventDefault(); // Evito recarga de página

        const formData = new FormData(e.target); // Tomo los datos del formulario

        // Envío datos al controlador PHP que cambia la contraseña
        fetch("/postresdemama/controllers/usuario/cambiarPasswordController.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text()) // Espero respuesta como texto
        .then(data => {
            alert(data); // Muestro el mensaje recibido (éxito o error)
            // Si el mensaje contiene el check ✅, limpio el formulario (reseteo)
            if (data.includes("✅")) {
                e.target.reset();
            }
        });
    }
});


  
// Escucho el evento submit en todo el body para manejar envíos de formularios de agregado
document.body.addEventListener("submit", function (e) {
  const form = e.target; // Capturo el formulario que se está enviando

  // 📝 Agregar un nuevo pedido
  if (form.id === "formAgregarPedido") {
    e.preventDefault(); // Evito que la página recargue

    const formData = new FormData(form); // Capturo los datos del formulario

    // Envío datos al backend para insertar el pedido
    fetch("/postresdemama/controllers/pedidos/insertar_pedido.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text()) // Espero la respuesta en texto
      .then(response => {
        if (response.trim() === "OK") {
          alert("✅ Pedido agregado correctamente."); // Mensaje de éxito
          // Cierro el modal y limpio contenido del modal
          document.getElementById("modal-formulario").style.display = "none";
          document.getElementById("contenido-modal").innerHTML = "";

          // Recargo la tabla de pedidos para mostrar el nuevo pedido
          fetch("/postresdemama/views/admin/pedidos/pedidos.php")
            .then(res => res.text())
            .then(html => {
              document.getElementById("main-content").innerHTML = html;
            });
        } else {
          alert("❌ Error al agregar pedido: " + response); // Muestro error recibido
        }
      })
      .catch(err => {
        console.error("Error:", err); // Mensaje en consola si falla la petición
        alert("❌ Hubo un error al procesar el pedido."); // Alerta para el usuario
      });
  }

  // 🧑‍💼 Agregar un nuevo usuario (misma lógica que para pedido)
  if (form.id === "formAgregarUsuario") {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("/postresdemama/controllers/usuarios/insertar_usuario.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        alert(response); // Muestro respuesta (éxito o error)

        // Cierro modal y limpio contenido
        document.getElementById("modal-formulario").style.display = "none";
        document.getElementById("contenido-modal").innerHTML = "";

        // Recargo tabla de usuarios para ver el nuevo usuario
        fetch("/postresdemama/views/admin/usuarios/usuarios.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      })
      .catch(error => {
        console.error("Error al agregar:", error);
        alert("❌ Error al guardar el usuario.");
      });
  }

  // 💰 Agregar una nueva venta
  if (form.id === "formAgregarVenta") {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("/postresdemama/controllers/ventas/insertar_venta.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        alert(response); // Muestro mensaje de éxito o error

        // Cierro modal y limpio contenido
        document.getElementById("modal-formulario").style.display = "none";
        document.getElementById("contenido-modal").innerHTML = "";

        // Recargo tabla de ventas para mostrar la venta agregada
        fetch("/postresdemama/views/admin/ventas/ventas.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      })
      .catch(err => {
        console.error("Error al registrar la venta:", err);
        alert("❌ Error al guardar la venta.");
      });
  }

  // 📦 Agregar un nuevo producto
  if (form.id === "formAgregarProducto") {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("/postresdemama/controllers/productos/insertar_producto.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        alert(response); // Mensaje con resultado

        // Cierro modal y limpio contenido
        document.getElementById("modal-formulario").style.display = "none";
        document.getElementById("contenido-modal").innerHTML = "";

        // Recargo tabla de productos para mostrar el nuevo producto
        fetch("/postresdemama/views/admin/productos/productos.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      })
      .catch(err => {
        console.error("Error al guardar producto:", err);
        alert("❌ Error al guardar el producto.");
      });
  }

  // 🏠 Agregar un nuevo domicilio
  if (form.id === "formAgregarDomicilio") {
    e.preventDefault();

    const formData = new FormData(form);

    fetch("/postresdemama/controllers/domicilios/insertar_domicilio.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        if (response.trim() === "OK") {
          alert("✅ Domicilio agregado correctamente."); // Mensaje de éxito
          // Cierro modal y limpio contenido
          document.getElementById("modal-formulario").style.display = "none";
          document.getElementById("contenido-modal").innerHTML = "";

          // Recargo tabla de domicilios para ver el domicilio nuevo
          fetch("/postresdemama/views/admin/domicilios/domicilios.php")
            .then(res => res.text())
            .then(html => {
              document.getElementById("main-content").innerHTML = html;
            });
        } else {
          alert(response); // Muestro error recibido
        }
      })
      .catch(err => {
        console.error("Error:", err);
        alert("❌ Hubo un error al guardar.");
      });
  }

  // 💳 Agregar un nuevo pago
  if (form.id === "formAgregarPago") {
    e.preventDefault();
    const formData = new FormData(form);

    fetch("/postresdemama/controllers/pagos/insertar_pago.php", {
      method: "POST",
      body: formData
    })
      .then(res => res.text())
      .then(response => {
        if (response.trim() === "OK") {
          alert("✅ Pago agregado correctamente."); // Mensaje de éxito
          // Cierro modal y limpio contenido
          document.getElementById("modal-formulario").style.display = "none";
          document.getElementById("contenido-modal").innerHTML = "";

          // Recargo tabla de pagos para mostrar el nuevo pago
          fetch("/postresdemama/views/admin/pagos/pagos.php")
            .then(res => res.text())
            .then(html => {
              document.getElementById("main-content").innerHTML = html;
            });
        } else {
          alert("❌ Error al agregar pago: " + response); // Muestro error
        }
      })
      .catch(err => {
        console.error("Error:", err);
        alert("❌ Error en la solicitud.");
      });
  }
});

  
// Función para cargar contenido de una categoría desde un archivo dado
function cargarCategoria(archivo, boton = null) {
  // Uso fetch para pedir el contenido del archivo
  fetch(archivo)
    .then(response => {
      // Verifico que la respuesta sea correcta (status 200-299)
      if (!response.ok) throw new Error('Error al cargar la categoría.');
      return response.text(); // Extraigo el contenido como texto (HTML)
    })
    .then(data => {
      // Inserto el contenido recibido dentro del contenedor de productos
      document.getElementById('contenedor-productos').innerHTML = data;

      // Si se pasó un botón (para saber cuál categoría está activa)
      if (boton) {
        // Quito la clase 'activo' de todos los botones de categoría
        const botones = document.querySelectorAll('.categorias button');
        botones.forEach(b => b.classList.remove('activo'));

        // Le asigno la clase 'activo' solo al botón que disparó la carga
        boton.classList.add('activo');
      }
    })
    .catch(error => {
      // Si hubo algún error en la petición o al cargar
      console.error('Error:', error);

      // Muestro mensaje amigable en el contenedor de productos
      document.getElementById('contenedor-productos').innerHTML = '<p>No se pudo cargar el contenido.</p>';
    });
}

// Delegación de evento usando jQuery para detectar clicks en botones de categorías
$(document).on('click', '.categorias button', function() {
  // Obtengo la URL desde el atributo data-url del botón
  const url = this.getAttribute('data-url');

  // Si existe esa URL, llamo a cargarCategoria para actualizar productos
  if (url) {
    cargarCategoria(url, this); // Paso el botón para actualizar estilos
  } else {
    // Aviso en consola si el botón no tiene URL para cargar categoría
    console.warn('Botón sin data-url para cargar categoría.');
  }
});

// Función para cargar contenido principal en el div #main-content (ej. dashboard o módulos)
function cargarContenido(url) {
  // Uso jQuery .load para cargar el contenido del URL dentro de #main-content
  $('#main-content').load(url, function(response, status, xhr) {
    // Si hubo error en la carga
    if (status === "error") {
      // Muestro mensaje de error y lo registro en consola
      $('#main-content').html('<p>Error al cargar el contenido.</p>');
      console.error(xhr.statusText);
      return;
    }

    // Si la página cargada es el dashboard
    if (url.includes('/postresdemama/views/productos/dashboard.php')) {
      // Cargo la categoría por defecto (ej. promociones)
      cargarCategoriaPorDefecto();
    }
  });
}

// Función para cargar la categoría "Promociones" (o la primera categoría) por defecto
function cargarCategoriaPorDefecto() {
  // Selecciono el primer botón dentro del contenedor de categorías
  const btnPorDefecto = document.querySelector('.categorias button');

  // Si existe ese botón
  if (btnPorDefecto) {
    // Cargo su contenido y lo marco como activo
    cargarCategoria(btnPorDefecto.getAttribute('data-url'), btnPorDefecto);
  }
}

// Cuando el documento termine de cargar (incluyendo después de cargas AJAX)
document.addEventListener('DOMContentLoaded', () => {
  // Solo cargo la categoría por defecto si estamos en la página dashboard.php
  if (window.location.href.includes('/postresdemama/views/productos/dashboard.php')) {
    cargarCategoriaPorDefecto();
  }
});


// FUNCION PARA ELIMINAR USUARIO
function eliminarUsuario(id) {
  // Pregunto al usuario si está seguro de eliminar el usuario
  const confirmar = confirm("¿Estás seguro de que deseas eliminar este usuario?");
  if (!confirmar) return; // Si cancela, salgo sin hacer nada

  // Hago una petición fetch para llamar al script que elimina el usuario
  fetch(`/postresdemama/controllers/usuarios/eliminar_usuario.php?id=${id}`)
    .then(res => res.text()) // Espero la respuesta como texto
    .then(response => {
      alert(response); // Muestro el mensaje recibido (éxito o error)

      // Luego recargo la tabla de usuarios para mostrar los cambios
      fetch("/postresdemama/views/admin/usuarios/usuarios.php")
        .then(res => res.text())
        .then(html => {
          document.getElementById("main-content").innerHTML = html;
        });
    })
    .catch(err => {
      // Si hubo error con la petición fetch
      console.error("Error al eliminar usuario:", err);
      alert("❌ No se pudo eliminar el usuario.");
    });
}

// FUNCION PARA ELIMINAR PRODUCTO (misma lógica que eliminarUsuario)
function eliminarProducto(id) {
  const confirmar = confirm("¿Estás seguro de que deseas eliminar este producto?");
  if (!confirmar) return;

  fetch(`/postresdemama/controllers/productos/eliminar_producto.php?id=${id}`)
    .then(res => res.text())
    .then(response => {
      alert(response);

      // Recargo la tabla de productos para reflejar el cambio
      fetch("/postresdemama/views/admin/productos/productos.php")
        .then(res => res.text())
        .then(html => {
          document.getElementById("main-content").innerHTML = html;
        });
    })
    .catch(err => {
      console.error("Error al eliminar producto:", err);
      alert("❌ No se pudo eliminar el producto.");
    });
}

// FUNCION PARA ELIMINAR VENTA (igual que las anteriores)
function eliminarVenta(id) {
  const confirmar = confirm("¿Estás seguro de que deseas eliminar esta venta?");
  if (!confirmar) return;

  fetch(`/postresdemama/controllers/ventas/eliminar_venta.php?id=${id}`)
    .then(res => res.text())
    .then(response => {
      alert(response);

      // Recargo la tabla de ventas tras eliminar
      fetch("/postresdemama/views/admin/ventas/ventas.php")
        .then(res => res.text())
        .then(html => {
          document.getElementById("main-content").innerHTML = html;
        });
    })
    .catch(err => {
      console.error("Error al eliminar venta:", err);
      alert("❌ No se pudo eliminar la venta.");
    });
}

// FUNCION PARA ELIMINAR PEDIDO
function eliminarPedido(id) {
  // Confirmación antes de continuar
  if (confirm("¿Estás seguro de que deseas eliminar este pedido?")) {
    // Llamo al script para eliminar el pedido
    fetch("controllers/pedidos/eliminar_pedido.php?id=" + id)
      .then(res => res.text())
      .then(response => {
        if (response.trim() === "OK") {
          // Si todo salió bien, recargo la tabla de pedidos
          fetch("/postresdemama/views/admin/pedidos/pedidos.php")
            .then(res => res.text())
            .then(html => {
              document.getElementById("main-content").innerHTML = html;
            });
        } else {
          // Si hubo un error, aviso al usuario
          alert("❌ Error al eliminar el pedido: " + response);
        }
      })
      .catch(err => {
        console.error("Error al eliminar:", err);
        alert("❌ No se pudo eliminar el pedido.");
      });
  }
}

// FUNCION PARA ELIMINAR DOMICILIO
function eliminarDomicilio(id) {
  // Confirmación para eliminar domicilio
  if (!confirm("¿Estás seguro de eliminar este domicilio?")) return;

  // Llamo al script que elimina el domicilio
  fetch("controllers/domicilios/eliminar_domicilio.php?id=" + id)
    .then(res => res.text())
    .then(response => {
      if (response.trim() === "OK") {
        alert("✅ Domicilio eliminado correctamente.");

        // Recargo la tabla de domicilios para reflejar el cambio
        fetch("/postresdemama/views/admin/domicilios/domicilios.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      } else {
        alert("❌ Error: " + response);
      }
    })
    .catch(err => {
      console.error("Error:", err);
      alert("❌ Ocurrió un error al eliminar.");
    });
}

// FUNCION PARA ELIMINAR PAGO
function eliminarPago(id) {
  if (!confirm("¿Estás seguro de eliminar este pago?")) return;

  fetch("controllers/pagos/eliminar_pago.php?id=" + id)
    .then(res => res.text())
    .then(response => {
      if (response.trim() === "OK") {
        alert("✅ Pago eliminado correctamente.");

        // Recargo la tabla de pagos en el panel admin
        fetch("/postresdemama/views/admin/pagos/pagos.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      } else {
        alert("❌ Error: " + response);
      }
    })
    .catch(err => {
      console.error("Error:", err);
      alert("❌ Ocurrió un error al eliminar el pago.");
    });
}
// FUNCION PARA ELIMINAR PAGO
function eliminarPago(id) {
  if (!confirm("¿Estás seguro de eliminar este pago?")) return;

  fetch("controllers/pagos/eliminar_pago.php?id=" + id)
    .then(res => res.text())
    .then(response => {
      if (response.trim() === "OK") {
        alert("✅ Pago eliminado correctamente.");

        // Recargo la tabla de pagos en el panel admin
        fetch("/postresdemama/views/admin/pagos/pagos.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      } else {
        alert("❌ Error: " + response);
      }
    })
    .catch(err => {
      console.error("Error:", err);
      alert("❌ Ocurrió un error al eliminar el pago.");
    });
}
// FUNCION PARA ELIMINAR PAGO
function eliminarPago(id) {
  if (!confirm("¿Estás seguro de eliminar este pago?")) return;

  fetch("controllers/pagos/eliminar_pago.php?id=" + id)
    .then(res => res.text())
    .then(response => {
      if (response.trim() === "OK") {
        alert("✅ Pago eliminado correctamente.");

        // Recargo la tabla de pagos en el panel admin
        fetch("/postresdemama/views/admin/pagos/pagos.php")
          .then(res => res.text())
          .then(html => {
            document.getElementById("main-content").innerHTML = html;
          });
      } else {
        alert("❌ Error: " + response);
      }
    })
    .catch(err => {
      console.error("Error:", err);
      alert("❌ Ocurrió un error al eliminar el pago.");
    });
}


// MOSTRAR MENSAJE DE REGISTRO EXITOSO
document.addEventListener("DOMContentLoaded", () => {
  // Espera que todo el DOM esté cargado para evitar errores al acceder a elementos
  const formRegistro = document.getElementById("formRegistro");

  // Solo si el formulario de registro existe en la página
  if (formRegistro) {
    // Escucho el evento submit del formulario
    formRegistro.addEventListener("submit", function (e) {
      e.preventDefault(); // Evito que el formulario se envíe de forma tradicional

      // Envío los datos del formulario con fetch hacia el controlador PHP que procesa el registro
      fetch("/postresdemama/controllers/usuario/registerController.php", {
        method: "POST",
        body: new FormData(formRegistro) // FormData extrae todos los datos del formulario automáticamente
      })
      .then(response => response.json()) // Espero respuesta en formato JSON
      .then(data => {
        if (data.success) {
          // Si la respuesta indica éxito, muestro un mensaje bonito con SweetAlert (Swal)
          Swal.fire({
            title: "¡Éxito!",
            text: data.mensaje,
            icon: "success",
            confirmButtonText: "Aceptar"
          }).then(() => {
            // Cuando el usuario haga clic en "Aceptar", cargo el formulario de login en la página
            cargarContenido("/postresdemama/views/auth/loginForm.php");
          });
        } else {
          // Si hubo error en el registro, muestro mensaje de error también con SweetAlert
          Swal.fire({
            title: "Error",
            text: data.mensaje,
            icon: "error",
            confirmButtonText: "Cerrar"
          });
        }
      })
      .catch(error => {
        // Si la petición fetch falla (problemas de conexión, etc), muestro un mensaje de error genérico
        Swal.fire({
          title: "Error",
          text: "No se pudo procesar la petición.",
          icon: "error",
          confirmButtonText: "Cerrar"
        });
        console.error("Error:", error);
      });
    });
  }
});



// FUNCION PARA CARGAR EL CONTENIDO 
function cargarContenido(ruta) {
  // Hace una petición fetch para obtener el contenido HTML de la ruta indicada
  fetch(ruta)
    .then(response => response.text()) // Convierte la respuesta en texto (HTML)
    .then(html => {
      // Inserta ese HTML dentro del elemento con id "main-content"
      document.getElementById("main-content").innerHTML = html;
    })
    .catch(error => console.error("Error al cargar contenido:", error)); // Si falla la petición, muestra error en consola
}

// Cuando se envía el formulario de registro
$(document).on("submit", "#formRegistro", function(e) {
  e.preventDefault(); // Evita que el formulario se envíe de manera tradicional (recargando la página)

  // Envío la información del formulario usando AJAX de jQuery
  $.ajax({
    url: '/postresdemama/controllers/usuario/registerController.php', // Archivo PHP que procesa el registro
    type: 'POST',                       // Método POST para enviar datos
    data: $(this).serialize(),         // Serializa los datos del formulario en formato URL-encoded
    dataType: 'json',                  // Espera una respuesta en formato JSON
    success: function(response) {
      console.log("Respuesta del servidor:", response); // Muestra la respuesta en consola para depurar
      
      if (response.success) {
        // Si el registro fue exitoso, muestro un mensaje bonito con SweetAlert
        Swal.fire({
          title: '¡Éxito!',
          text: response.mensaje,
          icon: 'success',
          confirmButtonText: 'Aceptar'
        }).then(() => {
          // Cuando el usuario hace clic en "Aceptar", carga el formulario de login en main-content
          cargarContenido('/postresdemama/views/auth/loginForm.php');
        });
      } else {
        // Si hubo error en el registro, muestro un mensaje de error con SweetAlert
        Swal.fire({
          title: 'Error',
          text: response.mensaje,
          icon: 'error',
          confirmButtonText: 'Cerrar'
        });
      }
    },
    error: function(xhr, status, error) {
      // Si falla la petición AJAX (problemas de red, servidor, etc), muestro mensaje de error
      console.error("Error en AJAX:", status, error, xhr.responseText); // Muestra el error en consola para depurar
      Swal.fire({
        title: 'Error',
        text: 'Hubo un problema con la petición.',
        icon: 'error',
        confirmButtonText: 'Cerrar'
      });
    }
  });
});


// Cuando se envía el formulario con id "formLogin"
$(document).on("submit", "#formLogin", function(e) {
  e.preventDefault(); // Evita que el formulario se envíe de forma tradicional (recargar página)

  // Envío los datos del formulario usando AJAX con jQuery
  $.ajax({
    url: '/postresdemama/controllers/usuario/loginController.php', // Archivo PHP que procesa el login
    type: 'POST',                    // Método POST para enviar datos
    data: $(this).serialize(),      // Serializa los datos del formulario (email, password, etc)
    dataType: 'json',               // Espera respuesta en formato JSON
    success: function(response) {
      console.log("Respuesta del servidor:", response); // Para depurar, muestro la respuesta en consola
      
      if (response.success) {
        // Si login es exitoso:

        // Recargo la sección del header para actualizar la vista según la sesión iniciada
        $('#header-contenedor').load('/postresdemama/views/layout/header.php');

        // Cargo el contenido principal correspondiente al rol o página indicada en 'response.redirect'
        cargarContenido(response.redirect);
      } else {
        // Si el login falla, muestro una alerta de error con SweetAlert
        Swal.fire({
          title: 'Error',
          text: response.mensaje, // Mensaje de error enviado desde el servidor
          icon: 'error',
          confirmButtonText: 'Cerrar'
        });
      }
    },
    error: function(xhr, status, error) {
      // Si falla la petición AJAX (problema de red o servidor), muestro alerta de error
      console.error("Error en AJAX:", status, error, xhr.responseText);
      Swal.fire({
        title: 'Error',
        text: 'Hubo un problema con la petición.',
        icon: 'error',
        confirmButtonText: 'Cerrar'
      });
    }
  });
});
 


// Delegación global de eventos para manejar clics en todo el documento
document.addEventListener("click", function (e) {
  
  // --- 1) Manejar clic en el botón "Ocasión" para mostrar/ocultar el menú ---
  const btnOcasion = e.target.closest("#btn-ocasion"); // Buscar si el clic fue en el botón "Ocasión" o dentro de él
  const menuOcasion = document.getElementById("menu-ocasion"); // Obtener el menú que se debe mostrar u ocultar

  if (btnOcasion && menuOcasion) {
    e.preventDefault();    // Evitar acción por defecto (por ejemplo, si es un enlace)
    e.stopPropagation();   // Detener que el evento burbujee y cause otros manejadores
    menuOcasion.classList.toggle("show"); // Alternar clase 'show' para mostrar u ocultar menú
    // Actualizar atributo aria-expanded para accesibilidad (indicar si el menú está abierto o cerrado)
    btnOcasion.setAttribute(
      "aria-expanded",
      menuOcasion.classList.contains("show") ? "true" : "false"
    );
    return; // Salir porque ya manejamos el clic
  }

  // --- Cerrar menú "Ocasión" si se hace clic fuera de él ---
  if (menuOcasion && menuOcasion.classList.contains("show")) { // Si el menú está abierto
    // Si el clic NO fue dentro del menú ni en el botón para abrirlo
    if (!menuOcasion.contains(e.target) && !e.target.closest("#btn-ocasion")) {
      menuOcasion.classList.remove("show"); // Ocultar menú
      const toggle = document.getElementById("btn-ocasion"); // Obtener botón para actualizar aria-expanded
      if (toggle) toggle.setAttribute("aria-expanded", "false");
    }
  }

  // --- 2) Abrir modal de producto cuando se hace clic en botón de clase "btn-pedir" ---
  const btnPedir = e.target.closest(".btn-pedir"); // Buscar botón de pedir producto

  if (btnPedir) {
    e.preventDefault(); // Evitar comportamiento por defecto

    // Obtener precio y convertirlo a número decimal
    const precio = parseFloat(btnPedir.dataset.precio);

    // Rellenar los datos del modal con la información del producto que viene en atributos data-*
    document.getElementById("modal-nombre").textContent = btnPedir.dataset.nombre;
    document.getElementById("modal-descripcion").textContent = btnPedir.dataset.descripcion;
    document.getElementById("modal-imagen").src = btnPedir.dataset.imagen;

    // Mostrar precio unitario formateado y guardarlo en atributo data para calcular total después
    const precioElem = document.getElementById("modal-precio");
    precioElem.textContent = "💲 " + precio.toFixed(2);
    precioElem.dataset.precioUnitario = precio;

    // Inicializar cantidad en 1
    const cantidadInput = document.getElementById("modal-cantidad");
    cantidadInput.value = 1;

    // Mostrar total inicial igual al precio unitario (cantidad 1)
    document.getElementById("modal-total").textContent = "💲 " + precio.toFixed(2);

    // Asignar el id del producto al botón "Agregar al carrito" para identificarlo luego
    document.getElementById("btn-agregar-carrito").setAttribute("data-id", btnPedir.dataset.id);

    // Finalmente, mostrar el modal cambiando su display a 'flex'
    document.getElementById("modal-producto").style.display = "flex";
    return; // Salir porque ya manejamos el clic
  }

  // --- 3) Cerrar el modal de producto ---
  // Si el clic fue en el botón para cerrar modal o en el fondo del modal (para cerrar al clic fuera)
  if (e.target.closest(".cerrar-modal-producto") || e.target.id === "modal-producto") {
    document.getElementById("modal-producto").style.display = "none"; // Ocultar modal
    return; // Salir
  }

});



// --- Escuchar cambios en el input de cantidad dentro del modal ---
document.addEventListener("input", function (e) {
  // Verificar que el cambio ocurrió en el campo con id "modal-cantidad"
  if (e.target.id === "modal-cantidad") {
    // Obtener la cantidad actual ingresada, convertirla a entero; si no es válida, usar 1 por defecto
    const cantidad = parseInt(e.target.value) || 1;

    // Obtener el precio unitario guardado en dataset del elemento que muestra el precio
    const precioUnitario = parseFloat(document.getElementById("modal-precio").dataset.precioUnitario);

    // Calcular el total multiplicando cantidad por precio unitario
    const total = cantidad * precioUnitario;

    // Actualizar el texto del elemento que muestra el total, con formato monetario y símbolo de dólar
    document.getElementById("modal-total").textContent = "💲 " + total.toFixed(2);
  }
});


// Asegurarse de que carrito sea un array
if (!Array.isArray(carrito)) carrito = [];

// Paso 1: Proceder al pago → mensaje inicial
$(document).on("click", "#btnProcederPago", function(){
    if(carrito.length === 0){
        Swal.fire("⚠️ Carrito vacío", "No hay productos en tu carrito", "warning");
        return;
    }

    $("#mainContent").html(`
      <div class="mensaje-pago">
        <h2>Pago contra entrega</h2>
        <p>Actualmente solo manejamos <b>pago contra entrega</b>.<br>El repartidor cobrará al momento de la entrega.</p>
        <button id="btnContinuar" class="btn-principal">Continuar</button>
        <button id="btnCancelar" class="btn-principal" style="background:#ccc;color:#000;">Cancelar</button>
      </div>
    `);
});

// Cancelar → volver al carrito
$(document).on("click", "#btnCancelar", function(){
    location.reload();
});

// Paso 2: Formulario de datos
$(document).on("click", "#btnContinuar", function(){
    $("#mainContent").html(`
      <h3>Datos de envío</h3>
      <form id="pedidoForm" class="form-pedido">
        <label>Nombre completo:</label>
        <input type="text" name="nombreCliente" required>

        <label>Dirección:</label>
        <input type="text" name="direccionCliente" required>

        <label>Teléfono:</label>
        <input type="text" name="telefonoCliente" required>

        <label>Método de pago:</label>
        <select name="id_metodo_pago" required>
          <option value="">Seleccione...</option>
          <option value="1">Efectivo</option>
          <option value="2">Nequi</option>
          <option value="3">Daviplata</option>
          <option value="4">Tarjeta</option>
        </select>

        <label>Indicaciones adicionales:</label>
        <textarea name="observaciones" rows="3" placeholder="Ej: Dejar el paquete en la puerta"></textarea>

        <button type="button" id="btnRevisarPedido" class="btn-principal">Revisar pedido</button>
      </form>
    `);
});

// Paso 3: Resumen antes de enviar
$(document).on("click", "#btnRevisarPedido", function(){
    let form = $("#pedidoForm");
    let nombre = form.find("input[name='nombreCliente']").val();
    let direccion = form.find("input[name='direccionCliente']").val();
    let telefono = form.find("input[name='telefonoCliente']").val();
    let metodo = form.find("select[name='id_metodo_pago'] option:selected").text();
    let observaciones = form.find("textarea[name='observaciones']").val();

    let productosHtml = '';
    let total = 0;
    carrito.forEach(p => {
        let subtotal = p.precio * p.cantidad;
        total += subtotal;
        productosHtml += `<tr>
                            <td>${p.nombre}</td>
                            <td>${p.cantidad}</td>
                            <td>$${subtotal.toLocaleString()}</td>
                          </tr>`;
    });

    $("#mainContent").html(`
      <h3>Resumen de tu pedido</h3>
      <p><b>Nombre:</b> ${nombre}</p>
      <p><b>Dirección:</b> ${direccion}</p>
      <p><b>Teléfono:</b> ${telefono}</p>
      <p><b>Método de pago:</b> ${metodo}</p>
      <table border="1" cellspacing="0" cellpadding="5" style="width:100%; margin-bottom:15px;">
        <thead>
          <tr><th>Producto</th><th>Cantidad</th><th>Subtotal</th></tr>
        </thead>
        <tbody>${productosHtml}</tbody>
        <tfoot>
          <tr>
            <td colspan="2" style="text-align:right"><b>Total:</b></td>
            <td>$${total.toLocaleString()}</td>
          </tr>
        </tfoot>
      </table>
      ${observaciones ? `<p><b>Observaciones:</b> ${observaciones}</p>` : ''}

      <button id="btnConfirmarPedido" class="btn-principal">Confirmar pedido</button>
      <button id="btnEditarPedido" class="btn-principal" style="background:#ccc;color:#000;">Editar</button>
    `);

    $("#mainContent").data("pedido", {
        nombre, direccion, telefono, metodo, observaciones
    });
});

// Paso 4: Editar → volver al formulario
$(document).on("click", "#btnEditarPedido", function(){
    $("#btnContinuar").click();
});

// Paso 5: Confirmar pedido → AJAX
$(document).on("click", "#btnConfirmarPedido", function(){
    let datos = $("#mainContent").data("pedido");
    let id_metodo_pago = $("select[name='id_metodo_pago']").val();
    let observaciones = datos.observaciones || '';

    if(!id_metodo_pago){
        Swal.fire("⚠️ Seleccione método de pago", "Debes elegir un método de pago", "warning");
        return;
    }

    $.ajax({
        url: "controllers/pedidos/guardarPedido.php",
        type: "POST",
        data: { id_metodo_pago, observaciones },
        dataType: "json",
        success: function(res){
            if(res.success){
                Swal.fire("✅ Pedido registrado", "Tu pedido quedó en estado pendiente de pago", "success");

                // Generar factura HTML final
                let productosHtml = '';
                let total = 0;
                carrito.forEach(p => {
                    let subtotal = p.precio * p.cantidad;
                    total += subtotal;
                    productosHtml += `<tr>
                                        <td>${p.nombre}</td>
                                        <td>${p.cantidad}</td>
                                        <td>$${subtotal.toLocaleString()}</td>
                                      </tr>`;
                });

                $("#mainContent").html(`
                    <h3>Factura de tu pedido</h3>
                    <p><b>Nombre:</b> ${datos.nombre}</p>
                    <p><b>Dirección:</b> ${datos.direccion}</p>
                    <p><b>Teléfono:</b> ${datos.telefono}</p>
                    <p><b>Método de pago:</b> ${datos.metodo}</p>
                    <table border="1" cellspacing="0" cellpadding="5" style="width:100%; margin-bottom:15px;">
                        <thead>
                            <tr><th>Producto</th><th>Cantidad</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody>${productosHtml}</tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2" style="text-align:right"><b>Total:</b></td>
                                <td>$${total.toLocaleString()}</td>
                            </tr>
                        </tfoot>
                    </table>
                    ${observaciones ? `<p><b>Observaciones:</b> ${observaciones}</p>` : ''}
                    <button id="btnImprimirFactura" class="btn-principal">🖨️ Imprimir factura</button>
                    <button id="btnVolverInicio" class="btn-principal" style="background:#ccc;color:#000;">Volver al inicio</button>
                `);

                // Vaciar carrito local
                carrito = [];
            } else {
                Swal.fire("❌ Error", res.mensaje, "error");
            }
        },
        error: function(){
            Swal.fire("⚠️ Error", "No se pudo conectar con el servidor", "error");
        }
    });
});

// Imprimir factura
$(document).on("click", "#btnImprimirFactura", function(){
    let contenido = document.getElementById("mainContent").innerHTML;
    let ventana = window.open('', '', 'height=600,width=800');
    ventana.document.write('<html><head><title>Factura</title></head><body>');
    ventana.document.write(contenido);
    ventana.document.write('</body></html>');
    ventana.document.close();
    ventana.print();
});

// Volver al inicio
$(document).on("click", "#btnVolverInicio", function(){
    location.reload();
});





