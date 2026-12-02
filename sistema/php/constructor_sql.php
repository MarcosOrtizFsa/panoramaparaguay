<?php
require_once __DIR__ . '/../../lib/app.php';
class Constructor_SQL{
	
	
	private AppDatabase $database;
	public $error = '';

	function __construct($host, $usua, $clav, $base) 
	{
		$this->database = new AppDatabase($host, $usua, $clav, $base);
	}

	public function EnviarQuery($query) 
	{
		return $this->database->legacyQuery((string) $query);
	}
}
?>
