<?php
session_start();
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagar</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<?php include 'incluir/encabezado.php'; ?>

<div class="container mt-4">
    <h2 class="text-center mb-4">Proceso de Pago</h2>

    <form action="pago_exitoso.php" method="POST" class="col-md-6 m-auto">

        <div class="form-group">
            <label>Nombre Completo</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Correo Electrónico</label>
            <input type="email" name="correo" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Número de Tarjeta</label>
            <input type="text" maxlength="16" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Fecha de Expiración</label>
            <input type="month" class="form-control" required>
        </div>

        <div class="form-group">
            <label>CVV</label>
            <input type="password" maxlength="4" class="form-control" required>
        </div>

        <button class="btn btn-success btn-block" type="submit">Confirmar Pago</button>

    </form>
</div>

<?php include 'incluir/pie.html'; ?>

</body>
</html>
