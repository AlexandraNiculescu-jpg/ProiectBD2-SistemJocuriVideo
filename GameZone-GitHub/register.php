<?php
session_start();
require_once "config/database.php";

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nume = trim($_POST["nume_utilizator"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $parola = $_POST["parola"] ?? "";

    if ($nume === "" || $email === "" || $parola === "") {
        $mesaj = "Completează toate câmpurile.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mesaj = "Adresa de email nu este validă.";
    } elseif (strlen($parola) < 8) {
        $mesaj = "Parola trebuie să aibă cel puțin 8 caractere.";
    } else {
        $verificare = $pdo->prepare(
            "SELECT id_utilizator FROM utilizatori
             WHERE nume_utilizator = ? OR email = ?"
        );
        $verificare->execute([$nume, $email]);

        if ($verificare->fetch()) {
            $mesaj = "Numele de utilizator sau emailul există deja.";
        } else {
            $total = (int) $pdo->query(
                "SELECT COUNT(*) FROM utilizatori"
            )->fetchColumn();

            $rol = 3;
            $hash = password_hash($parola, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO utilizatori
                 (nume_utilizator, email, parola_hash, id_rol)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$nume, $email, $hash, $rol]);

            $mesaj = "Contul a fost creat cu succes! Te poți autentifica.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Înregistrare - GameZone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">
                <h2 class="text-center mb-4">Creează un cont GameZone</h2>

                <?php if ($mesaj !== ""): ?>
                    <div class="alert alert-info">
                        <?= htmlspecialchars($mesaj) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nume utilizator</label>
                        <input type="text" name="nume_utilizator"
                               class="form-control" maxlength="50" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email"
                               class="form-control" maxlength="150" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Parolă</label>
                        <input type="password" name="parola"
                               class="form-control" minlength="8" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Înregistrare
                    </button>
                </form>

                <p class="text-center mt-3">
                    Ai deja cont?
                    <a href="login.php">Autentifică-te</a>
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
