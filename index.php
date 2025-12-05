<?php
include 'incluir/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Inicio - Tienda CHANEL</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<?php include 'incluir/encabezado.php'; ?>

<div class="container mt-4">
  <h1 class="text-center mb-4">Productos CHANEL</h1>
  <div class="row">

    <?php
      $consulta = "SELECT * FROM productos";
      $resultado = $conexion->query($consulta);

      if ($resultado && $resultado->num_rows > 0) {
        while ($p = $resultado->fetch_assoc()) {

          echo "
            <div class='col-md-4 mb-4'>
              <div class='card'>
                <img src='recursos/{$p['imagen']}' class='card-img-top' style='height:300px; object-fit:cover;'>

                <div class='card-body'>
                  <h5 class='card-title'>{$p['nombre']}</h5>
                  <p class='card-text'>{$p['descripcion']}</p>
                  <p class='font-weight-bold'>\$".number_format($p['precio'],2)."</p>
                  <a href='carrito.php?accion=agregar&id={$p['id_producto']}' class='btn btn-primary'>
                    Agregar al carrito
                  </a>
                </div>
              </div>
            </div>
          ";
        }
      } else {
        echo "<p class='text-center'>No hay productos disponibles.</p>";
      }
    ?>

  </div>
</div>

<?php include 'incluir/pie.html'; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

