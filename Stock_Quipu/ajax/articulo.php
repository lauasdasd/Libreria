<?php 
require_once "../modelos/Articulo.php";

$articulo = new Articulo();

$idarticulo = isset($_POST["idarticulo"]) ? limpiarCadena($_POST["idarticulo"]) : "";
$idcategoria = isset($_POST["idcategoria"]) ? limpiarCadena($_POST["idcategoria"]) : "";
$idsub_categorias = isset($_POST["idsub_categorias"]) ? limpiarCadena($_POST["idsub_categorias"]) : "";
$codigo = isset($_POST["codigo"]) ? limpiarCadena($_POST["codigo"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$stock = isset($_POST["stock"]) ? limpiarCadena($_POST["stock"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$imagen = isset($_POST["imagen"]) ? limpiarCadena($_POST["imagen"]) : "";
$autores = isset($_POST["autores"]) ? $_POST["autores"] : [];
$editorial = isset($_POST["editorial"]) ? limpiarCadena($_POST["editorial"]) : "";
$paginas = isset($_POST["paginas"]) ? limpiarCadena($_POST["paginas"]) : "";
// campos para celulares
$marca = isset($_POST["marca"]) ? limpiarCadena($_POST["marca"]) : "";
$modelo = isset($_POST["modelo"]) ? limpiarCadena($_POST["modelo"]) : "";
$sistema_operativo = isset($_POST["sistema_operativo"]) ? limpiarCadena($_POST["sistema_operativo"]) : "";
$ram = isset($_POST["ram"]) ? limpiarCadena($_POST["ram"]) : "";
$almacenamiento = isset($_POST["almacenamiento"]) ? limpiarCadena($_POST["almacenamiento"]) : "";
// Campos para parlantes
$potencia = isset($_POST["potencia"]) ? limpiarCadena($_POST["potencia"]) : "";
$tipo_conexion = isset($_POST["tipo_conexion"]) ? limpiarCadena($_POST["tipo_conexion"]) : "";
$bateria = isset($_POST["bateria"]) ? limpiarCadena($_POST["bateria"]) : "";
$impedancia = isset($_POST["impedancia"]) ? limpiarCadena($_POST["impedancia"]) : "";
$horas_duracion = isset($_POST["horas_duracion"]) ? limpiarCadena($_POST["horas_duracion"]) : "";
$horas_carga = isset($_POST["horas_carga"]) ? limpiarCadena($_POST["horas_carga"]) : "";
// campos para camaras
$resolucion = isset($_POST["resolucion"]) ? limpiarCadena($_POST["resolucion"]) : "";
$tipo = isset($_POST["tipo"]) ? limpiarCadena($_POST["tipo"]) : "";
$vision_nocturna = isset($_POST["vision_nocturna"]) ? ($_POST["vision_nocturna"] == "Sí" ? 1 : 0) : 0;
$almacenamiento_camara = isset($_POST["almacenamiento_camara"]) ? limpiarCadena($_POST["almacenamiento_camara"]) : "";
$conectividad = isset($_POST["conectividad"]) ? limpiarCadena($_POST["conectividad"]) : "";



switch ($_GET["op"]) {
    case 'guardaryeditar':
    // Verificar si la imagen fue subida o si es una imagen ya existente
    if (!file_exists($_FILES['imagen']['tmp_name']) || !is_uploaded_file($_FILES['imagen']['tmp_name'])) {
        $imagen = $_POST["imagenactual"];  // Mantener la imagen actual
    } else {
        // Subir nueva imagen
        $ext = explode(".", $_FILES["imagen"]["name"]);
        if ($_FILES['imagen']['type'] == "image/jpg" || $_FILES['imagen']['type'] == "image/jpeg" || $_FILES['imagen']['type'] == "image/png") {
            $imagen = round(microtime(true)) . '.' . end($ext);
            move_uploaded_file($_FILES["imagen"]["tmp_name"], "../files/articulos/" . $imagen);
        } else {
            echo "Formato de imagen no permitido. Solo JPG, JPEG o PNG.";
            exit;
        }
    }

    if (empty($idarticulo)) {
        $rspta = $articulo->insertar(
            $idcategoria, $idsub_categorias, $codigo, $nombre, $stock, $descripcion, 
            $imagen, $autores, $editorial, $paginas, 
            $marca, $modelo, $sistema_operativo, $ram, $almacenamiento, 
            $potencia, $tipo_conexion, $bateria, $impedancia, 
            $horas_duracion, $horas_carga, $resolucion, $tipo, 
            $vision_nocturna, $almacenamiento_camara, $conectividad
        );
        echo $rspta ? "Artículo registrado" : "Artículo no se pudo registrar";
    } else {
        $rspta = $articulo->editar(
            $idarticulo, $idcategoria, $idsub_categorias, $codigo, $nombre, $stock, $descripcion, 
            $imagen, $autores, $editorial, $paginas, 
            $marca, $modelo, $sistema_operativo, $ram, $almacenamiento, 
            $potencia, $tipo_conexion, $bateria, $impedancia, 
            $horas_duracion, $horas_carga, $resolucion, $tipo, 
            $vision_nocturna, $almacenamiento_camara, $conectividad
        );
        echo $rspta ? "Artículo actualizado" : "Artículo no se pudo actualizar";
    }

    break;
    

    case 'desactivar':
        $rspta = $articulo->desactivar($idarticulo);
        echo $rspta ? "Artículo Desactivado" : "Artículo no se puede desactivar";
        break;

    case 'activar':
        $rspta = $articulo->activar($idarticulo);
        echo $rspta ? "Artículo activado" : "Artículo no se puede activar";
        break;

    case 'mostrar':
        $rspta = $articulo->mostrar($idarticulo);
        // Codificar el resultado utilizando json
        echo json_encode($rspta);
        break;

    case 'listar':
        $rspta = $articulo->listar();
        // Vamos a declarar un array
        $data = Array();
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => ($reg->condicion) ? '<button class="btn btn-warning" onclick="mostrar(' . $reg->idarticulo . ')"><i class="fa fa-pencil"></i></button>' . 
                    ' <button class="btn btn-danger" onclick="desactivar(' . $reg->idarticulo . ')"><i class="fa fa-close"></i></button>' :  
                    ' <button class="btn btn-primary" onclick="activar(' . $reg->idarticulo . ')"><i class="fa fa-check"></i></button>',
                "1" => $reg->nombre,
                "2" => $reg->categoria,
                "3" => $reg->Sub_categoria, // Nueva columna para la subcategoría
                "4" => $reg->codigo,
                "5" => $reg->stock,
                "6" => "<img src='../files/articulos/" . $reg->imagen . "' height='50px' width='50px' >",
                "7" => ($reg->condicion) ? '<span class="label bg-green">Activado</span>' :
                '<span class="label bg-red">Desactivado</span>'
            );
        }
        $results = array(
            "sEcho" => 1, // Información para el datatables
            "iTotalRecords" => count($data), // Enviamos el total de registros al datatable
            "iTotalDisplayRecords" => count($data), // Enviamos el total de registros a visualizar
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

    case "selectSubCategoria":
        require_once "../modelos/Sub_categorias.php";
        $subcategoria = new SubCategoria();

        // Verificar si llega el ID de la categoría
        if (isset($_POST['idcategoria'])) {
            $idcategoria = $_POST['idcategoria'];
            $rspta = $subcategoria->selectPorCategoria($idcategoria);

            // Verificar si la consulta devuelve resultados
            if ($rspta) {
                while ($reg = $rspta->fetch_object()) {
                    echo '<option value="' . $reg->idsub_categorias . '">' . $reg->nombre . '</option>';
                }
            } else {
                echo '<option value="">No se encontraron subcategorías</option>';
            }
        } else {
            echo '<option value="">Error: No se recibió el ID de la categoría</option>';
        }
        break;
        case 'listar_recientes':
            $rspta = $articulo->listarRecientes();
            $data = array();

            while ($reg = $rspta->fetch_object()) {
                $data[] = array(
                    "idarticulo" => $reg->idarticulo,
                    "nombre" => $reg->nombre,
                    "descripcion" => $reg->descripcion,
                    "precio_venta" => $reg->precio_venta,
                    "imagen" => $reg->imagen,
                    "autor" => $reg->autor,
                    "editorial" => $reg->editorial
                );
            }
            echo json_encode($data);
        break;

}
?>
