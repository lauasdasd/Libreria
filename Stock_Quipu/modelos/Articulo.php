<?php 
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Articulo
{
    //Implementamos nuestro constructor
public function __construct(){
}

// Insertar artículo
public function insertar($idcategoria, $idsub_categorias, $codigo, $nombre, $stock, $descripcion, $imagen, $autores, $editorial, $paginas, $marca, $modelo, $sistema_operativo, $ram, $almacenamiento, $potencia, $tipo_conexion, $bateria, $impedancia, $horas_duracion, $horas_carga, $resolucion, $tipo, $vision_nocturna, $almacenamiento_camara, $conectividad)
{
    // Verificar si el artículo ya existe
    $sql_check = "SELECT idarticulo FROM articulo WHERE nombre = '$nombre'";
    $existe = ejecutarConsultaSimpleFila($sql_check);
    if ($existe) return "El artículo ya existe";

    // Insertar en artículo
    $sql = "INSERT INTO articulo (idcategoria, idsub_categorias, codigo, nombre, stock, descripcion, imagen, condicion)
            VALUES ('$idcategoria', '$idsub_categorias', '$codigo', '$nombre', '$stock', '$descripcion', '$imagen', '1')";
    $idarticulo = ejecutarConsulta_retornarID($sql);
    if (!$idarticulo) return false;

    // Si es un libro
    if ($idcategoria == '20') {
        // Insertar libro
        $sql_libro = "INSERT INTO libros (idarticulo, editorial, paginas)
                      VALUES ('$idarticulo', '$editorial', '$paginas')";
        $idlibro = ejecutarConsulta_retornarID($sql_libro);

        // Insertar autores (puede ser un solo valor o un array)
        if (!empty($autores)) {
            if (!is_array($autores)) $autores = [$autores];
            foreach ($autores as $idautor) {
                $sql_autor = "INSERT INTO libro_autor (idlibro, idautor) VALUES ('$idlibro', '$idautor')";
                ejecutarConsulta($sql_autor);
            }
        }
    }
    // Si pertenece a Tecnología
    elseif ($idcategoria == '23') {
        if ($idsub_categorias == '11') {
            $sql_celular = "INSERT INTO celulares (idarticulo, marca, modelo, sistema_operativo, ram, almacenamiento)
                            VALUES ('$idarticulo', '$marca', '$modelo', '$sistema_operativo', '$ram', '$almacenamiento')";
            ejecutarConsulta($sql_celular);
        } elseif ($idsub_categorias == '12') {
            $sql_parlante = "INSERT INTO parlantes (idarticulo, marca, potencia, tipo_conexion, bateria, impedancia, horas_duracion, horas_carga)
                             VALUES ('$idarticulo', '$marca', '$potencia', '$tipo_conexion', '$bateria', '$impedancia', '$horas_duracion', '$horas_carga')";
            ejecutarConsulta($sql_parlante);
        } elseif ($idsub_categorias == '13') {
            $sql_camara = "INSERT INTO camaras (idarticulo, marca, resolucion, tipo, vision_nocturna, almacenamiento_camara, conectividad)
                           VALUES ('$idarticulo', '$marca', '$resolucion', '$tipo', '$vision_nocturna', '$almacenamiento_camara', '$conectividad')";
            ejecutarConsulta($sql_camara);
        }
    }

    return "Artículo registrado correctamente";
}



// Editar artículo
public function editar($idarticulo, $idcategoria, $idsub_categorias, $codigo, $nombre, $stock, $descripcion, $imagen, $autores, $editorial, $paginas, $marca, $modelo, $sistema_operativo, $ram, $almacenamiento, $potencia, $tipo_conexion, $bateria, $impedancia, $horas_duracion, $horas_carga, $resolucion, $tipo, $vision_nocturna, $almacenamiento_camara, $conectividad)
{
    // Actualizar artículo
    $sql = "UPDATE articulo 
            SET idcategoria='$idcategoria', idsub_categorias='$idsub_categorias', codigo='$codigo', nombre='$nombre',
                stock='$stock', descripcion='$descripcion', imagen='$imagen'
            WHERE idarticulo='$idarticulo'";
    ejecutarConsulta($sql);

    if ($idcategoria == '20') {
        // Actualizar libro
        $sql_libro = "UPDATE libros 
                      SET editorial='$editorial', paginas='$paginas'
                      WHERE idarticulo='$idarticulo'";
        ejecutarConsulta($sql_libro);

        // Obtener idlibro
        $row_libro = ejecutarConsultaSimpleFila("SELECT idlibro FROM libros WHERE idarticulo='$idarticulo'");
        $idlibro = $row_libro ? $row_libro['idlibro'] : null;

        if ($idlibro) {
            // Eliminar autores previos
            ejecutarConsulta("DELETE FROM libro_autor WHERE idlibro='$idlibro'");

            // Insertar nuevos autores
            if (!empty($autores)) {
                if (!is_array($autores)) $autores = [$autores];
                foreach ($autores as $idautor) {
                    $sql_autor = "INSERT INTO libro_autor (idlibro, idautor) VALUES ('$idlibro', '$idautor')";
                    ejecutarConsulta($sql_autor);
                }
            }
        }
    }
    // Tecnología
    elseif ($idcategoria == '23') {
        if ($idsub_categorias == '11') {
            $sql_celular = "UPDATE celulares 
                            SET marca='$marca', modelo='$modelo', sistema_operativo='$sistema_operativo', ram='$ram', almacenamiento='$almacenamiento'
                            WHERE idarticulo='$idarticulo'";
            ejecutarConsulta($sql_celular);
        } elseif ($idsub_categorias == '12') {
            $sql_parlante = "UPDATE parlantes 
                             SET marca='$marca', potencia='$potencia', tipo_conexion='$tipo_conexion', bateria='$bateria',
                                 impedancia='$impedancia', horas_duracion='$horas_duracion', horas_carga='$horas_carga'
                             WHERE idarticulo='$idarticulo'";
            ejecutarConsulta($sql_parlante);
        } elseif ($idsub_categorias == '13') {
            $vision_nocturna = ($vision_nocturna == 'Sí') ? 1 : 0;
            $sql_camara = "UPDATE camaras 
                           SET marca='$marca', resolucion='$resolucion', tipo='$tipo', vision_nocturna='$vision_nocturna',
                               almacenamiento_camara='$almacenamiento_camara', conectividad='$conectividad'
                           WHERE idarticulo='$idarticulo'";
            ejecutarConsulta($sql_camara);
        }
    }

    return "Artículo actualizado correctamente";
}


// Método para eliminar un artículo (desactivarlo)
public function desactivar($idarticulo)
{
    $sql = "UPDATE articulo SET condicion='0' WHERE idarticulo='$idarticulo'";
    return ejecutarConsulta($sql);
}

// Método para activar un artículo
public function activar($idarticulo)
{
    $sql = "UPDATE articulo SET condicion='1' WHERE idarticulo='$idarticulo'";
    return ejecutarConsulta($sql);
}

// Método para mostrar los detalles de un artículo
public function mostrar($idarticulo)
{
    // Consulta principal con joins
    $sql = "SELECT 
                a.idarticulo, a.nombre, a.codigo, a.stock, a.descripcion, a.imagen, a.condicion,
                a.idcategoria, a.idsub_categorias, 
                l.idlibro, l.editorial, l.paginas,
                c.marca, c.modelo, c.sistema_operativo, c.ram, c.almacenamiento,
                p.marca AS parlante_marca, p.potencia, p.tipo_conexion, p.bateria, p.impedancia, p.horas_duracion, p.horas_carga, 
                cam.marca AS camara_marca, cam.resolucion, cam.tipo, cam.vision_nocturna, cam.almacenamiento_camara, cam.conectividad
            FROM articulo a
            LEFT JOIN libros l ON a.idarticulo = l.idarticulo
            LEFT JOIN celulares c ON a.idarticulo = c.idarticulo
            LEFT JOIN parlantes p ON a.idarticulo = p.idarticulo
            LEFT JOIN camaras cam ON a.idarticulo = cam.idarticulo
            WHERE a.idarticulo = '$idarticulo'";

    $data = ejecutarConsultaSimpleFila($sql);

    if ($data && !empty($data['idlibro'])) {
        // Obtener los autores asociados desde la tabla intermedia
        $sql_autores = "SELECT a.idautor, a.nombre 
                        FROM autores a 
                        INNER JOIN libro_autor la ON a.idautor = la.idautor
                        WHERE la.idlibro = '{$data['idlibro']}' AND a.condicion = 1";
        $autores = ejecutarConsulta($sql_autores);

        $data['autores'] = [];
        while ($reg = $autores->fetch_assoc()) {
            $data['autores'][] = [
                'idautor' => $reg['idautor'],
                'nombre' => $reg['nombre']
            ];
        }
    } else {
        $data['autores'] = [];
    }

    return $data;
}

// Método para listar todos los artículos
public function listar()
{
    $sql = "SELECT a.idarticulo, a.nombre, c.nombre as categoria , s.nombre as Sub_categoria, a.codigo, a.stock, a.imagen, a.condicion from articulo a
        inner join categoria c on c.idcategoria = a.idcategoria
        inner join sub_categorias s on s.idsub_categorias = a.idsub_categorias";
    return ejecutarConsulta($sql);
}

// Método para obtener los artículos activos
public function listarActivos()
{
    $sql = "SELECT a.idarticulo, a.nombre, c.nombre as categoria ,s.idsub_categorias, s.nombre as Sub_categoria, a.codigo, a.stock, a.imagen, a.condicion from articulo a
        inner join categoria c on c.idcategoria = a.idcategoria
        inner join sub_categorias s on s.idsub_categorias = a.idsub_categorias WHERE a.condicion='1'";
    return ejecutarConsulta($sql);
}

//Implementar un método para listar los registros activos, su último precio y el stock (vamos a unir con el último registro de la tabla detalle_ingreso)
public function listarActivosVenta()
{
    $sql="SELECT a.idarticulo,a.idcategoria,s.idsub_categorias,s.nombre as Sub_categoria ,c.nombre as categoria,a.codigo,a.nombre,a.stock,(SELECT precio_venta FROM detalle_ingreso WHERE idarticulo=a.idarticulo order by iddetalle_ingreso desc limit 0,1) as precio_venta,a.descripcion,a.imagen,a.condicion FROM articulo a INNER JOIN categoria c ON a.idcategoria=c.idcategoria inner join sub_categorias s on a.idsub_categorias = s.idsub_categorias WHERE a.condicion='1'";
    return ejecutarConsulta($sql);
}
public function listarRecientes()
{
    $sql = "SELECT 
                a.idarticulo,
                a.nombre,
                a.descripcion,
                a.imagen,
                (SELECT precio_venta 
                 FROM detalle_ingreso 
                 WHERE idarticulo = a.idarticulo 
                 ORDER BY iddetalle_ingreso DESC 
                 LIMIT 1) AS precio_venta,
                l.autor,
                l.editorial
            FROM articulo a
            INNER JOIN libros l ON a.idarticulo = l.idarticulo
            WHERE a.condicion = '1' 
              AND a.idcategoria = 20  /* ← solo libros (sacalo si querés todo tipo de artículos) */
            ORDER BY a.idarticulo DESC
            LIMIT 6";
    return ejecutarConsulta($sql);
}

}
?>
