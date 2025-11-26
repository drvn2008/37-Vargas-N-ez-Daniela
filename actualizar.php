<?php
$conexion = new mysqli("localhost", "root", "", "base_de_datos");

// Recibir datos
$id      = $_POST['id'];
$nombre  = $_POST['nombre'];
$email   = $_POST['correo'];
$mensaje = $_POST['mensaje'];

$sql = "UPDATE usuarios 
        SET nombre='$nombre', email='$email', mensaje='$mensaje'
        WHERE id=$id";

if ($conexion->query($sql)) {
    echo "<script>
        alert('Registro actualizado correctamente');
        window.location = 'mostrar.php';
    </script>";
} else {
    echo "Error al actualizar: " . $conexion->error;
}

$conexion->close();
?>
