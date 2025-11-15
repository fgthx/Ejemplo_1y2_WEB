<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "Tienda";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'];
    $ID = isset($_POST['ID']) ? $_POST['ID'] : null;
    $Nombre = $_POST['Nombre'];
    $Precio = $_POST['Precio'];

    switch ($accion) {
        case 'insertar':
            $stmt = $conn->prepare("INSERT INTO productos (Nombre, Precio) VALUES (?, ?)");
            $stmt->bind_param("ss", $Nombre, $Precio);
            $stmt->execute();
            echo "Producto insertado correctamente";
            break;
        case 'actualizar':
            if ($ID) {
                $stmt = $conn->prepare("UPDATE productos SET Nombre = ?, Precio = ? WHERE ID = ?");
                $stmt->bind_param("ssi", $Nombre, $Precio, $ID);
                $stmt->execute();
                echo "Producto actualizado correctamente";
            } else {
                echo "ID requerido para actualizar";
            }
            break;
        case 'borrar':
            if ($ID) {
                $stmt = $conn->prepare("DELETE FROM productos WHERE ID = ?");
                $stmt->bind_param("i", $ID);
                $stmt->execute();
                echo "Producto borrado correctamente";
            } else {
                echo "ID requerido para borrar";
            }
            break;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT * FROM productos");
    echo "<h2>Lista de Productos</h2><ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>ID: " . $row['ID'] . " - Nombre: " . $row['Nombre'] . " - Precio: " . $row['Precio'] . "</li>";
    }
    echo "</ul>";
}

$conn->close();
?>
