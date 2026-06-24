<?php
session_start();
include 'conexion.php';

// Verificar que el usuario logueado sea el jefe
if (!isset($_SESSION['cliente_email']) || $_SESSION['cliente_email'] !== 'jefe@turismo.com') {
    die("Acceso denegado. Solo el jefe de ventas puede acceder.");
}

// Procesar carga de nuevo producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cargar_producto'])) {
    $codigo = trim($_POST['codigo']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    if ($codigo && $descripcion && $precio > 0) {
        $stmt = $conn->prepare("INSERT INTO productos (codigo, descripcion, precio) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $codigo, $descripcion, $precio);
        $stmt->execute();
        $mensaje = "Producto agregado correctamente.";
    } else {
        $mensaje = "Error: complete todos los campos correctamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Jefe de Ventas - Travel Together</title>
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .panel-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background-color: #f9f5f0;
            border-radius: 15px;
        }
        .seccion {
            background-color: white;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .seccion h3 {
            color: #1e1b5a;
            border-bottom: 2px solid #ebd4bd;
            padding-bottom: 10px;
        }
        .tabla-pedidos {
            width: 100%;
            border-collapse: collapse;
        }
        .tabla-pedidos th, .tabla-pedidos td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        .tabla-pedidos th {
            background-color: #1e1b5a;
            color: white;
        }
        .btn-entregar, .btn-anular {
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            margin: 0 3px;
        }
        .btn-entregar { background-color: #28a745; }
        .btn-anular { background-color: #dc3545; }
        .form-producto {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 400px;
        }
        .form-producto input, .form-producto textarea {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn-guardar {
            background-color: #1e1b5a;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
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
                    <li><a href="logout.php"><img class="headerimg" src="imgs/usuario.png" alt="Cerrar sesión"></a></li>
                    <li><a href="carrito.php"><img class="headerimg" src="imgs/carrito.png" alt="Carrito"></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="panel-container">
        <h2>👔 Panel de Jefe de Ventas</h2>
        <p>Bienvenido, <?php echo $_SESSION['cliente_email']; ?> | <a href="logout.php">Cerrar sesión</a></p>

        <?php if(isset($mensaje)): ?>
            <p style="color: green; background:#d4edda; padding:10px; border-radius:5px;"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <!-- Sección 1: Cargar nuevo producto -->
        <div class="seccion">
            <h3>➕ Cargar nuevo producto</h3>
            <form method="POST" class="form-producto">
                <input type="text" name="codigo" placeholder="Código (ej: AM-COL)" required>
                <input type="text" name="descripcion" placeholder="Descripción (ej: Colombia)" required>
                <input type="number" step="0.01" name="precio" placeholder="Precio" required>
                <button type="submit" name="cargar_producto" class="btn-guardar">Guardar producto</button>
            </form>
        </div>

        <!-- Sección 2: Pedidos pendientes -->
        <div class="seccion">
            <h3>📦 Pedidos pendientes de entrega</h3>
            <?php
            $result = $conn->query("SELECT * FROM pedidos WHERE estado = 'pendiente' ORDER BY fecha DESC");
            if ($result->num_rows == 0): ?>
                <p>No hay pedidos pendientes.</p>
            <?php else: ?>
                <table class="tabla-pedidos">
                    <thead>
                        <tr><th>Nº Pedido</th><th>Fecha</th><th>Cliente ID</th><th>Total</th><th>Acciones</th>`
                    </thead>
                    <tbody>
                    <?php while($pedido = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $pedido['numero_pedido']; ?></td>
                            <td><?php echo $pedido['fecha']; ?></td>
                            <td><?php echo $pedido['cliente_id']; ?></td>
                            <td>$<?php echo number_format($pedido['total'], 2); ?></td>
                            <td>
                                <a href="entregar_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn-entregar">Entregar</a>
                                <a href="anular_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn-anular" onclick="return confirm('¿Anular este pedido?')">Anular</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Sección 3: Pedidos entregados (historial) -->
        <div class="seccion">
            <h3>✅ Historial de pedidos entregados</h3>
            <?php
            $result2 = $conn->query("SELECT * FROM pedidos WHERE estado = 'entregado' ORDER BY fecha DESC LIMIT 20");
            if ($result2->num_rows == 0): ?>
                <p>No hay pedidos entregados aún.</p>
            <?php else: ?>
                <table class="tabla-pedidos">
                    <thead><tr><th>Nº Pedido</th><th>Fecha</th><th>Total</th></tr></thead>
                    <tbody>
                    <?php while($p = $result2->fetch_assoc()): ?>
                        <tr><td><?php echo $p['numero_pedido']; ?></td><td><?php echo $p['fecha']; ?></td><td>$<?php echo number_format($p['total'],2); ?></td></tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <footer>Travel Together - Panel de administración</footer>
</body>
</html>