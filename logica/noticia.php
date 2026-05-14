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
                
                require_once __DIR__ . "/usuario.php";

                $usuario = Usuario::obtenerPorId($this->id_autor);
                
                if(!$usuario->esEditor()){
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
            // Guardar historial de creacion

            $this->guardarHistorial(
                "CREACION",
                "",
                $this->estado
            );
            return true;

            }

            public function editar($titulo, $descripcion){
                // no permitir editar publicadas o expiradas

                if(
                    $this->estado == self::PUBLICADA ||
                    $this->estado == self::EXPIRADA ||
                    $this->estado == self::ANULADA
                ){
                    die("No editable");
                }

                 // Validar titulo
                if(
                    strlen($titulo) < 10 ||
                    strlen($titulo) > 100
                ){
                    die("El titulo debe tener entre 10 y 100 caracteres");
                }

                // Validar descripcion
                if(strlen($descripcion) < 50){
                    die("La descripcion debe tener al menos 50 caracteres");
                }

                require_once __DIR__ . "/../config/database.php";
                $conn = Database::conectar();

                // Validar titulo duplicado publicado
                $sql = "
                    SELECT id
                    FROM noticias
                    WHERE titulo = ?
                    AND estado = 'PUBLICADA'
                    AND id != ?
                ";

                $stmtValidar = $conn->prepare($sql);

                $stmtValidar->bind_param(
                    "si",
                    $titulo,
                    $this->id
                );

                $stmtValidar->execute();
                $resultado = $stmtValidar->get_result();

                if($resultado->num_rows > 0){
                    die("Ya existe una noticia publicada con ese titulo");
                }

                // estado nuevo
                $nuevoEstado = $this->estado;
                // si estaba en corrección vuelve a borrador

                if($this->estado == self::CORRECCION){
                    $nuevoEstado = self::BORRADOR;
                }
                $stmt = $conn->prepare("
                    UPDATE noticias
                    SET titulo = ?, descripcion = ?, estado = ?
                    WHERE id = ?
                ");
                $stmt->bind_param(
                    "sssi",
                    $titulo,
                    $descripcion,
                    $nuevoEstado,
                    $this->id
                );

                $stmt->execute();
                // guardar historial si cambió el estado
                if($this->estado != $nuevoEstado){
                    $this->guardarHistorial(
                        "EDICION",
                        $this->estado,
                        $nuevoEstado
                    );
                }

                // actualizar objeto
                $this->titulo = $titulo;
                $this->descripcion = $descripcion;
                $this->estado = $nuevoEstado;
            }

            public function guardarHistorial($accion, $anterior, $nuevo){
            if(session_status() == PHP_SESSION_NONE){
                session_start();
            }
            require_once __DIR__ . "/../config/database.php";

            $conn = Database::conectar();
            $stmt = $conn->prepare("
                INSERT INTO historial
                (id_usuario, id_noticia, estado_anterior, estado_nuevo,accion, fecha)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $fecha = date("Y-m-d H:i:s");
            $idUsuario = null;
            if(isset($_SESSION["usuario"])){
                $idUsuario = $_SESSION["usuario"]["id"];
            }

            $stmt->bind_param(
                "iissss",
                $idUsuario,
                $this->id,
                $anterior,
                $nuevo,
                $accion,
                $fecha
            );

            $stmt->execute();
        }
            public function cambiarEstado($nuevoEstado){
            if($this->estado == self::EXPIRADA){
                die("La noticia está expirada");
            }

            // Solo permitir PUBLICADA -> EXPIRADA

            if(
                $this->estado == self::PUBLICADA &&
                $nuevoEstado != self::EXPIRADA
            ){
                die("No puede modificarse");
            }

            $permitido = false;

            switch($this->estado){
                case self::BORRADOR:
                    if(
                        $nuevoEstado == self::VALIDACION ||
                        $nuevoEstado == self::ANULADA
                    ){
                        $permitido = true;
                    }
                break;

                case self::VALIDACION:

                    if(
                        $nuevoEstado == self::PUBLICADA ||
                        $nuevoEstado == self::CORRECCION
                    ){
                        $permitido = true;
                    }
                break;

                case self::CORRECCION:
                    if(
                        $nuevoEstado == self::BORRADOR ||
                        $nuevoEstado == self::VALIDACION
                    ){
                        $permitido = true;
                    }
                break;

                case self::PUBLICADA:
                    if($nuevoEstado == self::EXPIRADA){
                        $permitido = true;
                    }
                break;
            }

            if(!$permitido){
                die("Cambio de estado inválido");
            }

            $estadoAnterior = $this->estado;
            $this->estado = $nuevoEstado;

            require_once __DIR__ . "/../config/database.php";
            $conn = Database::conectar();

            if($nuevoEstado == self::PUBLICADA){

            // Validar titulo antes de publicar
            if(
                strlen($this->titulo) < 10 ||
                strlen($this->titulo) > 100
            ){
                die("Titulo invalido para publicar");
            }

            // Validar descripcion antes de publicar
            if(strlen($this->descripcion) < 50){
                die("Descripcion invalida para publicar");
            }
            
            // Validar titulo duplicado publicado
            $sql = "
                SELECT id
                FROM noticias
                WHERE titulo = ?
                AND estado = 'PUBLICADA'
                AND id != ?
            ";

            $stmtValidar = $conn->prepare($sql);

            $stmtValidar->bind_param(
                "si",
                $this->titulo,
                $this->id
            );

            $stmtValidar->execute();

            $resultado = $stmtValidar->get_result();

            if($resultado->num_rows > 0){
                die("Ya existe una noticia publicada con ese titulo");
            }

            // Asignar fecha de publicacion
            $this->fecha_publicacion = date("Y-m-d H:i:s");
        }

            $stmt = $conn->prepare("
                UPDATE noticias
                SET estado = ?, fecha_publicacion = ?
                WHERE id = ?
            ");

            $stmt->bind_param(
                "ssi",
                $this->estado,
                $this->fecha_publicacion,
                $this->id
            );

            $stmt->execute();
            $this->guardarHistorial(
                "CAMBIO_ESTADO",
                $estadoAnterior,
                $nuevoEstado
            );
        }
                public static function listar(){
                    require_once __DIR__ . "/../config/database.php";
                    $conn = Database::conectar();

                    // expirar noticias automaticamente
                    require_once __DIR__ . "/parametro.php";
                    $parametros = Parametro::obtener();
                    $diasExpiracion = $parametros["dias_expiracion"];

                    // buscar noticias a expirar
                    $stmtBuscar = $conn->prepare("
                        SELECT *
                        FROM noticias
                        WHERE estado = ?
                        AND fecha_publicacion <= DATE_SUB(NOW(), INTERVAL ? DAY)
                    ");

                    $estadoPublicada = self::PUBLICADA;

                    $stmtBuscar->bind_param(
                        "si",
                        $estadoPublicada,
                        $diasExpiracion
                    );

                    $stmtBuscar->execute();
                    $resultadoExpirar = $stmtBuscar->get_result();

                    // expirar una por una
                    while($fila = $resultadoExpirar->fetch_object("noticia")){

                        $fila->estado = self::EXPIRADA;

                        $stmtUpdate = $conn->prepare("
                            UPDATE noticias
                            SET estado = ?
                            WHERE id = ?
                        ");

                        $stmtUpdate->bind_param(
                            "si",
                            $fila->estado,
                            $fila->id
                        );

                        $stmtUpdate->execute();

                        // Guardar historial

                        $fila->guardarHistorial(
                            "EXPIRACION_AUTOMATICA",
                            self::PUBLICADA,
                            self::EXPIRADA
                        );
                    }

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