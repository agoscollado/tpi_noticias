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
        die("Solo un editor puede editar noticias");
    }

    require_once "../logica/noticia.php";

    $id = $_GET["id"];

    $noticia = noticia::obtenerPorId($id);

    if(!$noticia){
        die("Noticia inexistente");
    }

    if(
    $noticia->estado == noticia::PUBLICADA ||
    $noticia->estado == noticia::EXPIRADA ||
    $noticia->estado == noticia::ANULADA
    ){
        die("La noticia no puede editarse");
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $noticia->editar(
            $_POST["titulo"],
            $_POST["descripcion"]
        );

        echo "Editado correctamente";
    }

    ?>

    <link rel="stylesheet" href="../stylos/css/style.css">
    <h1>Editar noticia</h1>
    <form method="POST">
        <input
            type="text"
            name="titulo"
            value="<?= $noticia->titulo ?>"
        >
        <br><br>
        <textarea name="descripcion"><?= $noticia->descripcion ?></textarea>
        <br><br>
        <button type="submit">
            Guardar cambios
        </button>

        <br><br>
        <a href="../pantallas/index.php">Volver</a>

</form>