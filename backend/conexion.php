<?php

/* Clase para conectar con la base de datos */
class Conexion{

    /* Atributo conexión */
    public $conexion;

    /* Constructor */
    public function __construct(){

        try{

            /* Crear conexión con MySQL */
            $this->conexion = new mysqli(
                "localhost",
                "root",
                "",
                "sistema_web"
            );

            /* Verificar error */
            if($this->conexion->connect_error){

                throw new Exception(
                    "Error de conexión a la base de datos"
                );

            }

        }catch(Exception $e){

            /* Mostrar mensaje de error */
            echo $e->getMessage();

        }

    }

    /* Método para cerrar conexión */
    public function cerrar(){

        $this->conexion->close();

    }

}

?>