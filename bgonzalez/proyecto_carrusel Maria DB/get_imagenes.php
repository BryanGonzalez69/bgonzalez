<?php
include 'db.php';

if (ob_get_length()) ob_clean();

// Si piden el total (lista de IDs), lo mandamos
if (isset($_GET['lista'])) {
    $query = "SELECT id, nombre FROM imagenes ORDER BY id DESC";
    $resultado = mysqli_query($conexion, $query);
    $lista = [];
    while ($row = mysqli_fetch_assoc($resultado)) {
        $lista[] = $row;
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($lista);
    exit();
}

// Si piden una imagen específica por su ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT nombre, ruta FROM imagenes WHERE id = $id LIMIT 1";
    $resultado = mysqli_query($conexion, $query);
    $imagen = mysqli_fetch_assoc($resultado);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($imagen ? $imagen : null);
    exit();
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([]);
exit();
?>