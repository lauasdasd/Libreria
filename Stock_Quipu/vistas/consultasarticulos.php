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
    <!-- Contenido -->
    <div class="content-wrapper">        
      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="box">
              <div class="box-header with-border">
                <h1 class="box-title">Consulta de Artículos Más Vendidos</h1>
              </div>
              <!-- /.box-header -->
              <!-- centro -->
              <div class="panel-body table-responsive" id="listadoregistros">
                <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                  <thead>
                    <th>Nombre del Artículo</th>
                    <th>Categoría</th>
                    <th>Sub-Categoría</th>
                    <th>Stock Actual</th>
                    <th>Total Unidades Vendidas</th>
                  </thead>
                  <tbody>
                    <?php
                      // Conexión a la base de datos
                      $conexion = new PDO('mysql:host=localhost;dbname=stock_quipu2', 'root', '1234');

                      // Consulta para obtener los artículos más vendidos
                      $sql = "
                        SELECT a.nombre AS articulo_nombre, 
                               c.nombre AS categoria_nombre,
                               sc.nombre, 
                               a.stock AS stock_actual,
                               IFNULL(SUM(d.cantidad), 0) AS total_unidades_vendidas
                        FROM detalle_venta d
                        JOIN articulo a ON d.idarticulo = a.idarticulo
                        JOIN categoria c ON a.idcategoria = c.idcategoria
                        LEFT JOIN sub_categorias sc ON a.idsub_categorias = sc.idsub_categorias
                        GROUP BY a.idarticulo
                        ORDER BY total_unidades_vendidas DESC
                        LIMIT 10";
                      
                      // Ejecutar la consulta
                      $stmt = $conexion->prepare($sql);
                      $stmt->execute();

                      // Mostrar los resultados
                      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>
                                <td>" . $row['articulo_nombre'] . "</td>
                                <td>" . $row['categoria_nombre'] . "</td>
                                <td>" . $row['nombre'] . "</td>
                                <td>" . $row['stock_actual'] . "</td>
                                <td>" . $row['total_unidades_vendidas'] . "</td>
                              </tr>";
                      }
                    ?>
                  </tbody>
                  <tfoot>
                    <th>Nombre del Artículo</th>
                    <th>Categoría</th>
                    <th>Sub-Categoría</th>
                    <th>Stock Actual</th>
                    <th>Total Unidades Vendidas</th>
                  </tfoot>
                </table>
              </div>
              <!-- Fin centro -->
            </div><!-- /.box -->
          </div><!-- /.col -->
        </div><!-- /.row -->
      </section><!-- /.content -->
    </div><!-- /.content-wrapper -->
    <!-- Fin-Contenido -->
<?php
  } else {
    require 'noacceso.php';
  }
  require 'footer.php';
}
ob_end_flush();
?>
