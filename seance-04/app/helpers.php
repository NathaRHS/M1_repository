<?php




function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}


function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $chemin): string
{
    return '/' . ltrim($chemin, '/');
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
