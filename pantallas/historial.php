<?php

    session_start();
    if(!isset($_SESSION["usuario"])){
        header("Location: login.php");
        exit;
    }

    require_once "../config/database.php";
    $conn = Database::conectar();

    $id = $_GET["id"];

    $stmt = $conn->prepare("
        SELECT * FROM historial
        WHERE id_noticia = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();

    ?>

    <link rel="stylesheet" href="../stylos/css/style.css">
    <h1>Historial</h1>
    <table border="1" cellpadding="10">

    <tr>
        <th>Estado anterior</th>
        <th>Estado nuevo</th>
        <th>Fecha</th>
    </tr>

    <?php while($fila = $resultado->fetch_assoc()) { ?>

    <tr>
        <td><?= $fila["estado_anterior"] ?></td>
        <td><?= $fila["estado_nuevo"] ?></td>
        <td><?= $fila["fecha"] ?></td>
    </tr>

    <br><br>
    <a href="../pantallas/index.php">Volver</a>

    <?php } ?>

</table>