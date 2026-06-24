<?php
include 'conexion.php';

if ($_POST) {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nombre = $_POST['nombre'];
    $sql = "INSERT INTO clientes (email, password, nombre) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $email, $password, $nombre);
    if ($stmt->execute()) {
        $exito = "Registro exitoso. <a href='login.php'>Iniciar sesión</a>";
    } else {
        $error = "Error: el email ya existe.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Travel Together</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <nav id="header">
            <div id="headerizquierda">
                <a href="index.php"><img src="imgs/logo.png" id="logo" alt="Logo"></a>
                <h1 id="tituloLogo">Travel together</h1>
            </div>
            <div id="headerderecha">
                <ul>
                    <li><a href="login.php"><img class="headerimg" src="imgs/usuario.png" alt="Usuario"></a></li>
                    <li><a href="carrito.php"><img class="headerimg" src="imgs/carrito.png" alt="Carrito"></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="form-container">
        <h2>Registro de nuevo cliente</h2>
        <?php if(isset($exito)): ?>
            <p style="color:green; text-align:center;"><?php echo $exito; ?></p>
        <?php endif; ?>
        <?php if(isset($error)): ?>
            <p style="color:red; text-align:center;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Nombre completo:</label>
                <input type="text" name="nombre">
            </div>
            <button type="submit" class="btn-submit">Registrarse</button>
        </form>
        <div class="enlace-registro">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </div>
    </div>

    <footer>Travel Together - Tu agencia de viajes</footer>
</body>
</html>