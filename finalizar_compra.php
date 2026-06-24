<?php
session_start();
include 'conexion.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'PHPMailer/src/Exception.php';
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/SMTP.php';

if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['carrito'])) {
    header("Location: index.php");
    exit;
}

$cliente_id = $_SESSION['cliente_id'];
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

$numero_pedido = 'PED-' . date('Ymd') . rand(100, 999);
$fecha = date('Y-m-d H:i:s');

// Guardar pedido
$sql = "INSERT INTO pedidos (numero_pedido, cliente_id, fecha, total, estado) VALUES (?, ?, ?, ?, 'pendiente')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("siss", $numero_pedido, $cliente_id, $fecha, $total);
$stmt->execute();
$pedido_id = $stmt->insert_id;

// Guardar detalles
foreach ($_SESSION['carrito'] as $id => $item) {
    $sql_det = "INSERT INTO detalles_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)";
    $stmt_det = $conn->prepare($sql_det);
    $stmt_det->bind_param("iiid", $pedido_id, $id, $item['cantidad'], $item['precio']);
    $stmt_det->execute();
}

// Vaciar carrito
$_SESSION['carrito'] = [];

$mensaje_email = '';

try {
    $mailHost = 'smtp.gmail.com';
    $mailUsername = 'jefe.turismo1@gmail.com';  
    $mailPassword = 'heqa ngqj rzjx cykx';  
    $mailPort = 587;

    $mail = new PHPMailer(true);
    
    // Configuración del servidor SMTP
    $mail->isSMTP();
    $mail->CharSet = 'utf-8';
    $mail->Host = $mailHost;
    $mail->SMTPAuth = true;
    $mail->Username = $mailUsername;
    $mail->Password = $mailPassword;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $mailPort;

    // Usamos nuestro correo como remitente
    $mail->setFrom($mailUsername, 'Travel Together');
    
    // Destinatario: el cliente
    $email_cliente = $_SESSION['cliente_email'];
    $mail->addAddress($email_cliente, 'Cliente');
    
    // Destinatario: la empresa (desde la BD)
    $result_emp = $conn->query("SELECT email_empresa FROM configuracion_emails WHERE id = 1");
    if ($result_emp && $result_emp->num_rows > 0) {
        $email_empresa = $result_emp->fetch_assoc()['email_empresa'];
        $mail->addAddress($email_empresa, 'Empresa');
    }

    $mail->isHTML(true);
    $mail->Subject = "Confirmación de compra - Pedido $numero_pedido";
    
    // Cuerpo en HTML
    $mail->Body = "
        <h3>¡Gracias por tu compra!</h3>
        <p><strong>Pedido número:</strong> {$numero_pedido}</p>
        <p><strong>Total:</strong> $${total}</p>
        <p><strong>Estado:</strong> Pendiente de entrega</p>
        <br>
        <p>Travel Together - Tu agencia de viajes</p>
    ";
    
    $mail->AltBody = "Gracias por tu compra.\nPedido: {$numero_pedido}\nTotal: $${total}\nEstado: Pendiente de entrega";

    $mail->send();
    $mensaje_email = "✅ Emails de confirmación enviados correctamente.";
    
} catch (Exception $e) {
    $mensaje_email = "❌ Error al enviar los emails: " . $mail->ErrorInfo;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Compra finalizada - Travel Together</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <nav id="header">
            <div id="headerizquierda">
                <a href="index.php"><img src="imgs/logo.png" id="logo" alt="Logo"></a>
                <h1 id="tituloLogo">Travel together</h1>
            </div>
        </nav>
    </header>
    <div class="form-container">
        <h2>✅ ¡Compra finalizada!</h2>
        <p><strong>Pedido número:</strong> <?php echo $numero_pedido; ?></p>
        <p><strong>Total:</strong> $<?php echo number_format($total, 2); ?></p>
        <p><?php echo $mensaje_email; ?></p>
        <a href="index.php" class="btn-paquete">Volver a la tienda</a>
    </div>
</body>
</html>