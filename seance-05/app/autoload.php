<?php
spl_autoload_register(function (string $classe): void {
    $prefixe = 'App\\';
    if (!str_starts_with($classe, $prefixe)) {
        return;
    }

    $sans_prefixe = substr($classe, strlen($prefixe));
    $relatif      = str_replace('\\', '/', $sans_prefixe);
    $chemin       = __DIR__ . '/' . $relatif . '.php';
    if (is_file($chemin)) {
        require $chemin;
    }
});
