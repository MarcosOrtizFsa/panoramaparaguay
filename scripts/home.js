(function () {
  'use strict';

  document.addEventListener('click', function (event) {
    var boton = event.target.closest('.js-noticia-accion');
    if (!boton || boton.disabled) return;

    var accion = boton.getAttribute('data-accion');
    var id = boton.getAttribute('data-id');
    var portada = boton.closest('.public-home');
    if (!portada || !/^\d+$/.test(id || '')) return;

    if (accion === 'eliminar' && !window.confirm('¿Está seguro de eliminar esta noticia?')) return;

    boton.disabled = true;
    var datos = new URLSearchParams();
    datos.set('csrf_token', portada.getAttribute('data-csrf'));
    datos.set('id_system_10', id);
    datos.set('accion', accion);

    fetch('modulos/home/php/noticia_accion.php', {
      method: 'POST',
      body: datos,
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json' }
    })
      .then(function (respuesta) {
        return respuesta.json().then(function (contenido) {
          if (!respuesta.ok || !contenido.ok) throw new Error(contenido.message || 'No se pudo completar la acción.');
        });
      })
      .then(function () {
        cargar_post('modulos/home/php/home.php', 'content_seccion', 'reset=go');
      })
      .catch(function (error) {
        window.alert(error.message);
        boton.disabled = false;
      });
  });
}());
