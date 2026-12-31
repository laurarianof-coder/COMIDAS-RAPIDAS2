<?php
session_start(); require_once __DIR__.'/config.php'; require_once __DIR__.'/layout.php';
if (!empty($_SESSION['uid'])) { header('Location: pedidos.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 try { check_csrf(); $email=strtolower(trim((string)($_POST['email']??''))); $pass=(string)($_POST['password']??'');
 $q=db()->prepare('SELECT id,nombre,password_hash FROM usuarios WHERE email=?'); $q->execute([$email]); $u=$q->fetch();
 if (!$u || !password_verify($pass,$u['password_hash'])) throw new RuntimeException('Correo o contraseña incorrectos.');
 session_regenerate_id(true); $_SESSION['uid']=(int)$u['id']; $_SESSION['nombre']=$u['nombre']; header('Location: pedidos.php'); exit;
 } catch (Throwable $e) { $error=($e instanceof PDOException)?'No se pudo conectar con MySQL. Revisa la configuración.':$e->getMessage(); }
}
top('Bienvenido de nuevo'); ?>
<div class="card narrow"><h2>Iniciar sesión</h2><?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= h(csrf()) ?>"><label>Correo electrónico<input type="email" name="email" required autocomplete="email"></label><label>Contraseña<input type="password" name="password" required autocomplete="current-password"></label><button>Entrar a mis pedidos</button></form>
<p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p><p><a href="recuperar.php">¿Olvidaste tu contraseña?</a></p></div><?php bottom(); ?>
