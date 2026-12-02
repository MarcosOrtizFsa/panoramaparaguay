(function () {
  'use strict';

  document.addEventListener('submit', function (event) {
    var formulario = event.target;
    if (!formulario || formulario.id !== 'form-login') return;

    event.preventDefault();
    var mensaje = document.getElementById('login-mensaje');
    var boton = formulario.querySelector('button[type="submit"]');
    var datos = new FormData(formulario);

    mensaje.hidden = true;
    mensaje.textContent = '';
    boton.disabled = true;
    boton.textContent = 'Ingresando…';

    fetch('modulos/login/php/app_login.php', {
      method: 'POST',
      body: datos,
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json' }
    })
      .then(function (respuesta) {
        return respuesta.json().then(function (contenido) {
          if (!respuesta.ok || !contenido.ok) throw new Error(contenido.message || 'No se pudo iniciar sesión.');
          return contenido;
        });
      })
      .then(function () {
        window.location.href = new URL('../', document.baseURI).href;
      })
      .catch(function (error) {
        mensaje.textContent = error.message;
        mensaje.hidden = false;
        boton.disabled = false;
        boton.textContent = 'Ingresar';
      });
  });
}());
