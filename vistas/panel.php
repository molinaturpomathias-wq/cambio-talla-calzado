<?php
require __DIR__.'/cabecera.php';
$dia=static fn($d)=>date('d/m/Y',strtotime($d));
$sedes=implode(' y ',array_column(array_merge($enc,$ventas,$aud),'nombre'));
?>
<div class="meta"><span><?=$ico('tienda')?> <?=h($sedes)?></span><span><?=$ico('fecha')?> <?=$dia($s->hoy)?></span></div>
<?php if(in_array(2,array_column($enc,"id"))):?><div style="margin-bottom:12px"><a href="diciembre.php">Probar plazo de diciembre →</a></div><?php endif?>
<div class="portada">
<h1><?=$aud?'Resumen de cambios':'Cambios de talla'?></h1>
<p><?=$s->ampliar?'20 días para compras de diciembre y 15 para las demás.':'Plazo de cambio de 15 días calendario.'?></p>
<?php if(!$aud):?>
<form role="search"><?=$ico('buscar')?><input aria-label="Comprobante de cualquier tienda" name="codigo" placeholder="Comprobante, ej. V-40" value="<?=h($codigo)?>" required><button>Buscar compra</button></form>
<?php endif?>
<svg class="zapato" aria-hidden="true"><use href="#rio"/></svg></div>
<?php if(isset($_SESSION['aviso'])){echo '<aside>'.h($_SESSION['aviso']).'</aside>';unset($_SESSION['aviso']);}?>
<?php if($aud):?>
<section><form><label>Tienda receptora<select name="tienda"><option value="0">Todas las asignadas</option>
<?php foreach($aud as $a):?><option value="<?=$a['id']?>" <?=$a['id']==$tienda?'selected':''?>><?=h($a['nombre'])?></option><?php endforeach?>
</select></label><label>Fecha de confirmación<input type="date" name="fecha" value="<?=h($fecha)?>"></label><button>Filtrar</button>
<a href="?<?=h(http_build_query(compact('tienda','fecha')+['csv'=>1]))?>">Descargar CSV ↓</a></form>
<?php (new Tienda\ReporteVista)->render($filas)?>
<p>El destino refleja el estado actual de cada devolución. Deja la fecha vacía para consultar todos los días.</p></section>
<?php else:?>
<?php if($codigo!==''):?><section>
<?php if($codigo && !$lineas) echo '<p>No se encontró el comprobante.</p>';
foreach($lineas as $l):?>
<h2><?=h("$l[comprobante] · $l[nombre] · $l[fecha]")?></h2>
<?=h("$l[modelo] $l[color] · Talla $l[talla] · Vendidos $l[vendida] · Cambios previos $l[cambiada] · Saldo ".($l['vendida']-$l['cambiada']))?>
<?php if($ventas):?><form method="post" action="./"><?php campos('solicitar',$l['id'])?>
<input type="hidden" name="token" value="<?=bin2hex(random_bytes(16))?>">
<label>Recibe<select name="tienda"><?php foreach($ventas as $v):?><option value="<?=$v['id']?>"><?=h($v['nombre'])?></option><?php endforeach?></select></label>
<label>Nueva talla<input type="number" name="talla" min="1" max="60" required></label>
<label>Estado físico<select name="fisico"><option>Sin uso</option><option>Usado</option></select></label><button>Registrar solicitud</button></form>
<?php endif;endforeach?></section><?php endif?>
<?php foreach($enc as $t):$stock[$t['id']]=$s->inventario($t['id']);?>
<h2><?=$ico('caja')?> Stock disponible <small><?=h($t['nombre'])?></small></h2><div class="grid">
<?php foreach($stock[$t['id']] as $v): $n=(int)$v['cantidad'];?>
<article><div class="fila"><b>Talla <?=$v['talla']?></b><svg class="mini <?=$v['color']==='Negro'?'negro':''?>" aria-hidden="true"><use href="#rio"/></svg></div>
<p><?=h("$v[modelo] · $v[color]")?></p>
<div class="fila"><strong><?=$n?></strong><span class="chip <?=$n===0?'rojo':($n===1?'ambar':'verde')?>"><?=$n===0?'Agotado':($n===1?'Último par':'En stock')?></span></div></article>
<?php endforeach?></div>
<?php endforeach?>
<div class="fila titulo"><h2><?=$ico('lista')?> Solicitudes <small id="numero"><?=count($lista)?></small></h2>
<select id="filtro" aria-label="Filtrar solicitudes por estado"><option value="">Todos los estados</option>
<?php foreach(['Pendiente','En revisión','Disponible','Merma'] as $estado):?><option><?=h($estado)?></option><?php endforeach?></select></div>
<section id="vacio" <?=count($lista)?'hidden':''?>>No hay solicitudes para mostrar.</section>
<?php foreach($lista as $q):
$estado=$q['destino']??$q['estado'];
$clase=match($estado){'Pendiente'=>'ambar','Disponible'=>'verde','Merma'=>'rojo',default=>'azul'};
?>
<section data-estado="<?=h($estado)?>" id="s<?=$q['id']?>">
<div class="fila"><b class="ref"><?=h("S-$q[id] · $q[nombre]")?></b><span class="chip <?=$clase?>"><?=h($estado)?></span></div>
<h3><?=h("$q[modelo] $q[color]")?> <span class="tallas">Talla <?=$q['original']?> <?=$ico('flecha')?> Talla <?=$q['talla']?></span></h3>
<p><?=h("$q[comprobante] del ".$dia($q['compra'])." · $q[fisico] · Saldo ".($q['vendida']-$q['cambiada'])." de $q[vendida]")?></p>
<?php if($q['fecha']):?><p>Confirmada el <?=$dia($q['fecha'])?> <?=h($q['motivo']?' · '.$q['motivo']:'')?></p><?php endif?>
<?php if($q['rol']==='Encargado' && $q['estado']==='Pendiente'):?>
<form method="post" action="./"><?php campos('confirmar',$q['id'])?>
<label>Par ofrecido<select name="nueva" required><option value="">Selecciona modelo, color y talla</option>
<?php foreach($stock[$q['receptora']] as $v):?><option value="<?=$v['id']?>"><?=h("$v[modelo] $v[color] · T$v[talla] ($v[cantidad])")?></option><?php endforeach?></select></label><button>Confirmar cambio</button></form>
<?php elseif($q['rol']==='Encargado' && $q['destino']==='En revisión'):?>
<form method="post" action="./"><?php campos('clasificar',$q['id'])?>
<label>Destino<select name="destino"><option>Disponible</option><option>Merma</option></select></label>
<label>Motivo<input name="motivo" required maxlength="200"></label><button>Clasificar devolución</button></form>
<?php endif?></section><?php endforeach;endif?></main></body></html>
