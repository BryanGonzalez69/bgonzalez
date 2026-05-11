<?php
// =====================================================
//  INSTALADOR — Crea la base de datos y las tablas
//  Ejecuta este archivo UNA SOLA VEZ en tu navegador
// =====================================================
$host     = "localhost";
$port     = "5432";
$user     = "postgres";
$password = "";              // Tu contraseña de PostgreSQL aquí

// 1. Conectarse al servidor SIN elegir base de datos todavía
try {
    $dsn_inicial = "pgsql:host=$host;port=$port;dbname=postgres";
    $pdo_inicial = new PDO($dsn_inicial, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    die("<h2 style='color:red'>No se pudo conectar a PostgreSQL:</h2><p>" . $e->getMessage() . "</p>
    <p>Verifica que PostgreSQL esté corriendo y que el usuario/contraseña sean correctos en este archivo.</p>");
}

// 2. Crear la base de datos si no existe
// PostgreSQL no soporta CREATE DATABASE IF NOT EXISTS dentro de una transacción,
// por eso verificamos manualmente.
$res = $pdo_inicial->query("SELECT 1 FROM pg_database WHERE datname = 'proyecto_carrusel'");
if (!$res->fetch()) {
    $pdo_inicial->exec("CREATE DATABASE proyecto_carrusel");
    echo "<p style='color:blue'>✔ Base de datos <b>proyecto_carrusel</b> creada.</p>";
} else {
    echo "<p style='color:gray'>ℹ La base de datos ya existía, no se creó de nuevo.</p>";
}

// 3. Conectarse ahora a esa base de datos
try {
    $dsn = "pgsql:host=$host;port=$port;dbname=proyecto_carrusel";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    die("<h2 style='color:red'>Error al conectar a 'proyecto_carrusel':</h2><p>" . $e->getMessage() . "</p>");
}

// 4. Crear tablas
$pdo->exec("
    CREATE TABLE IF NOT EXISTS imagenes (
        id       SERIAL PRIMARY KEY,
        nombre   VARCHAR(100),
        ruta     VARCHAR(255)
    )
");

$pdo->exec("
    CREATE TABLE IF NOT EXISTS usuarios (
        id       SERIAL PRIMARY KEY,
        username VARCHAR(50) UNIQUE,
        password VARCHAR(255)
    )
");

echo "<p style='color:blue'>✔ Tablas verificadas/creadas.</p>";

// 5. Insertar usuario administrador (solo si no existe)
$stmt = $pdo->prepare("INSERT INTO usuarios (id, username, password)
                        VALUES (1, 'bryan', '1234')
                        ON CONFLICT (id) DO NOTHING");
$stmt->execute();
echo "<p style='color:blue'>✔ Usuario administrador verificado.</p>";

// Ajustar la secuencia para que empiece desde 2 (porque el id 1 ya está ocupado)
$pdo->exec("SELECT setval('usuarios_id_seq', 1, true)");
?>

<div style="padding:20px; background-color:#d4edda; color:#155724; border:1px solid #c3e6cb; font-family:sans-serif; border-radius:8px; max-width:500px; margin:20px auto;">
    <h2>¡INSTALACIÓN EXITOSA! 🎉</h2>
    <p>PostgreSQL configurado correctamente.</p>
    <p>Puedes entrar al panel con el usuario <b>bryan</b> y clave <b>1234</b>.</p>
    <br>
    <a href="login.php" style="font-weight:bold; font-size:1.1em; color:#155724;">→ Ir al Login</a>
</div>
