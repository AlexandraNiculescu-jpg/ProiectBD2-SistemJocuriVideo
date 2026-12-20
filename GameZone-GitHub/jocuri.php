<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/database.php';

// Identificăm rolul utilizatorului conectat
$rolCurent = (int)($_SESSION['id_rol'] ?? 0);

// Stabilim permisiunile
$poateAdaugaEdita = in_array($rolCurent, [1, 2], true);
$poateSterge = ($rolCurent === 1);

$afiseazaActiuni = $poateAdaugaEdita || $poateSterge;
$colspanTabel = $afiseazaActiuni ? 8 : 7;

// Preluăm filtrele din URL
$cautare = trim($_GET['cautare'] ?? '');
$id_gen_selectat = filter_input(INPUT_GET, 'id_gen', FILTER_VALIDATE_INT);

if (!$id_gen_selectat || $id_gen_selectat < 1) {
    $id_gen_selectat = '';
}

try {
    // Preluăm genurile
    $stmtGenuri = $pdo->query(
        "SELECT id_gen, denumire FROM genuri ORDER BY denumire ASC"
    );
    $genuri = $stmtGenuri->fetchAll(PDO::FETCH_ASSOC);

    // Interogarea pentru jocuri
    $sql = "SELECT
        j.id_joc,
        j.titlu,
        j.an_lansare,
        j.pret,
        j.descriere,
        g.denumire AS nume_gen,
        d.nume AS nume_dezvoltator
    FROM jocuri j
    INNER JOIN genuri g ON j.id_gen = g.id_gen
    INNER JOIN dezvoltatori d ON j.id_dezvoltator = d.id_dezvoltator
    WHERE 1=1";

    $parametri = [];

    if ($cautare !== '') {
        $sql .= " AND j.titlu LIKE :cautare";
        $parametri[':cautare'] = '%' . $cautare . '%';
    }

    if ($id_gen_selectat !== '') {
        $sql .= " AND j.id_gen = :id_gen";
        $parametri[':id_gen'] = $id_gen_selectat;
    }

    $sql .= " ORDER BY j.titlu ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($parametri);
    $jocuri = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Eroare la preluarea datelor.");
}
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>GameZone - Lista jocurilor</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Stiluri personalizate -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-jocuri">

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
                <a class="nav-link active" href="jocuri.php">Jocuri</a>
            </div>
        </div>

    </div>
</nav>

<!-- Conținut -->
<main class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

        <div>
            <h1 class="text-white fw-bold mb-1">
                Biblioteca de jocuri
            </h1>

            <p class="text-light mb-0">
                Gestionează colecția ta de jocuri video.
            </p>
        </div>

        <!-- Butonul Adaugă joc apare doar administratorului și editorului -->
        <?php if ($poateAdaugaEdita): ?>
            <a href="adauga_joc.php" class="btn btn-success btn-lg">
                + Adaugă joc
            </a>
        <?php endif; ?>

    </div>

    <!-- Căutare și filtrare -->
    <div class="card filtru-card mb-4">

        <div class="card-body p-4">

            <h5 class="text-white mb-3">
                🔎 Caută și filtrează jocurile
            </h5>

            <form method="GET" action="jocuri.php">

                <div class="row g-3">

                    <div class="col-md-5">
                        <label for="cautare" class="form-label text-light">
                            Caută după titlu
                        </label>

                        <input
                            type="text"
                            name="cautare"
                            id="cautare"
                            class="form-control"
                            placeholder="Ex: Cyberpunk 2077"
                            value="<?= htmlspecialchars($cautare, ENT_QUOTES, 'UTF-8') ?>"
                        >
                    </div>

                    <div class="col-md-5">
                        <label for="id_gen" class="form-label text-light">
                            Filtrează după gen
                        </label>

                        <select name="id_gen" id="id_gen" class="form-select">
                            <option value="">Toate genurile</option>

                            <?php foreach ($genuri as $gen): ?>
                                <option
                                    value="<?= (int)$gen['id_gen'] ?>"
                                    <?= (string)$id_gen_selectat === (string)$gen['id_gen'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($gen['denumire'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            Caută
                        </button>
                    </div>

                </div>

                <div class="mt-3">
                    <a href="jocuri.php" class="btn btn-outline-light btn-sm">
                        Resetează filtrele
                    </a>
                </div>

            </form>

        </div>
    </div>

    <!-- Tabelul jocurilor -->
    <div class="card tabel-card">

        <div class="card-header bg-dark text-white p-3">
            <h5 class="mb-0">📚 Jocurile înregistrate</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-dark table-hover table-striped align-middle mb-0">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titlu</th>
                            <th>An lansare</th>
                            <th>Preț</th>
                            <th>Gen</th>
                            <th>Dezvoltator</th>
                            <th>Descriere</th>

                            <?php if ($afiseazaActiuni): ?>
                                <th>Acțiuni</th>
                            <?php endif; ?>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($jocuri as $joc): ?>

                        <tr>
                            <td><?= (int)$joc['id_joc'] ?></td>

                            <td class="fw-bold">
                                <?= htmlspecialchars($joc['titlu'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars((string)($joc['an_lansare'] ?? '-'), ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td class="text-info fw-bold">
                                <?= number_format((float)$joc['pret'], 2) ?> lei
                            </td>

                            <td>
                                <span class="badge text-bg-primary">
                                    <?= htmlspecialchars($joc['nume_gen'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($joc['nume_dezvoltator'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($joc['descriere'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <!-- Acțiuni afișate în funcție de rol -->
                            <?php if ($afiseazaActiuni): ?>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">

                                        <!-- Administratorul și editorul pot edita -->
                                        <?php if ($poateAdaugaEdita): ?>
                                            <a href="editeaza_joc.php?id=<?= (int)$joc['id_joc'] ?>"
                                               class="btn btn-warning btn-sm">
                                                Editează
                                            </a>
                                        <?php endif; ?>

                                        <!-- Doar administratorul poate șterge -->
                                        <?php if ($poateSterge): ?>
                                            <form action="sterge_joc.php"
                                                  method="POST"
                                                  onsubmit="return confirm('Sigur dorești să ștergi acest joc?');">

                                                <input type="hidden"
                                                       name="id_joc"
                                                       value="<?= (int)$joc['id_joc'] ?>">

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    Șterge
                                                </button>

                                            </form>
                                        <?php endif; ?>

                                    </div>
                                </td>
                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                    <?php if (empty($jocuri)): ?>

                        <tr>
                            <td colspan="<?= $colspanTabel ?>" class="text-center text-light p-4">
                                Nu am găsit jocuri care să corespundă criteriilor selectate.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>
        </div>
    </div>

    <a href="index.php" class="btn btn-outline-light mt-4">
        ← Înapoi la pagina principală
    </a>

</main>

<!-- Footer -->
<footer class="text-center bg-dark text-white p-3 mt-5">
    © 2026 - GameZone | Evidența jocurilor video
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
