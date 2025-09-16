<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=test", "root", "");
    echo "✅ Connection successful!";
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}
?>