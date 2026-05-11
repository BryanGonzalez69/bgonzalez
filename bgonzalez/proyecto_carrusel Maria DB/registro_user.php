<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevo_user = mysqli_real_escape_string($conexion, $_POST['username']);
    $nueva_pass = $_POST['password'];
    $sql = "INSERT INTO usuarios (username, password) VALUES ('$nuevo_user', '$nueva_pass')";
    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Usuario registrado correctamente'); window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Segoe UI',sans-serif;
            background:#f7f0ff; min-height:100vh;
            display:flex; align-items:center; justify-content:center;
        }
        .caja {
            background:white; border-radius:16px; padding:40px 36px;
            width:100%; max-width:380px;
            border:1.5px solid #ede0ff;
            box-shadow:0 10px 40px rgba(106,13,173,0.1);
        }
        h2 { font-size:1.3rem; font-weight:800; color:#4a0080; margin-bottom:6px; }
        p.sub { color:#b39ddb; font-size:0.82rem; margin-bottom:26px; }
        label { font-size:0.72rem; font-weight:700; color:#6a0dad; text-transform:uppercase; letter-spacing:0.5px; display:block; margin-bottom:6px; }
        input[type="text"], input[type="password"] {
            width:100%; border:1.5px solid #e0cfff; border-radius:10px;
            padding:10px 13px; font-size:0.9rem; background:#faf6ff;
            outline:none; transition:border 0.18s; margin-bottom:16px;
        }
        input:focus { border-color:#6a0dad; background:white; }
        .input-group input { border-radius:10px 0 0 10px; margin-bottom:0; }
        .btn-ojo { border:1.5px solid #e0cfff; border-left:none; border-radius:0 10px 10px 0; background:#faf6ff; color:#9b59b6; padding:0 13px; }
        .btn-ojo:hover { background:#f3e5ff; }
        .ig-wrap { margin-bottom:24px; }
        .botones { display:flex; gap:10px; }
        .btn-guardar {
            flex:1; background:#6a0dad; color:white; border:none;
            border-radius:10px; padding:11px; font-weight:700;
            font-size:0.9rem; cursor:pointer; transition:background 0.18s;
        }
        .btn-guardar:hover { background:#9b59b6; }
        .btn-volver {
            flex:1; background:transparent; color:#6a0dad;
            border:1.5px solid #c77dff; border-radius:10px;
            padding:11px; font-weight:700; font-size:0.9rem;
            text-decoration:none; text-align:center; transition:background 0.18s;
        }
        .btn-volver:hover { background:#f3e5ff; color:#4a0080; }
    </style>
</head>
<body>
    <div class="caja">
        <h2>Nuevo Usuario</h2>
        <p class="sub">Crea un acceso al sistema</p>
        <form method="POST">
            <label>Usuario</label>
            <input type="text" name="username" placeholder="Nombre de usuario" required>
            <label>Contrasena</label>
            <div class="ig-wrap">
                <div class="input-group">
                    <input type="password" name="password" id="campo-pass" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;" required>
                    <button type="button" class="btn btn-ojo" onclick="togglePass()">&#128065;</button>
                </div>
            </div>
            <div class="botones">
                <button type="submit" class="btn-guardar">Guardar</button>
                <a href="admin.php" class="btn-volver">Volver</a>
            </div>
        </form>
    </div>
    <script>
        function togglePass() {
            const c = document.getElementById('campo-pass');
            c.type = c.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
