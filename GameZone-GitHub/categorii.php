<?php
require_once 'config/database.php';

try {
    $sql = "SELECT id_gen, denumire, descriere
            FROM genuri
            ORDER BY denumire ASC";

    $stmt = $pdo->query($sql);
    $genuri = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Eroare la preluarea categoriilor.");
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Categorii de jocuri</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            Evidența jocurilor video
        </a>

        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Acasă</a>
            <a class="nav-link" href="jocuri.php">Jocuri</a>
            <a class="nav-link active" href="categorii.php">Categorii</a>
            <a class="nav-link" href="utilizatori.php">Utilizatori</a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <h1 class="text-primary mb-4">
        Categorii de jocuri
    </h1>

    <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Denumire</th>
                    <th>Descriere</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($genuri as $gen): ?>
                <tr>
                    <td><?= (int)$gen['id_gen'] ?></td>
                    <td><?= htmlspecialchars($gen['denumire']) ?></td>
                    <td><?= htmlspecialchars($gen['descriere'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($genuri)): ?>
                <tr>
                    <td colspan="3" class="text-center">
                        Nu există categorii în baza de date.
                    </td>
                </tr>
            <?php endif; ?>

            </tbody>

        </table>
    </div>

    <a href="index.php" class="btn btn-secondary">
        Înapoi la pagina principală
    </a>

</div>

<script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>
