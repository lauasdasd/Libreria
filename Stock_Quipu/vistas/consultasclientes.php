<?php
// Activamos el almacenamiento en el buffer
ob_start();
session_start();

if (!isset($_SESSION["nombre"])) {
  header("Location: login.html");
} else {
  require 'header.php';

  if ($_SESSION['consultav'] == 1) {
?>

<!--Contenido-->
<div class="content-wrapper">        
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box">
          <div class="box-header with-border">
            <h1 class="box-title">Consulta de Clientes por Cantidad de Artículos Comprados</h1>
          </div>
          <div class="panel-body table-responsive" id="listadoregistros">
            <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
              <thead>
                <th>Cliente</th>
                <th>Email</th>
                <th>Fecha de Compra Mas Reciente</th>
                <th>Total Artículos Comprados</th>
              </thead>
              <tbody>
                <?php
                // Aquí va el código para obtener los clientes que más compraron
                $sql = "
                  SELECT v.idcliente, 
                      p.nombre, 
                      p.email, 
                      DATE(MAX(v.fecha_hora)) AS ultima_compra, 
                      IFNULL(SUM(d.cantidad), 0) AS total_articulos
                  FROM venta v
                  LEFT JOIN usuario u ON v.idusuario = u.idusuario
                  LEFT JOIN persona p ON v.idcliente = p.idpersona
                  LEFT JOIN detalle_venta d ON v.idventa = d.idventa
                  WHERE p.tipo_persona = 'cliente'
                  GROUP BY v.idcliente
                  HAVING total_articulos > 0
                  ORDER BY total_articulos DESC
                  LIMIT 10;";
                
                // Conexión a la base de datos y ejecución de la consulta
                $conexion = new PDO('mysql:host=localhost;dbname=c2681610_quipu', 'root', '1234');
                $stmt = $conexion->prepare($sql);
                $stmt->execute();

                // Mostrar los resultados
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                  echo "<tr>
                          <td>" . $row['nombre'] . "</td>
                          <td>" . $row['email'] . "</td>
                          <td>" . $row['ultima_compra'] . "</td>
                          <td>" . $row['total_articulos'] . "</td>
                        </tr>";
                }
                ?>
              </tbody>
              <tfoot>
                <th>Cliente</th>
                <th>Email</th>
                <th>Fecha de Compra Más Reciente</th>
                <th>Total Artículos Comprados</th>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php
  } else {
    require 'noacceso.php';
  }
  require 'footer.php';
}
ob_end_flush();
?>
