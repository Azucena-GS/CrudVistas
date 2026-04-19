<?php
    include "crud.php";

    $nombre = $_POST["nombre"];
    $persona = $_POST["persona"];
    $fecha = $_POST["fecha"];
    $entrada = date('H:i:s');

    $crud = new Crud();

    if($crud->guardar($nombre, $persona, $fecha, $entrada)){
        header("location:index.php");
    }else{
        echo "No se guardo";
    }
?>