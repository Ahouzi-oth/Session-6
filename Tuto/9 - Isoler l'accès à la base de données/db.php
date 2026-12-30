<?php
$host = 'localhost';
$dbname = 'bibliotheque';
$username = 'root';
$password = 'Ahouzi2008'; 
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
echo " ";
}

 catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>