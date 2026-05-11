<?php
session_start();
include 'db.php';
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }
$resultado = mysqli_query($conexion, "SELECT * FROM imagenes ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Segoe UI',sans-serif; background:#f7f0ff; min-height:100vh; }

        .topbar {
            background: #6a0dad;
            padding: 0 40px;
            height: 62px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top:0; z-index:100;
            box-shadow: 0 2px 16px rgba(106,13,173,0.25);
        }
        .topbar-logo { font-size:1.05rem; font-weight:800; color:white; letter-spacing:3px; text-transform:uppercase; }
        .topbar-right { display:flex; align-items:center; gap:6px; }
        .topbar-user { font-size:0.78rem; color:rgba(255,255,255,0.6); margin-right:14px; }
        .topbar-user span { color:white; font-weight:700; }
        .topbar-right a {
            text-decoration:none; color:rgba(255,255,255,0.85);
            font-size:0.82rem; font-weight:600;
            padding:6px 16px; border-radius:8px;
            border:1.5px solid rgba(255,255,255,0.25);
            transition:all 0.18s;
        }
        .topbar-right a:hover { background:rgba(255,255,255,0.15); color:white; border-color:rgba(255,255,255,0.5); }
        .topbar-right a.btn-cerrar { border-color:rgba(255,100,100,0.4); color:rgba(255,180,180,0.9); }
        .topbar-right a.btn-cerrar:hover { background:rgba(231,76,60,0.3); color:white; }

        .page { max-width:900px; margin:0 auto; padding:40px 24px; }

        .seccion-titulo {
            font-size:0.68rem; font-weight:700; letter-spacing:2.5px;
            text-transform:uppercase; color:#9b59b6; margin-bottom:14px;
        }

        .upload-box {
            background:white; border-radius:14px; padding:26px 28px;
            border:1.5px solid #ede0ff; margin-bottom:10px;
        }
        .upload-row { display:flex; gap:14px; align-items:flex-end; }
        .upload-row .campo { flex:1; }
        .upload-row .campo label {
            display:block; font-size:0.75rem; font-weight:700;
            color:#6a0dad; margin-bottom:6px; letter-spacing:0.5px; text-transform:uppercase;
        }
        .upload-row input[type="text"],
        .upload-row input[type="file"] {
            width:100%; border:1.5px solid #e0cfff; border-radius:10px;
            padding:9px 13px; font-size:0.87rem; color:#333;
            background:#faf6ff; outline:none; transition:border 0.18s;
        }
        .upload-row input:focus { border-color:#6a0dad; background:white; }
        .btn-subir {
            background:#6a0dad; color:white; border:none;
            border-radius:10px; padding:10px 26px;
            font-size:0.87rem; font-weight:700; cursor:pointer;
            white-space:nowrap; transition:background 0.18s, transform 0.15s;
        }
        .btn-subir:hover { background:#9b59b6; transform:scale(1.02); }

        .divisor { height:1px; background:#ede0ff; margin:34px 0 28px; }

        .tabla-header {
            display:grid; grid-template-columns:50px 1fr 100px 90px;
            gap:12px; padding:0 14px 10px;
            font-size:0.68rem; font-weight:700; letter-spacing:2px;
            text-transform:uppercase; color:#9b59b6;
            border-bottom:1.5px solid #ede0ff;
        }
        .tabla-fila {
            display:grid; grid-template-columns:50px 1fr 100px 90px;
            gap:12px; padding:13px 14px; align-items:center;
            border-bottom:1px solid #f3ebff;
            border-radius:10px; transition:background 0.15s;
        }
        .tabla-fila:hover { background:#faf4ff; }
        .tabla-fila .id-cell { font-size:0.77rem; color:#c77dff; font-weight:700; }
        .tabla-fila .nombre-cell { font-size:0.87rem; color:#333; font-weight:500; }
        .tabla-fila img { width:58px; height:42px; object-fit:cover; border-radius:8px; border:1.5px solid #ede0ff; }
        .btn-eliminar {
            background:transparent; color:#9b59b6;
            border:1.5px solid #c77dff; border-radius:8px;
            padding:5px 13px; font-size:0.76rem; font-weight:700;
            cursor:pointer; transition:all 0.18s;
        }
        .btn-eliminar:hover { background:#6a0dad; color:white; border-color:#6a0dad; }
        .tabla-vacia { text-align:center; color:#c77dff; font-size:0.87rem; padding:30px 0; }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="topbar-logo">Menu</div>
        <div class="topbar-right">
            <div class="topbar-user">Sesion: <span><?php echo $_SESSION['usuario']; ?></span></div>
            <a href="index.php" target="_blank">Ver Carrusel</a>
            <a href="registro_user.php">Nuevo Usuario</a>
            <a href="logout.php" class="btn-cerrar">Cerrar Sesion</a>
        </div>
    </div>

    <div class="page">
        <div class="seccion-titulo">Subir imagen</div>
        <div class="upload-box">
            <form action="subir.php" method="POST" enctype="multipart/form-data">
                <div class="upload-row">
                    <div class="campo">
                        <label>Nombre</label>
                        <input type="text" name="nombre_personalizado" placeholder="Ej: Paisaje de montana" required>
                    </div>
                    <div class="campo">
                        <label>Archivo</label>
                        <input type="file" name="imagen" required>
                    </div>
                    <button type="submit" class="btn-subir">Subir</button>
                </div>
            </form>
        </div>

        <div class="divisor"></div>

        <div class="seccion-titulo">Imagenes del carrusel</div>
        <div class="tabla-header">
            <div>ID</div><div>Nombre</div><div>Preview</div><div>Accion</div>
        </div>
        <?php if(mysqli_num_rows($resultado) == 0): ?>
            <div class="tabla-vacia">No hay imagenes aun. Sube la primera arriba.</div>
        <?php else: ?>
            <?php while($row = mysqli_fetch_assoc($resultado)): ?>
            <div class="tabla-fila">
                <div class="id-cell">#<?php echo $row['id']; ?></div>
                <div class="nombre-cell"><?php echo $row['nombre']; ?></div>
                <div><img src="<?php echo $row['ruta']; ?>" alt=""></div>
                <div>
                    <a href="eliminar.php?id=<?php echo $row['id']; ?>"
                       class="btn-eliminar"
                       onclick="return confirm('Eliminar esta imagen?')">Eliminar</a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</body>
</html>
