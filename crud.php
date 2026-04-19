<?php
    include "db.php";

    class Crud extends Conexion {

        public function guardar($nombre, $persona, $fecha, $entrada){
            $conexion = parent::conectar();
            $sql = "INSERT INTO visitas (nombre_completo, persona_visitada, fecha, hora_entrada)
                    VALUES ('$nombre','$persona','$fecha','$entrada')";
            return mysqli_query($conexion, $sql);
        }

        public function mostrar(){
            $conexion = parent::conectar();
            $sql = "SELECT * FROM visitas";
            $respuesta = mysqli_query($conexion, $sql);
            return mysqli_fetch_all($respuesta, MYSQLI_ASSOC);
        }

        public function eliminar($id){
            $conexion = parent::conectar();
            $sql = "DELETE FROM visitas WHERE id='$id'";
            return mysqli_query($conexion, $sql);
        }

        public function obtener($id){
            $conexion = parent::conectar();
            $sql = "SELECT * FROM visitas WHERE id='$id'";
            $respuesta = mysqli_query($conexion, $sql);
            return mysqli_fetch_assoc($respuesta);
        }

        public function actualizar($id, $nombre, $persona, $fecha, $entrada, $salida){
        $conexion = parent::conectar();
        $sql = "UPDATE visitas 
                SET nombre_completo='$nombre',
                    persona_visitada='$persona',
                    fecha='$fecha',
                    hora_entrada='$entrada',
                    hora_salida='$salida'
                WHERE id='$id'";
        return mysqli_query($conexion, $sql);
        }
    }
?>