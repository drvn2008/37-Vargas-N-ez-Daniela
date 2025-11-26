<?php
$conexion = new mysqli("localhost", "root", "", "base_de_datos");

$id = $_GET['id'];
$sql = "SELECT * FROM usuarios WHERE id = $id";
$result = $conexion->query($sql);
$usuario = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2 class="text-center mb-4">Editar registro #<?= $id ?></h2>

<form action="actualizar.php" method="POST">

    <input type="hidden" name="id" value="<?= $usuario['id']; ?>">

    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" class="form-control" name="nombre" value="<?= $usuario['nombre']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Correo</label>
        <input type="email" class="form-control" name="correo" value="<?= $usuario['email']; ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Mensaje</label>
        <textarea class="form-control" name="mensaje" rows="4" required><?= $usuario['mensaje']; ?></textarea>
    </div>

    <button class="btn btn-primary">Guardar cambios</button>
    <a href="mostrar.php" class="btn btn-secondary">Cancelar</a>

</form>

</body>
</html>
