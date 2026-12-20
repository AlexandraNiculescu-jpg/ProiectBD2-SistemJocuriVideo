<?php
require_once __DIR__ . '/config/auth.php';
verifica_autentificare();
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: jocuri.php");
    exit;
}

$id = filter_input(INPUT_POST, "id_joc", FILTER_VALIDATE_INT);
$titlu = trim($_POST["titlu"] ?? "");
$an = $_POST["an_lansare"] ?? "";
$pret = $_POST["pret"] ?? "";
$id_gen = filter_input(INPUT_POST, "id_gen", FILTER_VALIDATE_INT);
$id_dezvoltator = filter_input(
    INPUT_POST,
    "id_dezvoltator",
    FILTER_VALIDATE_INT
);
$descriere = trim($_POST["descriere"] ?? "");

if (
    !$id || $id < 1 ||
    $titlu === "" ||
    strlen($titlu) > 200 ||
    !is_numeric($pret) ||
    (float)$pret < 0 ||
    !$id_gen || $id_gen < 1 ||
    !$id_dezvoltator || $id_dezvoltator < 1 ||
    ($an !== "" && !ctype_digit((string)$an))
) {
    exit("Date invalide. Verifică formularul.");
}

if ($an !== "" && (int)$an > 32767) {
    exit("Anul lansării nu este valid.");
}

try {
    $sql = "UPDATE jocuri SET
                titlu = :titlu,
                an_lansare = :an,
                pret = :pret,
                id_gen = :id_gen,
                id_dezvoltator = :id_dezvoltator,
                descriere = :descriere
            WHERE id_joc = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":titlu" => $titlu,
        ":an" => $an === "" ? null : (int)$an,
        ":pret" => $pret,
        ":id_gen" => $id_gen,
        ":id_dezvoltator" => $id_dezvoltator,
        ":descriere" => $descriere,
        ":id" => $id
    ]);

    header("Location: jocuri.php");
    exit;

} catch (PDOException $e) {
    exit("Nu s-au putut actualiza datele jocului. Verifică informațiile.");
}
