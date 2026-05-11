<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrusel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Segoe UI',sans-serif;
            min-height:100vh;
            background:#f7f0ff;
            display:flex; flex-direction:column;
            align-items:center; justify-content:center;
            padding:30px 20px;
        }

        .titulo {
            font-size:0.7rem; font-weight:700; color:#9b59b6;
            letter-spacing:4px; text-transform:uppercase;
            margin-bottom:20px;
        }

        .carrusel-card {
            width:100%; max-width:820px;
            background:white; border-radius:20px; overflow:hidden;
            box-shadow: 0 20px 60px rgba(106,13,173,0.15);
            border: 1.5px solid #ede0ff;
        }

        #contenedor-ajax {
            width:100%; height:480px;
            background:#e0cfff;
            display:flex; align-items:center; justify-content:center;
            position:relative; overflow:hidden;
            transition:none !important;
        }
        .img-sustituida { width:100%; height:480px; object-fit:cover; display:block; }

        .overlay-nombre {
            position:absolute; bottom:0; left:0; right:0;
            background:linear-gradient(transparent, rgba(74,0,128,0.6));
            padding:40px 24px 16px;
            color:white; font-size:0.95rem; font-weight:600;
        }

        .barra-controles {
            background:white; padding:16px 28px;
            display:flex; align-items:center; justify-content:space-between;
            border-top:1.5px solid #f0e6ff;
        }

        .contador-badge {
            background:#6a0dad; color:white;
            font-size:0.72rem; font-weight:700;
            letter-spacing:1.5px; padding:6px 18px; border-radius:50px;
        }

        .btn-nav {
            background:#6a0dad; border:none; color:white;
            padding:10px 26px; border-radius:10px;
            font-size:0.88rem; font-weight:700; cursor:pointer;
            transition:background 0.18s, transform 0.15s;
        }
        .btn-nav:hover { background:#9b59b6; transform:scale(1.03); }
        .btn-nav:active { transform:scale(0.97); }

        .btn-admin {
            position:fixed; bottom:22px; right:22px; z-index:1000;
            background:#6a0dad; border:none; border-radius:10px;
            padding:10px 22px; color:white; font-weight:700;
            font-size:0.85rem; text-decoration:none;
            box-shadow:0 4px 16px rgba(106,13,173,0.35);
            transition:background 0.18s, transform 0.15s;
        }
        .btn-admin:hover { background:#9b59b6; color:white; transform:scale(1.03); }

        .cargando { color:#9b59b6; font-size:0.9rem; font-weight:500; }
    </style>
</head>
<body>

<a href="admin.php" class="btn-admin">Panel de Control</a>

<div class="titulo">Galeria de Imagenes</div>

<div class="carrusel-card">
    <div id="contenedor-ajax">
        <div class="cargando">Cargando imagenes...</div>
    </div>
    <div class="barra-controles">
        <button class="btn-nav" id="btn-prev">&#8592; Anterior</button>
        <span class="contador-badge" id="contador">...</span>
        <button class="btn-nav" id="btn-next">Siguiente &#8594;</button>
    </div>
</div>

\<script>
$(document).ready(function() {
    let listaIds = [];      // Solo IDs y nombres, sin imágenes
    let indiceActual = 0;
    let cargando = false;

    // Paso 1: Carga solo la lista de IDs (ligero, sin imágenes)
    function cargarLista() {
        $.ajax({
            url: 'get_imagenes.php?lista=1',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                listaIds = data;
                if (listaIds.length > 0) {
                    cargarImagen(0); // Carga la primera imagen con su propio AJAX
                } else {
                    $('#contenedor-ajax').html('<div class="cargando">No hay imagenes aun.</div>');
                }
            },
            error: function() {
                $('#contenedor-ajax').html('<div class="cargando">Error al cargar.</div>');
            }
        });
    }

    // Paso 2: Carga UNA imagen por su ID (request individual)
    function cargarImagen(index) {
        if (cargando) return;
        cargando = true;

        const item = listaIds[index];
        $('#contenedor-ajax').html('<div class="cargando">Cargando imagen...</div>');
        $('#contador').text('FOTO ' + (index + 1) + ' DE ' + listaIds.length);

        $.ajax({
            url: 'get_imagenes.php?id=' + item.id,
            type: 'GET',
            dataType: 'json',
            success: function(foto) {
                if (foto) {
                    $('#contenedor-ajax').empty().append(
                        '<img src="' + foto.ruta + '" class="img-sustituida" alt="' + foto.nombre + '">' +
                        '<div class="overlay-nombre">' + foto.nombre + '</div>'
                    );
                } else {
                    $('#contenedor-ajax').html('<div class="cargando">Imagen no encontrada.</div>');
                }
                cargando = false;
            },
            error: function() {
                $('#contenedor-ajax').html('<div class="cargando">Error al cargar imagen.</div>');
                cargando = false;
            }
        });
    }

    $('#btn-next').click(function() {
        if (listaIds.length === 0) return;
        indiceActual = (indiceActual + 1) % listaIds.length;
        cargarImagen(indiceActual);
    });

    $('#btn-prev').click(function() {
        if (listaIds.length === 0) return;
        indiceActual = (indiceActual - 1 + listaIds.length) % listaIds.length;
        cargarImagen(indiceActual);
    });

    cargarLista();
});
</script>
</body>
</html>
