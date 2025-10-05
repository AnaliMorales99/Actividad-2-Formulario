<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Resultados de datos!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dive2">
        <h1>Resultados</h1>
        <img src="Micky.jpg" alt="Caricatura de Micky" width="250">
        <h2>¡Bien Hecho!</h2>

        <?php
        if(isset($_POST['nombre'])){
            $nombre = $_POST['nombre'];
            echo "<p>Nombre ingresado: $nombre</p>";
        }
        if(isset($_POST['email'])){
            $email = $_POST['email'];
            echo "<p>Email ingresado: $email</p>";
        }
        ?>
    </div>

    <script src="app.js"></script>
    <script>
        mostrarPopup();
    </script>
</body>
</html>