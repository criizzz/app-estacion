<?php 


	/**
	 * 
	 * BDAbstract.php esta clase es solo para realizar la conexión contra la base de datos
	 * 
	 * 
	 * */

	/**
	 * 
	 */
	class DBAbstract
	{

		protected $db;
		
		/*Cuando se crea el objeto se genera la conexion a la base de datos*/
		function __construct()
		{
			$this->db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
			
			if ($this->db->connect_error) {
				die("Connection failed: " . $this->db->connect_error);
			}
		}

		/*Por ahora solo sirve para hacer select*/
		
		public function query($ssql){
			$result = $this->db->query($ssql);
			if ($result === true) {
				return true;
			}
			if ($result) {
				return $result->fetch_all(MYSQLI_ASSOC);
			}
			return [];
		}
	}


 ?>