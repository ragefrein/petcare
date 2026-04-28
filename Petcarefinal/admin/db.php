<?php
$host = 'localhost';
$db = 'pet_care';
$user = 'root';
$pass = '';

// The DSN must start with "mysql:"
$dsn = "mysql:host=$host;dbname=$db";

try {
	$pdo = new PDO($dsn, $user, $pass);
} catch (\PDOException $e) {
	// This is where the "could not find driver" error originates
	die("Connection Failed: " . $e->getMessage());
}
?>