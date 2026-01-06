<?php 
require_once "../modelos/Autores.php";

$autores=new Autores();

$idautor=isset($_POST["idautor"])? limpiarCadena($_POST["idautor"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";

switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($idautor)){
			$rspta=$autores->insertar($nombre);
			echo $rspta ? "Autor registrado" : "Autor no se pudo registrar";
		}
		else {
			$rspta=$autores->editar($idautor,$nombre);
			echo $rspta ? "Autor actualizado" : "Autor no se pudo actualizar";
		}
	break;

	case 'desactivar':
		$rspta=$autores->desactivar($idautor);
 		echo $rspta ? "Autor Desactivado" : "Autor no se puede desactivar";
 		
	break;

	case 'activar':
		$rspta=$autores->activar($idautor);
 		echo $rspta ? "Autor activado" : "Autor no se puede activar";
 		
	break;

	case 'mostrar':
		$rspta=$autores->mostrar($idautor);
 		//Codificar el resultado utilizando json
 		echo json_encode($rspta);
 		
	break;

	case 'listar':
		$rspta=$autores->listar();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar('.$reg->idautor.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-danger" onclick="desactivar('.$reg->idautor.')"><i class="fa fa-close"></i></button>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->idautor.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->idautor.')"><i class="fa fa-check"></i></button>',
 				"1"=>$reg->nombre,
 				"2"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
 				'<span class="label bg-red">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, //Información para el datatables
 			"iTotalRecords"=>count($data), //enviamos el total registros al datatable
 			"iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
 			"aaData"=>$data);
 		echo json_encode($results);

	break;
	case 'listar_activos':
    $rspta = $autores->listar_activos();
    $data = array();

    while ($reg = $rspta->fetch_assoc()) {
        $data[] = $reg;
    }

    echo json_encode($data);
    break;

	case 'autoresPorLibro':
		$rspta = $autores->autoresPorLibro($_POST['idlibro']);
		$data = array();
		while ($reg = $rspta->fetch_assoc()) {
			$data[] = $reg;
		}
		echo json_encode($data);
		break;


}
?>