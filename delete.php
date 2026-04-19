<?php
    include "crud.php";
    $id = $_GET['id'];
    $crud = new Crud();
    $respuesta = $crud->eliminar($id);
    if($respuesta){
        header("Location: index.php");
    }else{
        echo "Error al eliminar";
    }
?>