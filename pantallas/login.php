<?php

    session_start();
    require_once "../config/database.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $email = $_POST["email"];
        $conn = Database::conectar();
        $sql = "
            SELECT
                usuarios.id,
                usuarios.nombre,
                roles.nombre AS rol
            FROM usuarios

            INNER JOIN usuario_roles
            ON usuarios.id = usuario_roles.id_usuario

            INNER JOIN roles
            ON roles.id = usuario_roles.id_rol

            WHERE usuarios.email = ?
        ";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if($resultado->num_rows > 0){
            $roles = [];
            $usuario = null;

            while($fila = $resultado->fetch_assoc()){
                $usuario = [
                    "id" => $fila["id"],
                    "nombre" => $fila["nombre"]
                ];
                $roles[] = $fila["rol"];
            }

            $usuario["roles"] = $roles;
            $_SESSION["usuario"] = $usuario;

            header("Location: index.php");
            exit;

        }else{
            echo "Usuario no encontrado";
        }
    }
    ?>

    <link rel="stylesheet" href="../stylos/css/style.css">
    <h1>Login</h1>
    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required>
        <button type="submit">
            Ingresar
        </button>

</form>