<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../damian/style.css">
    <title>Curso de PHP - 5to laboratorio</title>
</head>
<header>
    <h1>Little Caesars - Curso de PHP - 5to laboratorio</h1>
</header>
<body>
    <p>Crear un formulario con los siguientes campos: nombre, apellido, correo electronico y contrasena. Al enviar el formulario, mostrar un mensaje de bienvenida que incluya el nombre del usuario.</p>

    <div>
        <!-- Formulario de datos -->
        <form action="welcome.php" method="post">
            <label for="nombre">Nombre :</label>
            <input type="text" id="nombre" name="nombre" placeholder="Ingrese su nombre" required><br><br>

            <label for="apellido">Apellido :</label>
            <input type="text" id="apellido" name="apellido">
        
            <label for="email">Correo electronico :</label>
            <input type="email" id="email" name="email" required><br><br>

            <label for="password">Contraseña :</label>
            <input type="password" id="password" name="password" required><br><br>

            <input type="submit" value="Enviar">
        </form>
    </div>


    <script src="script.js"></script>
</body>
</html>