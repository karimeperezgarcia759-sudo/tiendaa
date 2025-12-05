<?php
session_start();
if (!isset($_SESSION['carrito'])) {
    header("Location: index.php");
    exit;
}

$total = 0;
foreach ($_SESSION['carrito'] as $id => $cant) {
    include 'incluir/conexion.php';
    $consulta = $conexion->query("SELECT precio FROM productos WHERE id_producto=$id");
    
    if ($consulta->num_rows > 0) {
        $precio = $consulta->fetch_assoc()['precio'];
        $total += $precio * $cant;
    }
}

$_SESSION['carrito'] = []; // Vaciar carrito
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago Exitoso</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<?php include 'incluir/encabezado.php'; ?>

<div class="container mt-5 text-center">

    <h1 class="text-success">¡Pago Realizado con Éxito!</h1>
    <p class="lead mt-3">Gracias por tu compra. Tu pedido ha sido procesado.</p>

    <h3>Total pagado: <strong>$<?php echo number_format($total, 2); ?></strong></h3>

    <a href="index.php" class="btn btn-primary mt-4">Volver a la tienda</a>
</div>

<?php include 'incluir/pie.html'; ?>

</body>
</html>
