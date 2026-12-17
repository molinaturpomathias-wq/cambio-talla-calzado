<?php
$iconos=[
 'salir'=>'M10 4H4v16h6M9 12h12m-5-5 5 5-5 5',
 'buscar'=>'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0Zm-2 5 6 6',
 'tienda'=>'M4 10v11h16V10M2 9l2-6h16l2 6q-2 5-5 1-2 4-5 0-3 4-5 0-3 4-5-1ZM9 21v-6h6v6',
 'fecha'=>'M3 6h18v15H3zM7 3v5m10-5v5M3 11h18',
 'caja'=>'M3 7l9-5 9 5v10l-9 5-9-5zM3 7l9 5 9-5M12 12v10M8 4.5l9 5',
 'lista'=>'M8 5H4v16h16V5h-4M8 3h8v4H8zM8 12h8m-8 4h5',
 'ok'=>'M4 12l5 5L20 6',
 'ojo'=>'M2 12Q12-3 22 12 12 27 2 12Zm13 0a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
 'flecha'=>'M3 12h18m-6-6 6 6-6 6'
];
$ico=static fn($k)=>'<svg aria-hidden="true" class="icon" viewBox="0 0 24 24"><path d="'.$iconos[$k].'"/></svg>';
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pasos · Cambios de talla</title><link rel="stylesheet" href="estilo.css?v=2"><script defer src="panel.js?v=2"></script></head><body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"><defs>
<symbol id="rio" viewBox="0 0 340 155">
<g stroke-linecap="round" stroke-linejoin="round">
<path fill="var(--oscuro)" d="M32 57 19 28q-3-8 6-10l6-1 15 34m68-7 10-32q4-10 13-5l24 23-10 35z"/>
<path fill="var(--base)" d="M19 105q-2-33 14-70 5-11 17-5 43 33 81-5 11-7 25 7l65 50q19 12 60 14 35 1 42 24l-10 11-280-3z"/>
<path fill="var(--oscuro)" d="M33 35q5-11 17-5 44 33 81-5l11 16q-50 43-109-6"/>
<path fill="white" opacity=".85" d="M42 51q40 27 92-1l55 43-68 22-56-12z"/>
<path fill="var(--oscuro)" d="M20 86q45-22 73 25l-74 3zM116 109l79-38 25 11-51 34z"/>
<path fill="var(--base)" d="m76 108 45-50 11 6-32 47zm37 0 36-42 10 7-22 36z"/>
<path fill="var(--claro)" d="M134 25q10-7 22 7l72 54-32 3-66-51zM223 114q33-27 79-14l17 13-31 10zM24 67l5-14 33 17-6 11z"/>
<path stroke="#fff" stroke-width="6" d="m22 94 32-2m92-58-13 9m29 4-14 10m31 3-15 10m31 2-14 10m30 1-11 8"/>
<path fill="var(--oscuro)" d="M14 118q-3 21 9 24l123 3 32-4q104 15 144-11l5-11z"/>
<path fill="#fff" stroke="#d9dff5" stroke-width="2" d="M15 105q3-7 18-5l91 4q123 26 196 6 8-1 7 10-23 26-148 14l-32 4-124-3q-14-3-8-30"/>
<path fill="var(--claro)" d="m27 109 66 4-3 11-63-3z"/>
<path stroke="#d6dbec" stroke-width="3" d="m117 117 10 11m4-10 10 11m4-9 8 8m76-6-2 8m16-8-2 8m16-8-2 8"/>
</g></symbol></defs></svg>
<header><nav><a class="marca" href="./"><i>⇄</i>Pasos</a>
<?php if(isset($_SESSION['id'])): ?>
<form method="post" action="./"><?php campos('salir')?><b class="avatar"><?=h(strtoupper(substr($_SESSION['usuario'],0,1)))?></b>
<div class="cuenta"><?=h($_SESSION['usuario'])?><small><?=isset($aud)?($aud?'Auditoría':($enc?'Encargado':'Vendedor')):''?></small></div>
<button class="suave"><?=$ico('salir')?> Salir</button></form>
<?php else:?><span class="sub">Gestión de cambios</span><?php endif?></nav></header><main>
