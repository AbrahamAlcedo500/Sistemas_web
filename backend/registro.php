<?php

/* Incluir archivo de conexión */
include "Conexion.php";

/* Clase Estudiante */
class Estudiante{

    /* Atributo nombre */
    public $nombre;

    /* Constructor */
    public function __construct($nombre){

        $this->nombre = $nombre;

    }

    /* Método para guardar estudiante */
    public function guardar($conexion){

        /* Consulta INSERT */
        $sql = "INSERT INTO estudiantes(nombre)
                VALUES('$this->nombre')";

        /* Ejecutar consulta */
        $conexion->query($sql);

        /* Mensaje de confirmación */
        return "Estudiante guardado";

    }

}

/* Crear objeto conexión */
$bd = new Conexion();

/* Crear objeto estudiante con dato recibido */
$e = new Estudiante($_POST["nombre"]);

/* Guardar y mostrar mensaje */
echo $e->guardar($bd->conexion);

/* Cerrar conexión */
$bd->cerrar();

?>