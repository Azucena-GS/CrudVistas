<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registar visita</title>
</head>
<body>
    <h2>Registrar Visita</h2>
    <form action="store.php" method="POST">
    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" id="nombre" placeholder="nombre">
    <br>
    <label for="persona">Persona visitada</label>
    <input type="text" name="persona" id="persona" placeholder="persona">
    <br>
    <label for="fecha">Fecha</label>
    <input type="date" name="fecha" id="fecha">
    <br>

    <button>Enviar</button>

</form>
    <br>
    <a href="index.php">Ver lista</a>
    
</body>
</html>
