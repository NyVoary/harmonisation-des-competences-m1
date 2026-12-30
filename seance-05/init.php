<?php
use App\Core\Database;
require __DIR__ . '/config/config.php';
require __DIR__ . '/app/autoload.php';

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = Database::connexion();
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$stmt = $pdo->query('SELECT COUNT(*) FROM equipements');
$nb = $stmt->fetchColumn();
echo "Base créée : $nb équipements\n";
