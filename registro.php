<?php
include 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Estudiante</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="logo">
        <a href="#">MOLIDATA</a>
    </div>

    <nav>
        <ul class="menu">
            <li><a href="index.php">Inicio</a></li>
            <li><a href="listado.php">Listado</a></li>
        </ul>
    </nav>
</header>

<section>
    <form action="ingresar.php" method="POST">

        <div class="caja-titulo">
            <h2>REGISTRO DE ESTUDIANTE</h2>
            <p>Complete todos los campos para registrar al estudiante</p>
        </div>

        <div class="contenedor-formulario">

            <div class="columna">

                <div class="grupo-campo">
                    <label>DNI</label>
                    <input type="text" name="dni" class="campo"
                           pattern="[0-9]{8}" required>
                </div>

                <div class="grupo-campo">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="campo" required>
                </div>

                <div class="grupo-campo">
                    <label>Nombres</label>
                    <input type="text" name="nombres" class="campo" required>
                </div>

                <div class="grupo-campo">
                    <label>Fecha de nacimiento</label>
                    <input type="date" name="nacimiento" class="campo" required>
                </div>

                <div class="grupo-campo">
                    <label>Dirección</label>
                    <input type="text" name="direccion" class="campo">
                </div>

            </div>

            <div class="columna">

                <div class="grupo-campo">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="campo"
                           pattern="[0-9]+" required>
                </div>

                <div class="grupo-campo">
                    <label>Carrera</label>
                    <select name="carrera" class="campo" required>
                        <option value="">Seleccione</option>
                        <option value="CONTABILIDAD">CONTABILIDAD</option>
                        <option value="ADMINISTRACION">ADMINISTRACION</option>
                        <option value="APSTI">APSTI</option>
                    </select>
                </div>

                <div class="grupo-campo">
                    <label>Ciclo</label>
                    <select name="ciclo" class="campo" required>
                        <option value="">Seleccione</option>
                        <option value="1">I</option>
                        <option value="2">II</option>
                        <option value="3">III</option>
                        <option value="4">IV</option>
                        <option value="5">V</option>
                        <option value="6">VI</option>
                    </select>
                </div>

                <div class="grupo-campo">
                    <label>Sexo</label>
                    <select name="sexo" class="campo" required>
                        <option value="">Seleccione</option>
                        <option value="M">M</option>
                        <option value="F">F</option>
                    </select>
                </div>

                <div class="grupo-campo">
                    <label>Correo Electrónico</label>
                    <input type="email" name="correo" class="campo" required>
                </div>

            </div>

        </div>

        <div class="contenedor-boton">
            <input type="submit" value="GUARDAR" class="boton-guardar">
        </div>

    </form>
</section>

</body>
</html>