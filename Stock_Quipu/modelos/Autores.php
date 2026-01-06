<?php 
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Autores
{
	//Implementamos nuestro constructor
	public function __construct()
	{

	}

	//Implementamos un método para insertar registros
	public function insertar($nombre)
	{
		$sql="INSERT INTO autores (nombre,condicion)
		VALUES ('$nombre','1')";
		return ejecutarConsulta($sql);
	}

	//Implementamos un método para editar registros
	public function editar($idautor,$nombre)
	{
		$sql="UPDATE autores SET nombre='$nombre' WHERE idautor='$idautor'";
		return ejecutarConsulta($sql);
	}

	//Implementamos un método para desactivar categorías
	public function desactivar($idautor)
	{
		$sql="UPDATE autores SET condicion='0' WHERE idautor='$idautor'";
		return ejecutarConsulta($sql);
	}

	//Implementamos un método para activar categorías
	public function activar($idautor)
	{
		$sql="UPDATE autores SET condicion='1' WHERE idautor='$idautor'";
		return ejecutarConsulta($sql);
	}

	//Implementar un método para mostrar los datos de un registro a modificar
	public function mostrar($idautor)
	{
		$sql="SELECT * FROM autores WHERE idautor='$idautor'";
		return ejecutarConsultaSimpleFila($sql);
	}

	//Implementar un método para listar los registros
	public function listar()
	{
		$sql="SELECT * FROM autores";
		return ejecutarConsulta($sql);		
	}
	//Implementar un método para listar los registros y mostrar en el select
	public function select()
	{
		$sql="SELECT * FROM autores where condicion=1";
		return ejecutarConsulta($sql);		
	}
	public function autoresPorLibro($idlibro)
	{
		$sql = "SELECT a.idautor, a.nombre 
				FROM libro_autor la
				INNER JOIN autores a ON la.idautor = a.idautor
				WHERE la.idlibro = '$idlibro'";
		return ejecutarConsulta($sql);
	}
	public function listar_activos()
	{
		$sql = "SELECT * FROM autores where condicion = 1";
		return ejecutarConsulta($sql);		
	}


}

?>