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

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}


function vue(string $gabarit, array $donnees, string $titre): void
{
    extract($donnees);                                     // transforme le tableau en variables

    ob_start();                                             // met l'affichage de côté
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();                                  // récupère ce qui a été mis de côté

    require RACINE . '/templates/layout.php';
}

function url(string $chemin): string
{
    return '/' . ltrim($chemin, '/');
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function poser_message(string $message): void
{
    $_SESSION['message'] = $message;
}

function lire_message(): ?string
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}

function classe_etat(string $etat): string
{
    if ($etat === 'Disponible') {
        return 'success';
    } elseif ($etat === 'Prêté') {
        return 'warning';
    } elseif ($etat === 'En panne') {
        return 'danger';
    }
    return 'secondary';
}