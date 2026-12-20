<?php
require_once __DIR__ . '/config/auth.php';
verifica_rol([1, 2]);
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: adauga_joc.php");
    exit;
}

$titlu = trim($_POST["titlu"] ?? "");
$an_lansare = $_POST["an_lansare"] ?? "";
$pret = $_POST["pret"] ?? "";
$id_gen = $_POST["id_gen"] ?? "";
$id_dezvoltator = $_POST["id_dezvoltator"] ?? "";
$descriere = trim($_POST["descriere"] ?? "");

if (
    $titlu === "" ||
    $pret === "" ||
    !is_numeric($pret) ||
    (float)$pret < 0 ||
    !ctype_digit((string)$id_gen) ||
    !ctype_digit((string)$id_dezvoltator) ||
    ($an_lansare !== "" && !ctype_digit((string)$an_lansare))
) {
    exit("Date invalide. Verifică formularul și încearcă din nou.");
}

if ($an_lansare !== "" &&
    ((int)$an_lansare < 0 || (int)$an_lansare > 32767)) {
    exit("Anul lansării nu este valid.");
}

try {
    $sql = "INSERT INTO jocuri
            (titlu, an_lansare, pret, id_gen, id_dezvoltator, descriere)
            VALUES
            (:titlu, :an_lansare, :pret, :id_gen, :id_dezvoltator, :descriere)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":titlu" => $titlu,
        ":an_lansare" => $an_lansare === "" ? null : (int)$an_lansare,
        ":pret" => $pret,
        ":id_gen" => (int)$id_gen,
        ":id_dezvoltator" => (int)$id_dezvoltator,
        ":descriere" => $descriere
    ]);

    header("Location: jocuri.php");
    exit;

} catch (PDOException $e) {
    exit("Nu s-a putut salva jocul. Verifică datele introduse.");
}
