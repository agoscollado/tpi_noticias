<?php

    session_start();
    require_once "../logica/noticia.php";

    $id = $_GET["id"];
    $estado = $_GET["estado"];

    if(
        $estado == noticia::PUBLICADA &&
        $_SESSION["usuario"]["rol"] != "VALIDADOR"
    ){
        die("Solo un validador puede publicar");
    }

    $noticia = noticia::obtenerPorId($id);
    $noticia->cambiarEstado($estado);

    header("Location: ../pantallas/index.php");

?>