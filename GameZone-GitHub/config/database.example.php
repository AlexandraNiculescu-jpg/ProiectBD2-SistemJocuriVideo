<?php

$host = 'localhost';
$dbname = 'evidenta_jocuri';
$username = 'root';
$password = 'PAROLA_LOCALA_A_BAZEI_TALE';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {
    die("Eroare la conectarea la baza de date.");
}
