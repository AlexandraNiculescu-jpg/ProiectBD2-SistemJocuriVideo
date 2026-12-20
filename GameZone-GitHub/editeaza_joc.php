<?php
require_once __DIR__ . '/config/auth.php';
verifica_rol([1, 2]);
require_once "config/database.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit("ID-ul jocului nu este valid.");
}

// Preluăm jocul selectat
$stmt = $pdo->prepare(
    "SELECT * FROM jocuri WHERE id_joc = :id"
);
$stmt->execute([":id" => $id]);
$joc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$joc) {
    exit("Jocul nu a fost găsit.");
}

// Preluăm genurile și dezvoltatorii
$genuri = $pdo->query(
    "SELECT id_gen, denumire FROM genuri ORDER BY denumire"
)->fetchAll(PDO::FETCH_ASSOC);

$dezvoltatori = $pdo->query(
    "SELECT id_dezvoltator, nume FROM dezvoltatori ORDER BY nume"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>GameZone - Editează joc</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Stiluri personalizate -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-formular">

<!-- Meniu principal -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            🎮 GameZone
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#meniuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="meniuPrincipal">
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Acasă</a>
                <a class="nav-link" href="jocuri.php">Jocuri</a>
            </div>
        </div>

    </div>
</nav>

<!-- Formular de editare -->
<main class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8 col-xl-7">

            <div class="text-center mb-4">

                <div class="display-3">✏️</div>

                <h1 class="text-white fw-bold">
                    Editează jocul
                </h1>

                <p class="text-light">
                    Modifică informațiile jocului selectat.
                </p>

            </div>

            <div class="card formular-card">

                <div class="card-header formular-header text-white p-3">
                    <h5 class="mb-0">📋 Modifică detaliile jocului</h5>
                </div>

                <div class="card-body p-4">

                    <form action="actualizeaza_joc.php" method="POST">

                        <input type="hidden" name="id_joc"
                               value="<?= (int)$joc['id_joc'] ?>">

                        <div class="mb-3">
                            <label class="form-label text-white">
                                Titlu joc
                            </label>

                            <input type="text"
                                   name="titlu"
                                   class="form-control"
                                   maxlength="200"
                                   required
                                   value="<?= htmlspecialchars($joc['titlu'], ENT_QUOTES, 'UTF-8') ?>">
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">
                                    An lansare
                                </label>

                                <input type="number"
                                       name="an_lansare"
                                       class="form-control"
                                       value="<?= htmlspecialchars($joc['an_lansare'] ?? '') ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">
                                    Preț (lei)
                                </label>

                                <input type="number"
                                       name="pret"
                                       class="form-control"
                                       min="0"
                                       step="0.01"
                                       required
                                       value="<?= htmlspecialchars($joc['pret']) ?>">
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">
                                Genul jocului
                            </label>

                            <select name="id_gen"
                                    class="form-select"
                                    required>

                                <?php foreach ($genuri as $gen): ?>
                                    <option
                                        value="<?= (int)$gen['id_gen'] ?>"
                                        <?= $gen['id_gen'] == $joc['id_gen'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($gen['denumire']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">
                                Dezvoltator
                            </label>

                            <select name="id_dezvoltator"
                                    class="form-select"
                                    required>

                                <?php foreach ($dezvoltatori as $dezvoltator): ?>
                                    <option
                                        value="<?= (int)$dezvoltator['id_dezvoltator'] ?>"
                                        <?= $dezvoltator['id_dezvoltator'] == $joc['id_dezvoltator'] ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($dezvoltator['nume']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white">
                                Descriere
                            </label>

                            <textarea name="descriere"
                                      class="form-control"
                                      rows="4"><?= htmlspecialchars($joc['descriere'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn btn-success btn-lg">
                                ✓ Salvează modificările
                            </button>

                            <a href="jocuri.php" class="btn btn-outline-light btn-lg">
                                ← Anulează
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</main>

<!-- Footer -->
<footer class="text-center bg-dark text-white p-3 mt-5">
    © 2026 - GameZone | Evidența jocurilor video
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
