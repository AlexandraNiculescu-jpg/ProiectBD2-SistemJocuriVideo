<?php
require_once __DIR__ . '/config/auth.php';
verifica_rol([1, 2]);
require_once "config/database.php";

// Acceptăm ștergerea doar prin POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: jocuri.php");
    exit;
}

// Preluăm ID-ul jocului
$id = filter_input(INPUT_POST, "id_joc", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("ID-ul jocului nu este valid.");
}

try {
    $sql = "DELETE FROM jocuri WHERE id_joc = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([":id" => $id]);

    header("Location: jocuri.php");
    exit;

} catch (PDOException $e) {
    exit("Nu s-a putut șterge jocul. Verifică dacă există înregistrări asociate.");
}