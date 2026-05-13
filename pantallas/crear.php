<?php

    session_start();
    if(
        !isset($_SESSION["usuario"])
    ){
        die("Debe iniciar sesión");
    }

    if(
        !in_array(
            "Editor",
            $_SESSION["usuario"]["roles"]
        )
    ){
        die("Solo un editor puede crear noticias");
    }
    
    require_once "../logica/noticia.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $noticia = new noticia();

        $noticia->titulo = $_POST["titulo"];
        $noticia->descripcion = $_POST["descripcion"];
        $noticia->estado = noticia::BORRADOR;
        $noticia->fecha_creacion = date("Y-m-d H:i:s");
        $noticia->fecha_publicacion = null;
        $noticia->id_autor = $_SESSION["usuario"]["id"];

        if($noticia->guardar()){
            echo "Noticia guardada correctamente";
        }else{
            echo "Error al guardar";
        }
    }

    ?>

    <link rel="stylesheet" href="../stylos/css/style.css">
    <h1>Crear noticia</h1>
    <form method="POST">

        <label>Titulo</label>
        <br>
        <input type="text" name="titulo">
        <br><br>
        <label>Descripcion</label>
        <br>
        <textarea name="descripcion"></textarea>
        <br><br>

        <button type="submit">
            Guardar
        </button>

        <br><br>
        <a href="../pantallas/index.php">Volver</a>

</form>