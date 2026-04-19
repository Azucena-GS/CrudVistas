<?php
    include "crud.php";
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $persona = $_POST['persona'];
    $fecha = $_POST['fecha'];
    $entrada = $_POST['entrada'];
    $salida = isset($_POST['salida']) ? $_POST['salida'] : NULL;
    $crud = new Crud();
    $respuesta = $crud->actualizar($id, $nombre, $persona, $fecha, $entrada, $salida);
    if($respuesta){
        header("Location: index.php");
    }else{
        echo "Error al actualizar";
    }
?>