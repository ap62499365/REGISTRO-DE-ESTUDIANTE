<?php
include 'conexion.php';

$query = "SELECT * FROM alumno";
$resultado = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Listado</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<header>
<div class="logo"><a href="#">MOLIDATA</a></div>

<nav>
<ul class="menu">
<li><a href="index.php">Inicio</a></li>
<li><a href="registro.php">Registro</a></li>
</ul>
</nav>
</header>

<h2>LISTADO DE ALUMNOS</h2>

<table class="tabla-alumnos">
     <table border="1" cellpadding="10">
<tr>
        <th>DNI</th>
        <th>Apellidos</th>
        <th>Nombres</th>
        <th>Carrera</th>
        <th>Ciclo</th>
        <th>Correo</th>
        <th>Acción</th>
</tr>

<?php while($fila = mysqli_fetch_assoc($resultado)) { ?>

<tr>
<td><?php echo $fila['dni']; ?></td>
<td><?php echo $fila['apellidos']; ?></td>
<td><?php echo $fila['nombres']; ?></td>
<td><?php echo $fila['carrera']; ?></td>
<td><?php echo $fila['ciclo']; ?></td>
<td><?php echo $fila['email']; ?></td>

<td>
<a class="btn-editar" href="editar.php?id=<?php echo $fila['alumno_id']; ?>">UP</a>
<a class="btn-eliminar" href="eliminar.php?id=<?php echo $fila['alumno_id']; ?>"
onclick="return confirm('¿Eliminar este alumno?')">X</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>