<?php
session_start();
require_once "config/database.php";

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nume = trim($_POST["nume_utilizator"] ?? "");
    $parola = $_POST["parola"] ?? "";

    $stmt = $pdo->prepare(
        "SELECT u.id_utilizator, u.nume_utilizator,
                u.parola_hash, u.id_rol, r.denumire_rol
         FROM utilizatori u
         INNER JOIN roluri r ON u.id_rol = r.id_rol
         WHERE u.nume_utilizator = ?"
    );

    $stmt->execute([$nume]);
    $utilizator = $stmt->fetch();

    if ($utilizator && password_verify($parola, $utilizator["parola_hash"])) {
        session_regenerate_id(true);

        $_SESSION["id_utilizator"] = $utilizator["id_utilizator"];
        $_SESSION["nume_utilizator"] = $utilizator["nume_utilizator"];
        $_SESSION["id_rol"] = $utilizator["id_rol"];
        $_SESSION["rol"] = $utilizator["denumire_rol"];

        header("Location: index.php");
        exit;
    } else {
        $mesaj = "Nume de utilizator sau parolă incorectă.";
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Autentificare - GameZone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card p-4">
                <h2 class="text-center mb-4">Autentificare GameZone</h2>

                <?php if ($mesaj !== ""): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($mesaj) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nume utilizator</label>
                        <input type="text" name="nume_utilizator"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Parolă</label>
                        <input type="password" name="parola"
                               class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Autentificare
                    </button>
                </form>

                <p class="text-center mt-3">
                    Nu ai cont?
                    <a href="register.php">Înregistrează-te</a>
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
