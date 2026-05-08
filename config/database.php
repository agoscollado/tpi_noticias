<?php
    class Database {
        public static function conectar(){
            $conexion = new mysqli("localhost", "root", "", "noticias_tp");
            if($conexion->connect_error) {
                die("Error de conexion: " . $conexion->connect_error);
            }
            return $conexion;
        }
    }
?>