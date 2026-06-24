<?php 
session_start();
include 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Carrito - Travel Together</title>
    <link rel="stylesheet" href="css/estilos1.css">
    <style>
        
        .carrito-contenedor {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
            background-color: #f9f5f0;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .carrito-tabla {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .carrito-tabla th {
            background-color: #1e1b5a;
            color: white;
            padding: 12px;
            text-align: center;
        }
        .carrito-tabla td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        .btn-actualizar {
            background-color: #ffc107;
            color: #333;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-eliminar {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn-finalizar {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
        }
        .carrito-vacio {
            text-align: center;
            padding: 40px;
            font-size: 1.2rem;
        }
        .total-final {
            font-size: 1.4rem;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
            padding: 10px;
            background-color: #ebd4bd;
            border-radius: 8px;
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
                    <li><a href="login.php"><img class="headerimg" src="imgs/usuario.png" alt="Usuario"></a></li>
                    <li><a href="carrito.php"><img class="headerimg" src="imgs/carrito.png" alt="Carrito"></a></li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="carrito-contenedor">
        <h2 style="color:#1e1b5a;"> Tu Carrito de Compras</h2>
        
        <?php if(empty($_SESSION['carrito'])): ?>
            <div class="carrito-vacio">
                <p>El carrito está vacío. </p>
                <a href="index.php" class="btn-finalizar" style="background-color:#1e1b5a;">Seguir comprando</a>
            </div>
        <?php else: ?>
            <table class="carrito-tabla">
                <thead>
                    <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th>`
                </thead>
                <tbody>
                <?php 
                $total = 0;
                foreach($_SESSION['carrito'] as $id => $item):
                    $subtotal = $item['precio'] * $item['cantidad'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo $item['descripcion']; ?></td>
                    <td>$<?php echo number_format($item['precio'],2); ?></td>
                    <td>
                        <form method="POST" action="actualizar_carrito.php" style="display:inline;">
                            <input type="hidden" name="producto_id" value="<?php echo $id; ?>">
                            <input type="number" name="cantidad" value="<?php echo $item['cantidad']; ?>" min="0" style="width:70px;">
                            <button type="submit" class="btn-actualizar">Actualizar</button>
                        </form>
                    </td>
                    <td>$<?php echo number_format($subtotal,2); ?></td>
                    <td><a href="eliminar_del_carrito.php?id=<?php echo $id; ?>" class="btn-eliminar">Eliminar</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="total-final">
                Total a pagar: $<?php echo number_format($total,2); ?>
            </div>
            <div style="text-align: right;">
                <a href="finalizar_compra.php" class="btn-finalizar">Finalizar Compra</a>
            </div>
        <?php endif; ?>
    </div>

    <footer>Travel Together - Tu agencia de viajes</footer>
</body>
</html>