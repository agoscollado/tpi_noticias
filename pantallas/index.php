<?php

    session_start();
    if(!isset($_SESSION["usuario"])){
        header("Location: login.php");
        exit;
    }

    require_once "../logica/noticia.php";
    $noticias = noticia::listar();

?>
    <link rel="stylesheet" href="../stylos/css/style.css">
    <div class="container">
    <h1>Noticias</h1>
        <a href="crear.php">Crear noticia</a>
    <br><br>

    <table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Titulo</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>

    <?php while($fila = $noticias->fetch_assoc()) { ?>

    <tr>
        <td><?= $fila["id"] ?></td>
        <td><?= $fila["titulo"] ?></td>
        <td><?= $fila["estado"] ?></td>
        <td>
            <a href="editar.php?id=<?= $fila["id"] ?>">
                Editar
            </a>
            |
            <a href="historial.php?id=<?= $fila["id"] ?>">
                Historial
            </a>
            |
            <a href="../acciones/cambiar_estado.php?id=<?= $fila["id"] ?>&estado=LISTA_VALIDACION">
                Validar
            </a>
            |
            <a href="../acciones/cambiar_estado.php?id=<?= $fila["id"] ?>&estado=PUBLICADA">
                Publicar
            </a>
            |
            <a href="../acciones/cambiar_estado.php?id=<?= $fila["id"] ?>&estado=ANULADA">
                Anular
            </a>
        </td>
    </tr>

    <?php } ?>

    </table>
    </div>