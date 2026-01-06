<?php 
require_once "../modelos/Sub_categorias.php";

$sub_categorias = new SubCategoria();

$idcategoria = isset($_POST["idcategoria"]) ? limpiarCadena($_POST["idcategoria"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$idsub_categorias = isset($_POST["idsub_categorias"]) ? limpiarCadena($_POST["idsub_categorias"]) : "";

switch ($_GET["op"]){
    case 'guardaryeditar':
        if (empty($idsub_categorias)) {
            $rspta = $sub_categorias->insertar($nombre, $idcategoria);
            echo $rspta ? "Sub Categoría registrada" : "Sub Categoría no se pudo registrar";
        } else {
            $rspta = $sub_categorias->editar($idcategoria, $nombre, $idsub_categorias);
            echo $rspta ? "Sub Categoría actualizada" : "Sub Categoría no se pudo actualizar";
        }
    break;

    case 'desactivar':
        $rspta = $sub_categorias->desactivar($idsub_categorias);
        echo $rspta ? "Sub Categoría Desactivada" : "Sub Categoría no se puede desactivar";
    break;

    case 'activar':
        $rspta = $sub_categorias->activar($idsub_categorias);
        echo $rspta ? "Sub Categoría activada" : "Sub Categoría no se puede activar";
    break;

    case 'mostrar':
        $rspta = $sub_categorias->mostrar($idsub_categorias);
        // Codificar el resultado utilizando json
        echo json_encode($rspta);
    break;

    case 'listar':
        $rspta = $sub_categorias->listar();
        // Vamos a declarar un array
        $data = Array();
    
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => ($reg->condicion) ?
                    '<button class="btn btn-warning" onclick="mostrar(' . $reg->idsub_categorias . ')"><i class="fa fa-pencil"></i></button>' .
                    ' <button class="btn btn-danger" onclick="desactivar(' . $reg->idsub_categorias . ')"><i class="fa fa-close"></i></button>' :
                    '<button class="btn btn-warning" onclick="mostrar(' . $reg->idsub_categorias . ')"><i class="fa fa-pencil"></i></button>' .
                    ' <button class="btn btn-primary" onclick="activar(' . $reg->idsub_categorias . ')"><i class="fa fa-check"></i></button>',
                "1" => $reg->nombre_sub_categorias,
                "2" => $reg->nombre_categoria, // Aquí mostramos el nombre de la categoría
                "3" => ($reg->condicion) ? '<span class="label bg-green">Activado</span>' :
                    '<span class="label bg-red">Desactivado</span>'
            );
        }
        $results = array(
            "sEcho" => 1, // Información para el datatables
            "iTotalRecords" => count($data), // Total de registros al datatable
            "iTotalDisplayRecords" => count($data), // Total de registros a visualizar
            "aaData" => $data
        );
        echo json_encode($results);
    break;

    case "selectCategoria":
        require_once "../modelos/Categoria.php";
        $categoria = new Categoria();

        $rspta = $categoria->select();

        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->idcategoria . '>' . $reg->nombre . '</option>';
        }
    break;
	

}
?>
