<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function verifica_autentificare() {
    if (!isset($_SESSION['id_utilizator'])) {
        header("Location: /proiect/login.php");
        exit;
    }
}

function verifica_rol(array $roluriPermise) {
    verifica_autentificare();

    $rol = (int)($_SESSION['id_rol'] ?? 0);

    if (!in_array($rol, $roluriPermise, true)) {
        http_response_code(403);
        exit("Nu ai permisiunea necesară pentru această operație.");
    }
}