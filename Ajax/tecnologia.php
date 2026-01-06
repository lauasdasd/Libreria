<?php
// Incluir los modelos
include_once '../modelos/tecnologia.php'; // Asegúrate de incluir el modelo correcto de tecnología
$tecnologia = new Tecnologia();

// Verificar qué acción se desea realizar
$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

switch ($accion) {
    case 'obtener_tecnologia':
        // Obtener los parámetros de la solicitud Ajax
        $pagina_actual = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
        $orden = isset($_GET['orden']) ? $_GET['orden'] : 'nombre';
        $filtro_subcategoria = isset($_GET['subcategoria']) ? $_GET['subcategoria'] : null;
        $filtro_precio = isset($_GET['precios']) ? $_GET['precios'] : null;
        $filtro_marca = isset($_GET['marca']) ? $_GET['marca'] : null; // Filtro de marca

        // Filtros específicos de tecnología
        $filtro_ram = isset($_GET['ram']) ? $_GET['ram'] : null;
        $filtro_almacenamiento = isset($_GET['almacenamiento']) ? $_GET['almacenamiento'] : null;
        $filtro_sistema_operativo = isset($_GET['sistema_operativo']) ? $_GET['sistema_operativo'] : null;
        $filtro_tipo_accesorio = isset($_GET['tipo_accesorio']) ? $_GET['tipo_accesorio'] : null;
        $filtro_resolucion = isset($_GET['resolucion']) ? $_GET['resolucion'] : null;
        $filtro_tipo_parlante = isset($_GET['tipo_parlante']) ? $_GET['tipo_parlante'] : null;

        // Obtener los artículos de tecnología con los filtros aplicados
        $tecnologia_articulos = obtenerTecnologia(
            $pagina_actual, 
            12, 
            $orden, 
            $filtro_subcategoria, 
            $filtro_precio, 
            $filtro_marca, 
            $filtro_ram, 
            $filtro_almacenamiento, 
            $filtro_sistema_operativo, 
            $filtro_tipo_accesorio, 
            $filtro_resolucion, 
            $filtro_tipo_parlante
        );

        // Obtener el total de artículos filtrados
        $total_tecnologia = obtenerTotalTecnologia(
            $filtro_subcategoria, 
            $filtro_precio, 
            $filtro_marca, 
            $filtro_ram, 
            $filtro_almacenamiento, 
            $filtro_sistema_operativo, 
            $filtro_tipo_accesorio, 
            $filtro_resolucion, 
            $filtro_tipo_parlante
        );

        // Crear el arreglo de respuesta
        $respuesta = [
            'articulos' => $tecnologia_articulos,
            'total_articulos' => $total_tecnologia
        ];

        // Enviar la respuesta en formato JSON
        echo json_encode($respuesta);
        break;

    case 'obtener_subcategorias_tecnologia':
        // Obtener las subcategorías de tecnología
        $subcategorias_tecnologia = obtenerSubcategoriasTecnologia();
        echo json_encode($subcategorias_tecnologia);
        break;

    case 'obtener_marcas_tecnologia':
        // Obtener la subcategoría desde GET si se proporciona
        $subcategoria = isset($_GET['subcategoria']) ? $_GET['subcategoria'] : null;

        // Obtener las marcas (todas o filtradas por subcategoría)
        $marcas_tecnologia = obtenerMarcasTecnologia($subcategoria);
        echo json_encode($marcas_tecnologia);
        break;

    default:
        echo json_encode(['error' => 'Acción no válida']);
        break;
}
?>
