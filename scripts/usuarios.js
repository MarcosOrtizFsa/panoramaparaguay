(function () {
  'use strict';

  function cargar(vars) {
    cargar_post('modulos/usuarios/php/home.php', 'content_seccion', vars || 'reset=go');
  }

  function accion(url, datos) {
    return fetch(url, { method: 'POST', body: datos, credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (respuesta) { return respuesta.json().then(function (json) { if (!respuesta.ok || !json.ok) throw new Error(json.message || 'No se pudo completar la acción.'); return json; }); });
  }

  document.addEventListener('click', function (event) {
    var modulo = event.target.closest('.users-module');
    if (!modulo) return;
    var editar = event.target.closest('.js-usuario-editar');
    var permisos = event.target.closest('.js-usuario-permisos');
    var nuevo = event.target.closest('.js-usuario-nuevo');
    var cerrar = event.target.closest('.js-permisos-cerrar');
    var estado = event.target.closest('.js-usuario-estado');
    var eliminar = event.target.closest('.js-usuario-eliminar');

    if (editar) cargar('editar_usuario=' + encodeURIComponent(editar.dataset.id));
    else if (permisos) cargar('permisos_usuario=' + encodeURIComponent(permisos.dataset.id));
    else if (nuevo || cerrar) cargar('reset=go');
    else if (estado || eliminar) {
      var boton = estado || eliminar;
      var tipo = estado ? 'estado' : 'eliminar';
      if (tipo === 'eliminar' && !window.confirm('¿Está seguro de eliminar este usuario y sus permisos?')) return;
      var datos = new URLSearchParams({ csrf_token: modulo.dataset.csrf, id_system_03: boton.dataset.id, accion: tipo });
      boton.disabled = true;
      accion('modulos/usuarios/php/accion.php', datos).then(function () { cargar(); }).catch(function (error) { window.alert(error.message); boton.disabled = false; });
    }
  });

  document.addEventListener('submit', function (event) {
    var formulario = event.target;
    if (formulario.id !== 'form-usuario' && formulario.id !== 'form-usuario-permisos') return;
    event.preventDefault();
    var boton = formulario.querySelector('button[type="submit"]'); boton.disabled = true;
    var url = formulario.id === 'form-usuario' ? 'modulos/usuarios/php/guardar.php' : 'modulos/usuarios/php/guardar_permisos.php';
    accion(url, new FormData(formulario)).then(function () { cargar(); }).catch(function (error) { window.alert(error.message); boton.disabled = false; });
  });
}());
