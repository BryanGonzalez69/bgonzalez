<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // 1. Buscar la ruta de la imagen para borrar el archivo físico
    $stmt = $conexion->prepare("SELECT ruta FROM imagenes WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $datos = $stmt->fetch();

    if ($datos) {
        if (file_exists($datos['ruta'])) {
            unlink($datos['ruta']); // Borra el archivo de la carpeta img_carrusel
        }
    }

    // 2. Borrar el registro de la base de datos
    $stmt = $conexion->prepare("DELETE FROM imagenes WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: admin.php");
exit();
?>
