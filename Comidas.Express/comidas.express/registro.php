<?php
session_start(); require_once __DIR__.'/config.php'; require_once __DIR__.'/layout.php';
if (!empty($_SESSION['uid'])) { header('Location: pedidos.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 try { check_csrf(); $nombre=trim((string)($_POST['nombre']??'')); $email=strtolower(trim((string)($_POST['email']??''))); $pass=(string)($_POST['password']??'');
 if ($nombre==='' || mb_strlen($nombre)>120 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>190) throw new RuntimeException('Revisa el nombre y el correo.');
 if (strlen($pass)<10) throw new RuntimeException('La contraseña debe tener al menos 10 caracteres.');
 $q=db()->prepare('INSERT INTO usuarios(nombre,email,password_hash) VALUES (?,?,?)'); $q->execute([$nombre,$email,password_hash($pass,PASSWORD_DEFAULT)]);
 session_regenerate_id(true); $_SESSION['uid']=(int)db()->lastInsertId(); $_SESSION['nombre']=$nombre; header('Location: pedidos.php'); exit;
 } catch (PDOException $e) { $error=$e->getCode()==='23000'?'Ese correo ya está registrado.':'Error de conexión o base de datos.'; }
 catch (Throwable $e) { $error=$e->getMessage(); }
}
top('Crea tu cuenta'); ?><div class="card narrow"><h2>Registro de clientes</h2><?php if ($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= h(csrf()) ?>"><label>Nombre completo<input name="nombre" maxlength="120" required></label><label>Correo electrónico<input type="email" name="email" maxlength="190" required></label><label>Contraseña (mínimo 10 caracteres)<input type="password" name="password" minlength="10" required autocomplete="new-password"></label><button>Crear cuenta</button></form><p><a href="index.php">Ya tengo una cuenta</a></p></div><?php bottom(); ?>
