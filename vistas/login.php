<?php require __DIR__.'/cabecera.php'?>
<section class="login">
<div class="portada"><small>Centro &nbsp; / &nbsp; Puerto</small><h1>Cambios de talla</h1>
<svg class="zapato" aria-hidden="true"><use href="#rio"/></svg></div>
<div class="acceso"><h2>¡Hola!</h2><p>Ingresa con tu cuenta de la tienda.</p>
<form method="post"><?php campos('entrar')?>
<label>Usuario<input name="usuario" autocomplete="username" required autofocus placeholder="Tu usuario"></label>
<label>Contraseña<input id="clave" name="clave" autocomplete="current-password" type="password" required placeholder="Tu contraseña"></label>
<button type="button" id="ver" aria-pressed="false" aria-label="Mostrar contraseña" hidden><?=$ico('ojo')?></button>
<button>Ingresar <?=$ico('flecha')?></button></form></div></section></main></body></html>
