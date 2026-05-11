<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nuevo_user = trim($_POST['username']);
    $nueva_pass = $_POST['password'];

    // Consulta preparada — previene inyección SQL
    $stmt = $conexion->prepare("INSERT INTO usuarios (username, password) VALUES (:username, :password)");
    try {
        $stmt->execute([':username' => $nuevo_user, ':password' => $nueva_pass]);
        echo "<script>alert('Usuario registrado correctamente'); window.location='admin.php';</script>";
    } catch (PDOException $e) {
        // En PostgreSQL el código 23505 significa clave única duplicada
        if ($e->getCode() == '23505') {
            $error = "Ese nombre de usuario ya existe. Elige otro.";
        } else {
            $error = "Error al registrar: " . $e->getMessage();
        }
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
        body { font-family:'Segoe UI',sans-serif; background:#f7f0ff; min-height:100vh; display:flex; align-items:center; justify-content:center; }
        .caja { background:white; border-radius:16px; padding:40px 36px; width:100%; max-width:380px; border:1.5px solid #ede0ff; box-shadow:0 10px 40px rgba(106,13,173,0.1); }
        h2 { font-size:1.3rem; font-weight:800; color:#4a0080; margin-bottom:6px; }
        p.sub { color:#b39ddb; font-size:0.82rem; margin-bottom:26px; }
        label { font-size:0.72rem; font-weight:700; color:#6a0dad; text-transform:uppercase; letter-spacing:0.5px; display:block; margin-bottom:6px; }
        input[type="text"], input[type="password"] { width:100%; border:1.5px solid #e0cfff; border-radius:10px; padding:10px 13px; font-size:0.9rem; background:#faf6ff; outline:none; transition:border 0.18s; margin-bottom:16px; }
        input:focus { border-color:#6a0dad; background:white; }
        .input-group input { border-radius:10px 0 0 10px; margin-bottom:0; }
        .btn-ojo { border:1.5px solid #e0cfff; border-left:none; border-radius:0 10px 10px 0; background:#faf6ff; color:#9b59b6; padding:0 13px; }
        .btn-ojo:hover { background:#f3e5ff; }
        .ig-wrap { margin-bottom:24px; }
        .botones { display:flex; gap:10px; }
        .btn-guardar { flex:1; background:#6a0dad; color:white; border:none; border-radius:10px; padding:11px; font-weight:700; font-size:0.9rem; cursor:pointer; transition:background 0.18s; }
        .btn-guardar:hover { background:#9b59b6; }
        .btn-volver { flex:1; background:transparent; color:#6a0dad; border:1.5px solid #c77dff; border-radius:10px; padding:11px; font-weight:700; font-size:0.9rem; text-decoration:none; text-align:center; transition:background 0.18s; }
        .btn-volver:hover { background:#f3e5ff; color:#4a0080; }
        .alert-danger { font-size:0.85rem; border-radius:10px; padding:10px 14px; background:#f8d7da; color:#842029; border:1px solid #f5c2c7; margin-bottom:16px; }
    </style>
</head>
<body>
    <div class="caja">
        <h2>Nuevo Usuario</h2>
        <p class="sub">Crea un acceso al sistema</p>
        <?php if(isset($error)) echo "<div class='alert-danger'>$error</div>"; ?>
        <form method="POST">
            <label>Usuario</label>
            <input type="text" name="username" placeholder="Nombre de usuario" required>
            <label>Contraseña</label>
            <div class="ig-wrap">
                <div class="input-group">
                    <input type="password" name="password" id="campo-pass" placeholder="••••••••" required>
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
