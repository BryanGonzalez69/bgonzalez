<?php
// Usamos la IP y el puerto 3307 que tienes activo en tu XAMPP
$host = "127.0.0.1";
$port = 3307; 
$user = "root";
$pass = "";

// 1. Intentar la conexión directamente con los parámetros básicos
$conexion_inicial = @mysqli_connect($host, $user, $pass, "", $port);

if (!$conexion_inicial) {
    die("<h2 style='color:red'>Error de conexión:</h2>" . mysqli_connect_error());
}

// 2. Si conectó, crear la base de datos
$sql_db = "CREATE DATABASE IF NOT EXISTS proyecto_carrusel";
if (mysqli_query($conexion_inicial, $sql_db)) {
    echo "<p style='color:blue'>✔ Base de datos verificada.</p>";
}

// 3. Seleccionar la base de datos
mysqli_select_db($conexion_inicial, "proyecto_carrusel");

// 4. Crear las tablas
$tabla_fotos = "CREATE TABLE IF NOT EXISTS imagenes (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    nombre VARCHAR(100), 
    ruta VARCHAR(255)
)";

$tabla_user = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY, 
    username VARCHAR(50), 
    password VARCHAR(255)
)";

mysqli_query($conexion_inicial, $tabla_fotos);
mysqli_query($conexion_inicial, $tabla_user);

// 5. Insertar usuario administrador
mysqli_query($conexion_inicial, "INSERT IGNORE INTO usuarios (id, username, password) VALUES (1, 'bryan', '1234')");

echo "<div style='padding:20px; background-color:#d4edda; color:#155724; border:1px solid #c3e6cb;'>
        <h2>¡INSTALACIÓN EXITOSA!</h2>
        <p>Ya puedes entrar al panel con el usuario <b>bryan</b> y clave <b>1234</b>.</p>
        <a href='login.php' style='font-weight:bold; font-size:1.2em;'>Ir al Login</a>
      </div>";
?>