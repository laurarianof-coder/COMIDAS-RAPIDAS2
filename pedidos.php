<?php
session_start(); require_once __DIR__.'/config.php'; require_once __DIR__.'/layout.php'; auth();
$error=''; $pedido=null; $productos=[]; $historial=[];
try {
 $productos=db()->query('SELECT id,nombre,precio FROM productos ORDER BY id')->fetchAll();
 if ($_SERVER['REQUEST_METHOD']==='POST') {
  check_csrf(); $direccion=trim((string)($_POST['direccion']??'')); $cantidades=$_POST['cantidades']??[];
  if ($direccion==='' || mb_strlen($direccion)>200) throw new RuntimeException('Escribe una dirección válida.');
  if (!is_array($cantidades)) throw new RuntimeException('Cantidades inválidas.');
  $items=[]; $total=0; $catalogo=array_column($productos,null,'id');
  foreach ($cantidades as $id=>$cantidad) {
   if (!ctype_digit((string)$id) || !isset($catalogo[(int)$id])) throw new RuntimeException('Producto inválido.');
   if (!is_string($cantidad) || !preg_match('/^\d+$/D',$cantidad) || strlen($cantidad)>2) throw new RuntimeException('Cantidad inválida.');
   $n=(int)$cantidad; if ($n>20) throw new RuntimeException('Máximo 20 unidades por producto.');
   if ($n>0) { $p=$catalogo[(int)$id]; $items[]=[$p,$n]; $total+=$p['precio']*$n; }
  }
  if (!$items) throw new RuntimeException('Selecciona al menos un producto.');
  $pdo=db(); $pdo->beginTransaction();
  $q=$pdo->prepare('INSERT INTO pedidos(usuario_id,direccion,total) VALUES(?,?,?)'); $q->execute([$_SESSION['uid'],$direccion,$total]); $pedido=(int)$pdo->lastInsertId();
  $q=$pdo->prepare('INSERT INTO pedido_items(pedido_id,producto_id,cantidad,precio_unitario) VALUES(?,?,?,?)');
  foreach ($items as [$p,$n]) $q->execute([$pedido,$p['id'],$n,$p['precio']]);
  $pdo->commit();
 }
 $q=db()->prepare('SELECT id,total,creado_en FROM pedidos WHERE usuario_id=? ORDER BY id DESC LIMIT 10'); $q->execute([$_SESSION['uid']]); $historial=$q->fetchAll();
} catch (Throwable $e) { if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack(); $error=$e instanceof PDOException?'Error de MySQL. Revisa la conexión y las tablas.':$e->getMessage(); }
top('Haz tu pedido'); ?><p>Hola, <b><?= h((string)$_SESSION['nombre']) ?></b>. Elige lo que quieres comer.</p>
<?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?><?php if ($pedido): ?><p class="success">✅ Pedido #<?= $pedido ?> guardado en MySQL. Total: <b><?= money($total) ?></b></p><?php endif; ?>
<div class="grid"><section class="card"><h2>🍽️ Nuestro menú</h2><form method="post"><input type="hidden" name="csrf" value="<?= h(csrf()) ?>">
<?php $icons=[1=>'🍔',2=>'🍕',3=>'🌭',4=>'🥤']; foreach ($productos as $p): ?><div class="product"><span class="emoji"><?= $icons[$p['id']]??'🍽️' ?></span><div class="grow"><b><?= h($p['nombre']) ?></b><br><span class="price"><?= money((int)$p['precio']) ?></span></div><label>Cantidad<input type="number" min="0" max="20" name="cantidades[<?= $p['id'] ?>]" value="0" required></label></div><?php endforeach; ?>
<label>Dirección de entrega<input name="direccion" maxlength="200" required placeholder="Calle, número y barrio"></label><button>Confirmar pedido</button></form></section>
<section class="card"><h2>📋 Mis últimos pedidos</h2><?php if (!$historial): ?><p>Aún no tienes pedidos registrados.</p><?php endif; ?><?php foreach ($historial as $p): ?><div class="row"><span>#<?= (int)$p['id'] ?><small><?= h($p['creado_en']) ?></small></span><b><?= money((int)$p['total']) ?></b></div><?php endforeach; ?></section></div><?php bottom(); ?>
