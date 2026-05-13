<?php
// includes/db.php
// ============================================================
// CONFIGURAZIONE ALTERVISTA
// Vai su: altervista.org → Pannello → Il mio sito → Database MySQL
// I dati del DB su AlterVista sono:
//   Host:     localhost
//   Username: <stesso nome account AlterVista>
//   Password: <quella che hai impostato>
//   DB name:  <stesso nome account AlterVista>
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'matteoversuraro');   // ← nome account AlterVista (es. mariorossi)
define('DB_PASS', '');   // ← password DB impostata nel pannello
define('DB_NAME', 'my_matteoversuraro');   // ← su AlterVista nome DB = nome account


// BASE_URL dinamico: funziona sia in locale che su AlterVista
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('BASE_URL', rtrim($protocol . '://' . $host, '/'));

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8mb4');

if ($conn->connect_error) {
    die('<div style="text-align:center;padding:40px;font-family:sans-serif;color:#c62828;">
         <h2>⚠️ Errore di connessione al database</h2>
         <p>Controlla i parametri in <code>includes/db.php</code></p>
         </div>');
}
