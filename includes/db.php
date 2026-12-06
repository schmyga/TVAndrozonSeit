<?php
require_once __DIR__ . '/config.php';
try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false]);
    // Часовой пояс Берлина
    $offset = (new DateTime('now', new DateTimeZone('Europe/Berlin')))->format('P');
    $pdo->exec("SET time_zone = '$offset'");
} catch (PDOException $e) {
    die('DB error: '.$e->getMessage());
}
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }