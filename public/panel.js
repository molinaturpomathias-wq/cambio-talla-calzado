const ojo = document.querySelector('#ver');
if (ojo) {
  ojo.hidden = false;
  ojo.onclick = () => {
    const campo = document.querySelector('#clave');
    const mostrar = campo.type === 'password';
    campo.type = mostrar ? 'text' : 'password';
    ojo.setAttribute('aria-pressed', String(mostrar));
    ojo.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
  };
}
const filtro = document.querySelector('#filtro');
if (filtro) {
  filtro.onchange = () => {
    let visibles = 0;
    for (const tarjeta of document.querySelectorAll('[data-estado]')) {
      tarjeta.hidden = filtro.value !== '' && tarjeta.dataset.estado !== filtro.value;
      if (!tarjeta.hidden) visibles++;
    }
    document.querySelector('#numero').textContent = visibles;
    document.querySelector('#vacio').hidden = visibles > 0;
  };
  filtro.onchange();
}
