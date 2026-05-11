<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['imagen'])) {
    $nombre_mostrar = trim($_POST['nombre_personalizado']);
    $nombre_archivo = basename($_FILES['imagen']['name']);
    $ruta_temporal  = $_FILES['imagen']['tmp_name'];
    $carpeta_destino = "img_carrusel/";

    if (!file_exists($carpeta_destino)) {
        mkdir($carpeta_destino, 0777, true);
    }

    $ruta_final = $carpeta_destino . time() . "_" . $nombre_archivo;

    if (move_uploaded_file($ruta_temporal, $ruta_final)) {
        // Consulta preparada con PDO para PostgreSQL
        $stmt = $conexion->prepare("INSERT INTO imagenes (nombre, ruta) VALUES (:nombre, :ruta)");
        $stmt->execute([':nombre' => $nombre_mostrar, ':ruta' => $ruta_final]);
    }
}

header("Location: admin.php");
exit();
?>
