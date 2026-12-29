<?php
spl_autoload_register(function (string $classe): void {
    $prefixe = '___\\';
    if (!str_starts_with($classe, $prefixe)) {
        return;
    }

    $chemin = __DIR__ . '/' . str_replace('\\', '___', substr($classe, strlen($prefixe))) . '.php';
    if (is_file($chemin)) {
        require $chemin;
    }
});
