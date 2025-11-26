<?php
// Mostrar errores para depuración
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión
$conexion = new mysqli("localhost", "root", "", "base_de_datos");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Recibir datos del formulario
$nombre  = $_POST['nombre'] ?? '';
$email   = $_POST['correo'] ?? ''; // <-- aquí está el cambio
$mensaje = $_POST['mensaje'] ?? '';

// Insertar datos
$sql = "INSERT INTO usuarios (nombre, email, mensaje)
        VALUES ('$nombre', '$email', '$mensaje')";

if ($conexion->query($sql)) {
    echo "<script>
        alert('Datos guardados correctamente');
        window.location='mostrar.php';
    </script>";
} else {
    echo 'Error al guardar: ' . $conexion->error;
}

$conexion->close();
?>
