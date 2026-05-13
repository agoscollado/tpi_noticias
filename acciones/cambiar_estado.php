<?php

    session_start();
    if(!isset($_SESSION["usuario"])){
        header("Location: login.php");
        exit;
    }
    
    require_once "../logica/noticia.php";

    $id = $_GET["id"];
    $estado = $_GET["estado"];

    if(
        $estado == noticia::PUBLICADA &&
        !in_array(
            "Validador",
            $_SESSION["usuario"]["roles"]
        )
    ){
        die("Solo un validador puede publicar");
    }

    $noticia = noticia::obtenerPorId($id);
    $noticia->cambiarEstado($estado);

    header("Location: ../pantallas/index.php");

exit;