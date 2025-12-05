<?php
session_start();
include 'incluir/conexion.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

if (isset($_GET['accion']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);

    if ($_GET['accion'] == 'agregar') {
        if (!isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id] = 1;
        } else {
            $_SESSION['carrito'][$id]++;
        }
    }

    if ($_GET['accion'] == 'eliminar') {
        if (isset($_SESSION['carrito'][$id])) {
            unset($_SESSION['carrito'][$id]);
        }
    }

    if ($_GET['accion'] == 'sumar') {
        $_SESSION['carrito'][$id]++;
    }

    if ($_GET['accion'] == 'restar') {
        $_SESSION['carrito'][$id]--;
        if ($_SESSION['carrito'][$id] <= 0) {
            unset($_SESSION['carrito'][$id]);
        }
    }

    header("Location: carrito.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Carrito</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<?php include 'incluir/encabezado.php'; ?>

<div class="container mt-4">
    <h2 class="text-center">Tu Carrito</h2>
    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>

<?php
$total = 0;

if (!empty($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $id => $cantidad) {
        $consulta = $conexion->query("SELECT * FROM productos WHERE id_producto = $id");

        if ($consulta->num_rows > 0) {
            $p = $consulta->fetch_assoc();
            $subtotal = $p['precio'] * $cantidad;
            $total += $subtotal;

            echo "
            <tr>
                <td>{$p['nombre']}</td>
                <td>\${$p['precio']}</td>
                <td>
                    <a href='carrito.php?accion=restar&id=$id' class='btn btn-warning btn-sm'>-</a>
                    <span class='mx-2'>$cantidad</span>
                    <a href='carrito.php?accion=sumar&id=$id' class='btn btn-success btn-sm'>+</a>
                </td>
                <td>\$" . number_format($subtotal, 2) . "</td>
                <td>
                    <a href='carrito.php?accion=eliminar&id=$id' class='btn btn-danger btn-sm'>Eliminar</a>
                </td>
            </tr>
            ";
        }
    }
} else {
    echo "<tr><td colspan='5' class='text-center'>Tu carrito está vacío</td></tr>";
}
?>

        </tbody>
    </table>

    <h3>Total: $<?php echo number_format($total, 2); ?></h3>

    <a href="index.php" class="btn btn-secondary">Seguir comprando</a>

    <?php if ($total > 0): ?>
        <a href="pago.php" class="btn btn-primary">Proceder al Pago</a>
    <?php endif; ?>
</div>

<?php include 'incluir/pie.html'; ?>

</body>
</html>
