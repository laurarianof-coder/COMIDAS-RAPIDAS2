<?php
session_start(); require_once __DIR__.'/config.php'; require_once __DIR__.'/layout.php';
$token=(string)($_POST['token']??$_GET['token']??''); $error=''; $ok=false;
$valid=(bool)preg_match('/^[a-f0-9]{64}$/D',$token);
if ($_SERVER['REQUEST_METHOD']==='POST') {
 try { check_csrf(); if (!$valid) throw new RuntimeException('Enlace inválido.'); $pass=(string)($_POST['password']??''); if (strlen($pass)<10) throw new RuntimeException('Usa al menos 10 caracteres.');
 $pdo=db(); $pdo->beginTransaction(); $q=$pdo->prepare('SELECT id,usuario_id FROM password_resets WHERE token_hash=? AND usado_en IS NULL AND vence_en>NOW() FOR UPDATE'); $q->execute([hash('sha256',$token)]); $r=$q->fetch();
 if (!$r) throw new RuntimeException('El enlace venció o ya fue utilizado.');
 $pdo->prepare('UPDATE usuarios SET password_hash=? WHERE id=?')->execute([password_hash($pass,PASSWORD_DEFAULT),$r['usuario_id']]);
 $pdo->prepare('UPDATE password_resets SET usado_en=NOW() WHERE id=?')->execute([$r['id']]); $pdo->commit(); $ok=true;
 } catch (Throwable $e) { if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack(); $error=$e->getMessage(); }
}
top('Nueva contraseña'); ?><div class="card narrow"><?php if ($ok): ?><p class="success">Contraseña actualizada. <a href="index.php">Iniciar sesión</a></p><?php elseif (!$valid): ?><p class="alert">Enlace inválido. <a href="recuperar.php">Solicita otro</a>.</p><?php else: ?><h2>Elige una contraseña nueva</h2><?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= h(csrf()) ?>"><input type="hidden" name="token" value="<?= h($token) ?>"><label>Contraseña nueva<input type="password" name="password" minlength="10" required></label><button>Guardar contraseña</button></form><?php endif; ?></div><?php bottom(); ?>
