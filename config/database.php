<?php
// config/database.php
$host = '127.0.0.1'; // Using the IP explicitly works best with port forwarding
$port = '5009';      // The new operational port we opened in XAMPP
$db   = 'retail_db';
$user = 'root';
$pass = '';     
$charset = 'utf8mb4';

// We explicitly inject the port parameter here
$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
