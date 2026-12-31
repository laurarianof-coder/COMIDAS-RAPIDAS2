<?php
function top(string $title): void { ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= h($title) ?> | comidas.express</title><link rel="stylesheet" href="css/estilos.css"></head><body>
<header class="hero"><div class="wrap"><nav><a class="logo" href="index.php">🍔 comidas<span>.express</span></a><div><?php if (!empty($_SESSION['uid'])): ?><a href="pedidos.php">Pedidos</a><a href="salir.php">Salir</a><?php else: ?><a href="index.php">Ingresar</a><a href="registro.php">Registrarse</a><?php endif; ?></div></nav><h1><?= h($title) ?></h1></div></header><main class="wrap content">
<?php }
function bottom(): void { echo '</main><footer>comidas.express · Proyecto académico PHP + MySQL</footer></body></html>'; }
