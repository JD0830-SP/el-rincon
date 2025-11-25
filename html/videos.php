<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
    crossorigin="anonymous" referrerpolicy="no-referrer">

    <link rel="stylesheet" href="css/videos.css">
</head>
<body>

    <header>
        <div class="contenido-header">
            <h1>El Rincon</h1>

            <nav id="nav">
                <ul id="links">
                    <li><a href="index1.php" onclick="seleccionar(this)">INICIO</a></li>
                    <li><a href="videos.php" onclick="seleccionar(this)">Videos</a></li>
                    <li><a href="biblioteca.php" onclick="seleccionar(this)">Biblioteca</a></li>
                    <li><a href="login.php" onclick="seleccionar(this)">Login</a></li>
                </ul>
            </nav>

            <div class="icono-nav" onclick="responsiveMenu()">
                <i class="fa-solid fa-bars"></i>
            </div>
        </div>
    </header>
    <section id="videos">
        
    </section>

    <script src="js/videos.js"></script>
</body>
</html>
