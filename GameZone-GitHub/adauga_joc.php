<?php
require_once __DIR__ . '/config/auth.php';
verifica_rol([1, 2]);
require_once "config/database.php";

$sqlGenuri = "SELECT id_gen, denumire FROM genuri ORDER BY denumire";
$sqlDezvoltatori = "SELECT id_dezvoltator, nume FROM dezvoltatori ORDER BY nume";

$genuri = $pdo->query($sqlGenuri)->fetchAll(PDO::FETCH_ASSOC);
$dezvoltatori = $pdo->query($sqlDezvoltatori)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>GameZone - Adaugă joc</title>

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

<!-- Formular -->
<main class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-8 col-xl-7">

            <div class="text-center mb-4">

                <div class="display-3">➕</div>

                <h1 class="text-white fw-bold">
                    Adaugă un joc video
                </h1>

                <p class="text-light">
                    Completează informațiile despre jocul pe care dorești să îl înregistrezi.
                </p>

            </div>

            <div class="card formular-card">

                <div class="card-header formular-header text-white p-3">
                    <h5 class="mb-0">📋 Detalii joc</h5>
                </div>

                <div class="card-body p-4">

                    <form action="salveaza_joc.php" method="POST">

                        <div class="mb-3">
                            <label class="form-label text-white">
                                Titlu joc
                            </label>

                            <input type="text"
                                   name="titlu"
                                   class="form-control"
                                   maxlength="200"
                                   placeholder="Introdu titlul jocului"
                                   required>
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">
                                    An lansare
                                </label>

                                <input type="number"
                                       name="an_lansare"
                                       class="form-control"
                                       placeholder="Ex: 2020">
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
                                       value="0"
                                       required>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">
                                Genul jocului
                            </label>

                            <select name="id_gen"
                                    class="form-select"
                                    required>

                                <option value="">Alege genul</option>

                                <?php foreach ($genuri as $gen): ?>
                                    <option value="<?= (int)$gen['id_gen'] ?>">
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

                                <option value="">Alege dezvoltatorul</option>

                                <?php foreach ($dezvoltatori as $dezvoltator): ?>
                                    <option value="<?= (int)$dezvoltator['id_dezvoltator'] ?>">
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
                                      rows="4"
                                      placeholder="Scrie câteva informații despre joc..."></textarea>
                        </div>

                        <div class="d-flex flex-wrap gap-2">

                            <button type="submit" class="btn btn-success btn-lg">
                                ✓ Salvează jocul
                            </button>

                            <a href="jocuri.php" class="btn btn-outline-light btn-lg">
                                ← Înapoi la jocuri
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
