<?php
include 'db.php';

if (ob_get_length()) ob_clean();

// Si piden la lista de IDs (ligera, sin datos de imagen)
if (isset($_GET['lista'])) {
    $stmt = $conexion->query("SELECT id, nombre FROM imagenes ORDER BY id DESC");
    $lista = $stmt->fetchAll();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($lista);
    exit();
}

// Si piden una imagen específica por su ID
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $stmt = $conexion->prepare("SELECT nombre, ruta FROM imagenes WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $imagen = $stmt->fetch();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($imagen ? $imagen : null);
    exit();
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([]);
exit();
?>
