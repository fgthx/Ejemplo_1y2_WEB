<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$baseDatos = "Tienda";
$conexion = new mysqli($servidor, $usuario, $contrasena, $baseDatos);
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
echo "Conexión exitosa <br>";
$sql="SELECT * FROM productos";
$resultado = $conexion->query($sql);
if ($resultado->num_rows > 0) {
    while($fila = $resultado->fetch_assoc()) {
        echo "ID: " . $fila["ID"]. " - Nombre: " . $fila["Nombre"]. " - Precio: " . $fila["Precio"]. "<br>";
    }
} else {
    echo "0 resultados";
}
$conexion->close();
?>