<?php
// Conexión a MySQL de Railway usando variables de entorno.
// Railway las inyecta automáticamente cuando enlazas el servicio MySQL.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('MYSQLHOST')     ?: 'localhost';
$port = getenv('MYSQLPORT')     ?: 3306;
$user = getenv('MYSQLUSER')     ?: 'root';
$pass = getenv('MYSQLPASSWORD') ?: '';
$db   = getenv('MYSQLDATABASE') ?: 'academia';

try {
    $con = mysqli_connect($host, $user, $pass, $db, (int)$port);
    $con->set_charset('utf8mb4');

    // Crea las tablas si no existen
    $con->query("CREATE TABLE IF NOT EXISTS datos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(150) NOT NULL,
        direccion VARCHAR(255),
        correo VARCHAR(150) NOT NULL,
        comentario TEXT,
        creado TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    $con->query("CREATE TABLE IF NOT EXISTS usuarios (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )");

    // Usuario inicial: define ADMIN_USER y ADMIN_PASS en Railway (Variables)
    $adminUser = getenv('ADMIN_USER');
    $adminPass = getenv('ADMIN_PASS');
    if ($adminUser && $adminPass) {
        $r = $con->query("SELECT COUNT(*) AS n FROM usuarios")->fetch_assoc();
        if ((int)$r['n'] === 0) {
            $hash = password_hash($adminPass, PASSWORD_DEFAULT);
            $st = $con->prepare("INSERT INTO usuarios (usuario, password) VALUES (?, ?)");
            $st->bind_param("ss", $adminUser, $hash);
            $st->execute();
        }
    }
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(500);
    die("Problemas al conectar con la base de datos");
}
