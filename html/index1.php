<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="css/estilo.css">
    <link rel="icon" href="icono/Smart.jpg">
</head>
<body>

    <section id="Inicio">
        <div class="contenido">

            <header>
                <div class="contenido-header">

                    <h1>El Rincón</h1>

                    <nav id="nav" class="secciones">
                        <ul id="links">
                            <li><a href="#Inicio" onclick="seleccionar(this)">Inicio</a></li>
                            <li><a href="videos.php" onclick="seleccionar(this)">Videos</a></li>
                            <li><a href="Biblioteca.php" onclick="seleccionar(this)">Biblioteca</a></li>

                            <li class="iconos">
                                <a href="entrar.html" onclick="seleccionar(this)">
                                    <i class="fas fa-user"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>

                    <div class="icono-nav" onclick="responsiveMenu()">
                        <i class="fa-solid fa-bars"></i>
                    </div>

                </div>
            </header>

            <div class="presentacion">
                <p class="bienvenidos">Bienvenidos</p>
                <h2>AL <span>Rincón</span>, el mejor lugar para estudiar</h2>
                <p class="descripcion">
                    En este sitio podrás visualizar diferentes tipos de videos explicados por expertos.
                </p>
            </div>

        </div>
    </section>

    <script src="js/index.js"></script>
</body>
</html>