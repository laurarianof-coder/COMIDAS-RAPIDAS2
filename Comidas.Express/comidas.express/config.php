<?php
declare(strict_types=1);
// Configuración local XAMPP: cambia estas credenciales si tu MySQL es distinto.
const DB_HOST = '127.0.0.1';
const DB_NAME = 'comidas_express';
const DB_USER = 'root';
const DB_PASS = '';
// SOLO para demostración local: muestra un enlace de recuperación en pantalla.
// Desactivar y configurar envío por correo antes de publicar en Internet.
const DEMO_RESET = true;
function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
    }
    return $pdo;
}
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function check_csrf(): void { if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) throw new RuntimeException('Solicitud inválida. Recarga la página.'); }
function auth(): void { if (empty($_SESSION['uid'])) { header('Location: index.php'); exit; } }
function money(int $n): string { return '$'.number_format($n,0,',','.').' COP'; }
