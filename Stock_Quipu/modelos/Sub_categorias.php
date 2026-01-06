<?php 
// Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class SubCategoria
{
    // Implementamos nuestro constructor
    public function __construct()
    {

    }

    // Implementamos un método para insertar registros
    public function insertar($nombre, $idcategoria)
    {
        $sql = "INSERT INTO sub_categorias (nombre, idcategoria, condicion)
                VALUES ('$nombre', '$idcategoria', '1')";
        return ejecutarConsulta($sql);
    }

    // Implementamos un método para editar registros
    public function editar($idsub_categorias, $nombre, $idcategoria)
    {
        $sql = "UPDATE sub_categorias SET nombre='$nombre', idcategoria='$idcategoria' WHERE idsub_categorias='$idsub_categorias'";
        return ejecutarConsulta($sql);
    }

    // Implementamos un método para desactivar categorías
    public function desactivar($idsub_categorias)
    {
        $sql = "UPDATE sub_categorias SET condicion='0' WHERE idsub_categorias='$idsub_categorias'";
        return ejecutarConsulta($sql);
    }

    // Implementamos un método para activar categorías
    public function activar($idsub_categorias)
    {
        $sql = "UPDATE sub_categorias SET condicion='1' WHERE idsub_categorias='$idsub_categorias'";
        return ejecutarConsulta($sql);
    }

    // Implementar un método para mostrar los datos de un registro a modificar
    public function mostrar($idsub_categorias)
    {
        $sql = "SELECT * FROM sub_categorias WHERE idsub_categorias='$idsub_categorias'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Implementar un método para listar los registros
    public function listar()
    {
        $sql = "SELECT sc.idsub_categorias, sc.nombre as nombre_sub_categorias, c.nombre as nombre_categoria, sc.condicion 
                FROM sub_categorias sc
                JOIN categoria c ON sc.idcategoria = c.idcategoria";
        return ejecutarConsulta($sql);
    }

    // Implementar un método para listar los registros y mostrar en el select
    public function select()
    {
        $sql = "SELECT * FROM sub_categorias WHERE condicion=1";
        return ejecutarConsulta($sql);        
    }

	// Método para listar subcategorías según la categoría
    public function selectPorCategoria($idcategoria)
    {
        $sql = "SELECT idsub_categorias, nombre FROM sub_categorias WHERE idcategoria = '$idcategoria'";
        return ejecutarConsulta($sql); // Ejecutar la consulta y devolver los resultados
    }
}

?>
