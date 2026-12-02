(function () {
  'use strict';
  var fecha = document.getElementById('site-date');
  if (fecha) fecha.textContent = new Intl.DateTimeFormat('es-PY', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(new Date());

  var boton = document.querySelector('.site-menu-toggle');
  var menu = document.getElementById('site-menu');
  if (boton && menu) boton.addEventListener('click', function () {
    var abierto = boton.getAttribute('aria-expanded') === 'true';
    boton.setAttribute('aria-expanded', abierto ? 'false' : 'true');
    menu.classList.toggle('is-open', !abierto);
  });
}());
