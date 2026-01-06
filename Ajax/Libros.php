<?php
include_once '../modelos/libros.php';

$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

switch ($accion) {

    // 📚 Obtener libros con filtros
    case 'obtener_libros':
        $pagina_actual = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
        $orden = isset($_GET['orden']) ? $_GET['orden'] : 'titulo';
        $filtro_subcategoria = isset($_GET['subcategoria']) ? $_GET['subcategoria'] : null;
        $filtro_autor = isset($_GET['autor']) ? $_GET['autor'] : null;
        $filtro_precio = isset($_GET['precio']) ? $_GET['precio'] : null;

        $libros = obtenerLibros($pagina_actual, 12, $orden, $filtro_subcategoria, $filtro_precio, $filtro_autor);
        $total_libros = obtenerTotalLibros($filtro_subcategoria, $filtro_precio, $filtro_autor);

        echo json_encode([
            'libros' => $libros,
            'total_libros' => $total_libros
        ]);
        break;

    // 📂 Obtener subcategorías
    case 'obtener_subcategorias':
        echo json_encode(obtenerSubcategorias());
        break;

    // 👩‍💼 Obtener autores (top 10 o búsqueda)
    case 'obtener_autores':
        $buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : null;
        echo json_encode(obtenerAutores(10, $buscar));
        break;


    default:
        echo json_encode(['error' => 'Acción no válida']);
        break;
}
?>
