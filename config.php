<?php
$host = 'localhost';
$db = 'cng_testing_plant'; // Replace with your DB name
$user = 'root';        // Default user in XAMPP
$pass = '';            // Default password is blank

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('DB Connection failed: ' . $e->getMessage());
}
?>