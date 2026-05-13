<?php

class Usuario {
    public $id;
    public $nombre;
    public $email;
    public $password;
    public $es_editor;
    public $es_validador;

    public function esEditor(){
        return $this->es_editor == 1;
    }

    public function esValidador(){
        return $this->es_validador == 1;
    }

    public static function obtenerPorId($id){

        require_once __DIR__ . "/../config/database.php";
        $conn = Database::conectar();
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        return $resultado->fetch_object("Usuario");
    }
}

?>