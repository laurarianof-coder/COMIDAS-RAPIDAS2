<?php
session_start(); require_once __DIR__.'/config.php'; require_once __DIR__.'/layout.php';
$notice=''; $link='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 try { check_csrf(); $email=strtolower(trim((string)($_POST['email']??'')));
 if (!filter_var($email,FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Ingresa un correo válido.');
 $q=db()->prepare('SELECT id FROM usuarios WHERE email=?'); $q->execute([$email]); $u=$q->fetch();
 if ($u) { $token=bin2hex(random_bytes(32)); $hash=hash('sha256',$token); $pdo=db(); $pdo->prepare('DELETE FROM password_resets WHERE usuario_id=?')->execute([$u['id']]);
 $pdo->prepare('INSERT INTO password_resets(usuario_id,token_hash,vence_en) VALUES(?,?,DATE_ADD(NOW(), INTERVAL 15 MINUTE))')->execute([$u['id'],$hash]);
 if (DEMO_RESET) $link='restablecer.php?token='.$token; }
 $notice='Si el correo está registrado, se ha generado una solicitud de recuperación.';
 } catch (Throwable $e) { $notice='No se pudo procesar la solicitud. Revisa la base de datos.'; }
}
top('Recuperar contraseña'); ?><div class="card narrow"><h2>Restablece tu acceso</h2><p>Escribe el correo de tu cuenta.</p><form method="post"><input type="hidden" name="csrf" value="<?= h(csrf()) ?>"><label>Correo<input type="email" name="email" required></label><button>Solicitar recuperación</button></form><?php if ($notice): ?><p class="success"><?= h($notice) ?></p><?php endif; ?><?php if ($link): ?><p class="alert"><b>Modo demostración local:</b> <a href="<?= h($link) ?>">Abrir enlace de recuperación</a>. Vence en 15 minutos. No se envía correo real.</p><?php endif; ?><p><a href="index.php">Volver al inicio</a></p></div><?php bottom(); ?>
