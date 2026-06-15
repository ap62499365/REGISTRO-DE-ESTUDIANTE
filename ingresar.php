<?php
include 'conexion.php';

$dni = $_POST['dni'];
$apellidos = $_POST['apellidos'];
$nombres = $_POST['nombres'];
$nacimiento = $_POST['nacimiento'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$sexo = $_POST['sexo'];
$email = $_POST['correo'];
$carrera = $_POST['carrera'];
$ciclo = $_POST['ciclo'];

$query = "INSERT INTO alumno
(dni, apellidos, nombres, fecha_nacimiento, direccion, telefono, sexo, email, carrera, ciclo)
VALUES
('$dni', '$apellidos', '$nombres', '$nacimiento', '$direccion', '$telefono', '$sexo', '$email', '$carrera', '$ciclo')";

$resultado = mysqli_query($connection, $query);

if ($resultado) {
    echo "
    <script>
        alert('Estudiante registrado correctamente');
        window.location='registro.php';
    </script>";
} else {
    echo "Error: " . mysqli_error($connection);
}
?>