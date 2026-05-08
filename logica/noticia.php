<?php

    class noticia{
            public $id;
            public $titulo;
            public $descripcion;
            public $estado;
            public $fecha_creacion;
            public $fecha_publicacion;
            public $id_autor;

            const BORRADOR = "BORRADOR";
            const VALIDACION = "LISTA_VALIDACION";
            const CORRECCION = "PARA_CORRECCION";
            const PUBLICADA = "PUBLICADA";
            const EXPIRADA = "EXPIRADA";
            const ANULADA = "ANULADA";

            public function guardar () {
                require_once __DIR__ . "/../config/database.php";
                $conn = Database::conectar();

                if(strlen($this->titulo) < 10 || strlen($this->titulo) > 100){ //validacion de titulo
                    die("El titulo debe tener entre 10 y 100 caracteres");
                    }
                if(strlen($this->descripcion) < 50){ //validacion de descripcion
                    die("La descripcion debe tener al menos 50 caracteres");
                    }
                    
                //validacion de estado duplicado titulo
                $sql = "SELECT id FROM noticias 
                    WHERE titulo = ?
                    AND estado = 'PUBLICADA'";

                $stmtValidar = $conn->prepare($sql);
                $stmtValidar->bind_param("s", $this->titulo); //envia los valores reales
                $stmtValidar->execute();
                $resultado = $stmtValidar->get_result();

                if($resultado->num_rows > 0){ //cuenta cuantas filas devuelve la consulta
                    die("Ya existe una noticia publicada con ese titulo");
                }
                
                if($this->id_autor != 1){
                    die("Solo un editor puede crear noticias");
                }

                $stmt = $conn->prepare("INSERT INTO noticias (titulo, descripcion, estado, fecha_creacion, fecha_publicacion, id_autor) VALUES (?, ?, ?, ?, ?, ?)");

                $stmt->bind_param(
                "sssssi",
                $this->titulo,
                $this->descripcion,
                $this->estado,
                $this->fecha_creacion,
                $this->fecha_publicacion,
                $this->id_autor
            );

            $stmt->execute();
            $this->id = $conn->insert_id;
            return true;

            }

            public function editar($titulo, $descripcion){ //bloquear edicion si esta publicada o expirada

            if($this->estado == self::PUBLICADA || $this->estado == self::EXPIRADA){
                die("No editable");
            }

            $this->titulo = $titulo;
            $this->descripcion = $descripcion;

            }

            public function guardarHistorial($anterior, $nuevo){
                require_once __DIR__ . "/../config/database.php";
                $conn = Database::conectar();

                $stmt = $conn->prepare("
                    INSERT INTO historial
                    (id_usuario, id_noticia, estado_anterior, estado_nuevo, fecha)
                    VALUES (?, ?, ?, ?, ?)
                ");

                $fecha = date("Y-m-d H:i:s");

                $stmt->bind_param(
                    "iisss",
                    $this->id_autor,
                    $this->id,
                    $anterior,
                    $nuevo,
                    $fecha
                );

                $stmt->execute();
            }
            public function cambiarEstado($nuevoEstado){
                    if($this->estado == self::PUBLICADA){
                    die("No puede modificarse");
                    }

                    $estadoAnterior = $this->estado;
                    $this->estado = $nuevoEstado;

                    // Si el nuevo estado es PUBLICADA, se establece la fecha de publicación
                    if($nuevoEstado == self::PUBLICADA){
                        $this->fecha_publicacion = date("Y-m-d H:i:s");
                    }

                    require_once __DIR__ . "/../config/database.php";
                    $conn = Database::conectar();
                    $stmt = $conn->prepare("
                        UPDATE noticias
                        SET estado = ?
                        WHERE id = ?
                    ");

                    $stmt->bind_param("si", $this->estado, $this->id);

                    $stmt->execute();

                    $this->guardarHistorial($estadoAnterior, $nuevoEstado);
                }

                public static function listar(){
                    require_once __DIR__ . "/../config/database.php";
                    $conn = Database::conectar();
                    $sql = "SELECT * FROM noticias";
                    $resultado = $conn->query($sql);
                    
                    return $resultado;
                }

                public static function obtenerPorId($id){
                    require_once __DIR__ . "/../config/database.php";
                    $conn = Database::conectar();

                    $stmt = $conn->prepare("
                        SELECT * FROM noticias
                        WHERE id = ?
                    ");

                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $resultado = $stmt->get_result();

                    return $resultado->fetch_object("noticia");
                }
    }
?>