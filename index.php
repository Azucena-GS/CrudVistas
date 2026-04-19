<?php
    include "crud.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado</title>
</head>
<body>
    <h2>Lista de visitas</h2>
    <a href="create.php">Nueva visita</a>
    <br><br>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Visitado</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Editar</th>
            <th>Eliminar</th>
        </tr>
        <?php
            $crud = new Crud();
            $datos = $crud->mostrar();

            foreach ($datos as $dato):
                $id = $dato['id'];
        ?>

        <tr>
            <td><?php echo $dato['id']; ?></td>
            <td><?php echo $dato['nombre_completo']; ?></td>
            <td><?php echo $dato['persona_visitada']; ?></td>
            <td><?php echo $dato['fecha']; ?></td>

            <td>
                <?php
                    if($dato['hora_salida'] == NULL){
                        echo "Dentro";
                    }else{
                        echo "Fuera";
                    }
                ?>
            </td>

            <td>
                <a href="edit.php?id=<?php echo $id; ?>">Editar</a>
            </td>

            <td>
                <a href="delete.php?id=<?php echo $id; ?>" 
                onclick="return confirm('¿Deseas Eliminarlo?')">Eliminar</a>
            </td>
        </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>