<?php
require_once __DIR__ . '/config/auth.php';

// Verificăm autentificarea
$este_autentificat = isset($_SESSION['id_utilizator']);

$nume_utilizator = $_SESSION['nume_utilizator'] ?? '';
$rolCurent = (int)($_SESSION['id_rol'] ?? 0);

// Stabilim denumirea rolului
$roluri = [
    1 => 'Administrator',
    2 => 'Editor',
    3 => 'Utilizator'
];

$denumireRol = $roluri[$rolCurent] ?? 'Vizitator';

// Stabilim permisiunile
$poateAdaugaEdita = in_array($rolCurent, [1, 2], true);
$poateSterge = ($rolCurent === 1);
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>GameZone - Evidența jocurilor video</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="pagina-principala">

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

                    <a class="nav-link active" href="index.php">
                        Acasă
                    </a>

                    <a class="nav-link" href="jocuri.php">
                        Jocuri
                    </a>

                    <?php if ($este_autentificat): ?>

                        <span class="nav-link text-info">
                            Salut,
                            <?= htmlspecialchars($nume_utilizator, ENT_QUOTES, 'UTF-8') ?>!
                        </span>

                        <span class="nav-link">
                            <span class="badge bg-primary">
                                <?= htmlspecialchars($denumireRol, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </span>

                        <a class="nav-link text-warning" href="logout.php">
                            Deconectare
                        </a>

                    <?php else: ?>

                        <a class="nav-link" href="login.php">
                            Autentificare
                        </a>

                        <a class="nav-link" href="register.php">
                            Înregistrare
                        </a>

                    <?php endif; ?>

                </div>

            </div>
        </div>
    </nav>

    <!-- Conținut principal -->
    <main class="container py-5">

        <!-- Secțiunea de prezentare -->
        <section class="hero-section text-center p-5 rounded-4">

            <div class="mb-3 display-3">🎮</div>

            <h1 class="display-4 fw-bold text-white">
                Bine ai venit în GameZone!
            </h1>

            <p class="lead text-light mt-3">
                Platforma ta pentru evidența și gestionarea
                jocurilor video.
            </p>

            <?php if ($este_autentificat): ?>

                <p class="text-info mt-3">
                    Ești conectat ca
                    <strong>
                        <?= htmlspecialchars($denumireRol, ENT_QUOTES, 'UTF-8') ?>
                    </strong>.
                </p>

            <?php else: ?>

                <p class="text-light mt-3">
                    Autentifică-te pentru a beneficia de toate funcționalitățile disponibile.
                </p>

            <?php endif; ?>

            <a href="jocuri.php" class="btn btn-primary btn-lg mt-3">
                Explorează jocurile
            </a>

            <?php if (!$este_autentificat): ?>

                <div class="mt-3">

                    <a href="login.php" class="btn btn-outline-light btn-lg">
                        Autentificare
                    </a>

                    <a href="register.php" class="btn btn-success btn-lg">
                        Creează cont
                    </a>

                </div>

            <?php endif; ?>

        </section>

        <!-- Carduri funcționale -->
        <section class="row g-4 mt-4">

            <!-- Biblioteca de jocuri - disponibilă tuturor -->
            <div class="col-md-4">

                <div class="card dashboard-card h-100 text-center p-4">

                    <div class="display-5">📚</div>

                    <h4 class="mt-3">
                        Bibliotecă de jocuri
                    </h4>

                    <p class="text-secondary">
                        Vizualizează, caută și filtrează jocurile înregistrate în baza de date.
                    </p>

                    <a href="jocuri.php" class="btn btn-outline-primary mt-auto">
                        Vezi jocurile
                    </a>

                </div>

            </div>

            <!-- Adăugare jocuri - administrator și editor -->
            <?php if ($poateAdaugaEdita): ?>

                <div class="col-md-4">

                    <div class="card dashboard-card h-100 text-center p-4">

                        <div class="display-5">➕</div>

                        <h4 class="mt-3">
                            Adaugă jocuri
                        </h4>

                        <p class="text-secondary">
                            Înregistrează jocuri noi în colecția GameZone.
                        </p>

                        <a href="adauga_joc.php" class="btn btn-outline-primary mt-auto">
                            Adaugă un joc
                        </a>

                    </div>

                </div>

            <?php endif; ?>

            <!-- Administrare - doar administrator și editor -->
            <?php if ($poateAdaugaEdita): ?>

                <div class="col-md-4">

                    <div class="card dashboard-card h-100 text-center p-4">

                        <div class="display-5">⚙️</div>

                        <h4 class="mt-3">
                            Administrare
                        </h4>

                        <?php if ($poateSterge): ?>

                            <p class="text-secondary">
                                Gestionează colecția prin adăugarea, editarea și ștergerea jocurilor.
                            </p>

                        <?php else: ?>

                            <p class="text-secondary">
                                Gestionează colecția prin adăugarea și editarea jocurilor.
                            </p>

                        <?php endif; ?>

                        <a href="jocuri.php" class="btn btn-outline-primary mt-auto">
                            Gestionează jocurile
                        </a>

                    </div>

                </div>

            <?php endif; ?>

            <!-- Card informativ pentru utilizator -->
            <?php if ($este_autentificat && !$poateAdaugaEdita): ?>

                <div class="col-md-4">

                    <div class="card dashboard-card h-100 text-center p-4">

                        <div class="display-5">👤</div>

                        <h4 class="mt-3">
                            Contul meu
                        </h4>

                        <p class="text-secondary">
                            Ești conectat ca utilizator. Poți consulta și explora biblioteca de jocuri.
                        </p>

                        <a href="jocuri.php" class="btn btn-outline-primary mt-auto">
                            Descoperă jocuri
                        </a>

                    </div>

                </div>

            <?php endif; ?>

            <!-- Card pentru vizitator -->
            <?php if (!$este_autentificat): ?>

                <div class="col-md-4">

                    <div class="card dashboard-card h-100 text-center p-4">

                        <div class="display-5">👤</div>

                        <h4 class="mt-3">
                            Cont GameZone
                        </h4>

                        <p class="text-secondary">
                            Creează un cont pentru a te autentifica pe platformă.
                        </p>

                        <a href="register.php" class="btn btn-outline-primary mt-auto">
                            Înregistrare
                        </a>

                    </div>

                </div>

            <?php endif; ?>

        </section>

    </main>

    <!-- Footer -->
    <footer class="text-center bg-dark text-white p-3 mt-5">
        © 2026 - GameZone | Evidența jocurilor video
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
