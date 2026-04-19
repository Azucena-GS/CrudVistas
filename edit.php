<?php
    include "crud.php";

    $crud = new Crud();

    $id = $_GET['id']; // recibe el id
    $datos = $crud->obtener($id); // obtiene datos
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar</title>
</head>
<body>

<h2>Editar Visita</h2>

<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?php echo $datos['nombre_completo']; ?>">
    <br>

    <label>Persona visitada</label>
    <input type="text" name="persona" value="<?php echo $datos['persona_visitada']; ?>">
    <br>

    <label>Fecha</label>
    <input type="date" name="fecha" value="<?php echo $datos['fecha']; ?>">
    <br>

    <label>Hora entrada</label>
    <input type="time" name="entrada" value="<?php echo $datos['hora_entrada']; ?>">
    <br>

    <?php if($datos['hora_salida'] == NULL){ ?>
        <label>Hora salida</label>
        <input type="time" name="salida">
        <br>
    <?php } ?>

    <button>Actualizar</button>

</form>

<br>
<a href="index.php">Volver</a>

</body>
</html>