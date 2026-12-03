(function () {
  'use strict';

  function mensaje(formulario, texto, error) {
    var nodo = formulario.querySelector('.note-admin-message');
    if (!nodo) return;
    nodo.textContent = texto;
    nodo.classList.toggle('is-error', Boolean(error));
  }

  function recargarNota(portada) {
    cargar_post('modulos/home/php/leer.php', 'content_seccion', 'reset=go&id_system_10=' + encodeURIComponent(portada.getAttribute('data-note-id')));
  }

  function enviarFormulario(formulario, url, portada) {
    var boton = formulario.querySelector('button[type="submit"]');
    boton.disabled = true;
    mensaje(formulario, 'Guardando…', false);
    fetch(url, { method: 'POST', body: new FormData(formulario), credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (respuesta) {
        return respuesta.json().then(function (contenido) {
          if (!respuesta.ok || !contenido.ok) throw new Error(contenido.message || 'No se pudo guardar.');
          return contenido;
        });
      })
      .then(function (contenido) {
        mensaje(formulario, contenido.message, false);
        recargarNota(portada);
      })
      .catch(function (error) {
        mensaje(formulario, error.message, true);
        boton.disabled = false;
      });
  }

  document.addEventListener('submit', function (event) {
    var formulario = event.target;
    var portada = formulario.closest('.note-page');
    if (!portada) return;

    if (formulario.id === 'form-noticia-editar') {
      event.preventDefault();
      enviarFormulario(formulario, 'modulos/home/php/noticia_guardar.php', portada);
    } else if (formulario.id === 'form-noticia-video') {
      event.preventDefault();
      enviarFormulario(formulario, 'modulos/home/php/noticia_video.php', portada);
    } else if (formulario.id === 'form-noticia-archivo') {
      event.preventDefault();
      var boton = formulario.querySelector('button[type="submit"]');
      boton.disabled = true;
      mensaje(formulario, 'Subiendo…', false);
      var url = 'php/up_doc.php?id_system_10=' + encodeURIComponent(portada.getAttribute('data-note-id')) + '&system_09_album=Noticia';
      fetch(url, { method: 'POST', body: new FormData(formulario), credentials: 'same-origin' })
        .then(function (respuesta) { return respuesta.text().then(function (texto) { if (!respuesta.ok) throw new Error(texto); return texto; }); })
        .then(function () { recargarNota(portada); })
        .catch(function (error) { mensaje(formulario, error.message, true); boton.disabled = false; });
    }
  });

  document.addEventListener('change', function (event) {
    if (event.target.id !== 'noticia-modo') return;
    var modo = event.target.value;
    event.target.setAttribute('data-filtered-mode', modo);
    var seccion = document.getElementById('noticia-seccion');
    if (!seccion) return;
    var primera = null;
    Array.prototype.forEach.call(seccion.options, function (opcion) {
      var visible = opcion.getAttribute('data-modo') === modo;
      opcion.hidden = !visible;
      opcion.disabled = !visible;
      if (visible && primera === null) primera = opcion;
    });
    if (!seccion.selectedOptions.length || seccion.selectedOptions[0].disabled) {
      seccion.value = primera ? primera.value : '';
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
    var modo = document.getElementById('noticia-modo');
    if (modo) modo.dispatchEvent(new Event('change', { bubbles: true }));
  });

  var contenedor = document.getElementById('content_seccion');
  if (contenedor && window.MutationObserver) {
    new MutationObserver(function () {
      var modo = document.getElementById('noticia-modo');
      if (modo && modo.getAttribute('data-filtered-mode') !== modo.value) {
        modo.dispatchEvent(new Event('change', { bubbles: true }));
      }
    }).observe(contenedor, { childList: true, subtree: true });
  }
}());
