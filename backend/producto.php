<?php

/* Iniciar sesión para guardar carrito */
session_start();

/* Incluir conexión */
include "Conexion.php";

/* Clase Producto */
class Producto{

    public $nombre;
    public $precio;

    public function __construct($nombre,$precio){

        $this->nombre = $nombre;
        $this->precio = $precio;

    }

}

/* Crear conexión */
$bd = new Conexion();

/* Si no existe carrito */
if(!isset($_SESSION["carrito"])){

    $_SESSION["carrito"] = [];

}

/* Si la solicitud es POST */
if($_SERVER["REQUEST_METHOD"] == "POST"){

    /* Agregar producto */
    if($_POST["accion"] == "agregar"){

        $producto = new Producto(
            $_POST["nombre"],
            $_POST["precio"]
        );

        $_SESSION["carrito"][] = $producto;

        $lista = "";
        $total = 0;

        foreach($_SESSION["carrito"] as $p){

            $lista .= $p->nombre . " $" . $p->precio . "<br>";

            $total += $p->precio;

        }

        echo json_encode([
            "lista" => $lista,
            "total" => $total
        ]);

    }

    /* Pagar carrito */
    if($_POST["accion"] == "pagar"){

        $_SESSION["carrito"] = [];

        echo "Pago realizado correctamente";

    }

}else{

    /* Mostrar productos */
    $sql = "SELECT nombre, precio FROM productos";

    $resultado = $bd->conexion->query($sql);

    while($fila = $resultado->fetch_assoc()){

        echo $fila["nombre"] . " $" . $fila["precio"] .
        ' <button onclick="agregar(\'' .
        $fila["nombre"] . '\',' .
        $fila["precio"] .
        ')">Agregar</button><br>';

    }

}

/* Cerrar conexión */
$bd->cerrar();

?>