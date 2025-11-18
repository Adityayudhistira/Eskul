<?php
$host = 'localhost';
$db = 'db_eskul';
$user = 'root';
$pass = 'aditya08';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Set error mode untuk menangani exception
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
    exit;
}