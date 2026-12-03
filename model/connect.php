<?php
class connect
{
	public static function con()
	{
		$host = getenv('DB_HOST');
		$dbLogin = getenv('MYSQL_USER');
		$pass = getenv('MYSQL_PASSWORD');
		$db = getenv('MYSQL_DATABASE');

		try {
			$conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $dbLogin, $pass);
			$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			$conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
			return $conexion;
		}
		catch (PDOException $e) {
			error_log($e->getMessage());
			http_response_code(503);
			exit('No se pudo conectar con la base de datos.');
		}
	}
	public static function close(&$conexion)
	{
		$conexion = null;
	}
}
