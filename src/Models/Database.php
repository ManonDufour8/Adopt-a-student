<?php

namespace Models;

use Exception;
use PDO;

class Database
{
	protected $db;

	public function __construct()
	{
		try {
		$this->db = new PDO('mysql:host=sql308.infinityfree.com; dbname=if0_43722563_adoptStudent; charset=utf8', 'if0_43722563', 'tXSKCrH8FHFaw8r');
		// $this->db = new PDO('mysql:host=mysql-con;dbname=database;charset=utf8', 'user', 'password');
		} catch (Exception $e) {
			die('Erreur : ' . $e->getMessage());
		}
	}

	public function __destruct()
	{
		$this->db = NULL;
	}
}
