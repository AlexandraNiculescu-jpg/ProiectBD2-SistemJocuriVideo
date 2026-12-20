
<?php
require_once 'config/database.php';

try {
    $sql = "SELECT
                u.id_utilizator,
                u.nume_utilizator,
                u.email,
                u.data_inregistrarii,
                r.denumire_rol AS nume_rol
            FROM utilizatori u
            INNER JOIN roluri r ON u.id_rol = r.id_rol
            ORDER BY u.id_utilizator ASC";

    $stmt = $pdo->query($sql);
    $utilizatori = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Eroare la preluarea utilizatorilor.");
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Utilizatori</title>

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
            <a class="nav-link" href="categorii.php">Categorii</a>
            <a class="nav-link active" href="utilizatori.php">Utilizatori</a>
        </div>

    </div>
</nav>

<div class="container mt-5">

    <h1 class="text-primary mb-4">
        Lista utilizatorilor
    </h1>

    <div class="table-responsive">

        <table class="table table-striped table-bordered table-hover">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nume utilizator</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Data înregistrării</th>
                </tr>
            </thead>

            <tbody>

            <?php foreach ($utilizatori as $utilizator): ?>
                <tr>

                    <td>
                        <?= (int)$utilizator['id_utilizator'] ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($utilizator['nume_utilizator']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($utilizator['email']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($utilizator['nume_rol']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($utilizator['data_inregistrarii'] ?? '-') ?>
                    </td>

                </tr>
            <?php endforeach; ?>

            <?php if (empty($utilizatori)): ?>
                <tr>
                    <td colspan="5" class="text-center">
                        Nu există utilizatori înregistrați.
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
