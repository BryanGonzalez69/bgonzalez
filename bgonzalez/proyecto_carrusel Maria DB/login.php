<?php
session_start();
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = mysqli_real_escape_string($conexion, $_POST['username']);
    $pass = $_POST['password'];
    $query = "SELECT * FROM usuarios WHERE username = '$user' AND password = '$pass'";
    $resultado = mysqli_query($conexion, $query);
    if (mysqli_num_rows($resultado) > 0) {
        $datos = mysqli_fetch_assoc($resultado);
        $_SESSION['usuario'] = $datos['username'];
        header("Location: admin.php");
        exit();
    } else {
        $error = "Usuario o contrasena incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f7f0ff;
        }
        .panel-izq {
            width: 45%;
            background: #6a0dad;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
            color: white;
        }
        .panel-izq .circulo {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,0.15);
            border: 2px solid rgba(255,255,255,0.3);
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            margin-bottom: 24px;
        }
        .panel-izq h1 { font-size: 2rem; font-weight: 800; letter-spacing: 2px; margin-bottom: 10px; }
        .panel-izq p { font-size: 0.9rem; opacity: 0.75; text-align: center; max-width: 260px; line-height: 1.7; }
        .linea { width: 40px; height: 3px; background: rgba(255,255,255,0.4); border-radius: 10px; margin: 18px 0; }

        .panel-der {
            width: 55%;
            display: flex; align-items: center; justify-content: center;
            padding: 60px 40px;
        }
        .form-box { width: 100%; max-width: 360px; }
        .form-box h2 { font-size: 1.6rem; font-weight: 800; color: #4a0080; margin-bottom: 6px; }
        .form-box p.sub { color: #b39ddb; font-size: 0.85rem; margin-bottom: 28px; }

        .form-label { font-size: 0.78rem; font-weight: 700; color: #6a0dad; letter-spacing: 0.5px; text-transform: uppercase; }
        .form-control {
            border-radius: 10px; border: 1.5px solid #e0cfff;
            padding: 10px 14px; font-size: 0.9rem; background: #faf6ff;
        }
        .form-control:focus { border-color: #6a0dad; box-shadow: 0 0 0 3px rgba(106,13,173,0.1); background: white; }
        .input-group .form-control { border-radius: 10px 0 0 10px; }
        .btn-ojo { border: 1.5px solid #e0cfff; border-left: none; border-radius: 0 10px 10px 0; background: #faf6ff; color: #9b59b6; padding: 0 14px; }
        .btn-ojo:hover { background: #f3e5ff; }

        .btn-entrar {
            width: 100%; background: #6a0dad; border: none; color: white;
            padding: 12px; border-radius: 10px; font-weight: 700; font-size: 0.95rem;
            margin-top: 6px; transition: background 0.2s, transform 0.15s; cursor: pointer;
        }
        .btn-entrar:hover { background: #9b59b6; transform: scale(1.01); color: white; }
        .alert-danger { font-size: 0.85rem; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="panel-izq">
        <div class="circulo">&#128444;</div>
        <h1>Carrusel</h1>
        <div class="linea"></div>
        <p>Administra y sube tus imagenes al carrusel de forma facil y rapida.</p>
    </div>
    <div class="panel-der">
        <div class="form-box">
            <h2>Iniciar Sesion</h2>
            <p class="sub">Ingresa tus datos para continuar</p>
            <?php if(isset($error)) echo "<div class='alert alert-danger py-2 mb-3'>$error</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="username" class="form-control" placeholder="Escribe tu usuario" required>
                </div>
                <div class="mb-4">
                    <label class="form-label">Contrasena</label>
                    <div class="input-group">
                        <input type="password" name="password" id="campo-pass" class="form-control" placeholder="&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;&#8226;" required>
                        <button type="button" class="btn btn-ojo" onclick="togglePass()">&#128065;</button>
                    </div>
                </div>
                <button type="submit" class="btn btn-entrar">Entrar</button>
            </form>
        </div>
    </div>
    <script>
        function togglePass() {
            const c = document.getElementById('campo-pass');
            c.type = c.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
