<?php

class Parametro{
    public static function obtener(){
        require_once __DIR__ . "/../config/database.php";
        $conn = Database::conectar();
        $sql = "SELECT * FROM parametros LIMIT 1";
        $resultado = $conn->query($sql);

        return $resultado->fetch_assoc();
    }
}
?>