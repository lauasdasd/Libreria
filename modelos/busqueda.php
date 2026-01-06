<?php
require_once "../modelos/articulos.php";
$articulos = new ArticulosBusqueda();

if (isset($_GET["action"]) && $_GET["action"] == "buscar" && isset($_GET["query"])) {
    $query = $_GET["query"];
    $resultados = $articulos->buscarArticulos($query);

    // Asegurarse de que los resultados no estén vacíos
    if ($resultados) {
        echo json_encode($resultados);
    } else {
        echo json_encode([]); // Retornar un arreglo vacío si no se encuentran resultados
    }
}
?>
