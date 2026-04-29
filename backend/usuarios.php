<?php

/* Incluir archivo de conexión */
include "Conexion.php";

/* Clase Usuario */
class Usuario{

    /* Atributo nombre */
    public $nombre;

    /* Constructor */
    public function __construct($nombre){

        $this->nombre = $nombre;

    }

}

/* Crear objeto conexión */
$bd = new Conexion();

/* Consulta SQL */
$sql = "SELECT nombre FROM usuarios";

/* Ejecutar consulta */
$resultado = $bd->conexion->query($sql);

/* Arreglo para guardar usuarios */
$lista = [];

/* Recorrer resultados */
while($fila = $resultado->fetch_assoc()){

    /* Crear objeto Usuario y guardarlo */
    $lista[] = new Usuario($fila["nombre"]);

}

/* Convertir arreglo a JSON */
echo json_encode($lista);

/* Cerrar conexión */
$bd->cerrar();

?>