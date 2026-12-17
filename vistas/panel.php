<?php require __DIR__.'/cabecera.php'?>
<small><?= $aud?'AUDITORÍA':($enc?'ENCARGADO':'VENDEDOR') ?> · <?=h(implode(' / ',array_column(array_merge($enc,$ventas,$aud),'nombre')))?></small>
<h1><?=$aud?'Resumen de cambios':'Cambios de talla'?></h1>
<p>Atención del <?=h(date('d/m/Y',strtotime($s->hoy)))?> · <?=$s->ampliar?'20 días para compras de diciembre, 15 para las demás':'Plazo de 15 días calendario'?></p>
<?php if(isset($_SESSION['aviso'])){echo '<aside>'.h($_SESSION['aviso']).'</aside>';unset($_SESSION['aviso']);}?>
<?php if($aud):?>
<section><form><label>Tienda receptora<select name="tienda"><option value="0">Todas las asignadas</option>
<?php foreach($aud as $a):?><option value="<?=$a['id']?>" <?=$a['id']==$tienda?'selected':''?>><?=h($a['nombre'])?></option><?php endforeach?>
</select></label><label>Fecha de confirmación<input type="date" name="fecha" value="<?=h($fecha)?>"></label><button>Filtrar</button>
<a href="?<?=h(http_build_query(compact('tienda','fecha')+['csv'=>1]))?>">Descargar CSV ↓</a></form>
<?php (new Tienda\ReporteVista)->render($filas)?>
<p>El destino refleja el estado actual de cada devolución. Deja la fecha vacía para consultar todos los días.</p></section>
<?php else:?>
<section><form><label>Comprobante de cualquier tienda<input name="codigo" placeholder="V-40" value="<?=h($codigo)?>" required></label><button>Buscar compra</button></form>
<?php if($codigo && !$lineas) echo '<p>No se encontró el comprobante.</p>';
foreach($lineas as $l):?>
<h2><?=h("$l[comprobante] · $l[nombre] · $l[fecha]")?></h2>
<?=h("$l[modelo] $l[color] · Talla $l[talla] · Vendidos $l[vendida] · Cambios previos $l[cambiada] · Saldo ".($l['vendida']-$l['cambiada']))?>
<?php if($ventas):?><form method="post" action="./"><?php campos('solicitar',$l['id'])?>
<input type="hidden" name="token" value="<?=bin2hex(random_bytes(16))?>">
<label>Recibe<select name="tienda"><?php foreach($ventas as $v):?><option value="<?=$v['id']?>"><?=h($v['nombre'])?></option><?php endforeach?></select></label>
<label>Nueva talla<input type="number" name="talla" min="1" max="60" required></label>
<label>Estado físico<select name="fisico"><option>Sin uso</option><option>Usado</option></select></label><button>Registrar solicitud</button></form>
<?php endif;endforeach?></section>
<?php foreach($enc as $t):$stock[$t['id']]=$s->inventario($t['id']);?>
<h2>Stock vendible · <?=h($t['nombre'])?></h2><div class="grid">
<?php foreach($stock[$t['id']] as $v):?><article><?=h("$v[modelo] $v[color] · T$v[talla]")?><strong><?=$v['cantidad']?></strong></article><?php endforeach?></div>
<?php endforeach?>
<h2>Solicitudes (<?=count($lista)?>)</h2>
<?php foreach($lista as $q):?>
<section id="s<?=$q['id']?>"><span><?=h($q['destino']??$q['estado'])?></span><small><?=h("S-$q[id] · $q[nombre]")?></small>
<h2><?=h("$q[modelo] $q[color] · $q[original] → $q[talla]")?></h2>
<?=h("$q[comprobante] del $q[compra] · $q[fisico] · Saldo ".($q['vendida']-$q['cambiada'])." de $q[vendida]")?>
<p><?=h($q['estado'].($q['fecha']?' · '.$q['fecha']:'').($q['motivo']?' · '.$q['motivo']:''))?></p>
<?php if($q['rol']==='Encargado' && $q['estado']==='Pendiente'):?>
<form method="post" action="./"><?php campos('confirmar',$q['id'])?>
<label>Par ofrecido<select name="nueva" required><option value="">Elegir variante</option>
<?php foreach($stock[$q['receptora']] as $v):?><option value="<?=$v['id']?>"><?=h("$v[modelo] $v[color] · T$v[talla] ($v[cantidad])")?></option><?php endforeach?></select></label><button>Confirmar cambio</button></form>
<?php elseif($q['rol']==='Encargado' && $q['destino']==='En revisión'):?>
<form method="post" action="./"><?php campos('clasificar',$q['id'])?>
<label>Destino<select name="destino"><option>Disponible</option><option>Merma</option></select></label>
<label>Motivo<input name="motivo" required maxlength="200"></label><button>Clasificar devolución</button></form>
<?php endif?></section><?php endforeach;endif?></main></html>
