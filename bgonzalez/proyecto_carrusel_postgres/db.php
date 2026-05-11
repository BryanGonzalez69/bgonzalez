<?php
// =====================================================
//  CONEXIÓN A POSTGRESQL
//  Cambia los valores si tu usuario/contraseña difieren
// =====================================================
$host     = "localhost";
$port     = "5432";          // Puerto por defecto de PostgreSQL
$dbname   = "proyecto_carrusel";
$user     = "postgres";      // Usuario por defecto de PostgreSQL
$password = "";              // Ponle tu contraseña aquí si la configuraste

// Cadena de conexión PDO (la usaremos en todo el proyecto)
try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $conexion = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die("<h2 style='color:red'>Error de conexión con PostgreSQL:</h2><p>" . $e->getMessage() . "</p>
    <p><b>Asegúrate de haber ejecutado primero <a href='instalar.php'>instalar.php</a></b></p>");
}
?>
