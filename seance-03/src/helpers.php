<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// PROVISOIRE (partie 2) : sera remplacée en partie 3 par la version qui affiche templates/erreur.php
function erreur(int $code, string $message): void
{
    http_response_code($code);
    echo $code . ' : ' . $message;
    exit;
}
