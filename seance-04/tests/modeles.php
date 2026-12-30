<?php
use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

define('DB_FILE', sys_get_temp_dir() . '/pret_test_' . uniqid() . '.sqlite');
require __DIR__ . '/../config/config.php';
require RACINE . '/app/autoload.php';

$pdo = Database::connexion();
$pdo->exec(file_get_contents(__DIR__ . '/../schema.sql'));

$echecs = 0;
function verifier(bool $condition, string $message): void {
    global $echecs;
    if ($condition) {
        echo "OK     $message\n";
    } else {
        echo "ÉCHEC  $message\n";
        $echecs++;
    }
}

verifier(count(Equipement::tous()) === 4, 'tous() sans recherche renvoie 4 équipements');

$cam = Equipement::tous('Cam');
verifier(
    count($cam) === 1 && $cam[0]['reference'] === 'CA-007',
    'tous("Cam") renvoie seulement la caméra'
);

verifier(Equipement::trouver(3)['reference'] === 'RP-003', 'trouver(3) renvoie RP-003');
verifier(Equipement::trouver(999) === false, 'trouver(999) renvoie false');

$disponibles = Equipement::disponibles();
verifier(count($disponibles) === 2, 'disponibles() renvoie 2 équipements disponibles');

$valeurs = [
    'nom'           => 'Test',
    'email'         => 't@example.com',
    'equipement_id' => 3,
    'date_sortie'   => '2026-12-10',
    'date_retour'   => '2026-12-12',
    'remarques'     => '',
];
verifier(Pret::valider($valeurs) === [], 'valider() accepte des valeurs correctes');

$valeurs_email = array_merge($valeurs, ['email' => 'pas-un-email']);
verifier(count(Pret::valider($valeurs_email)) === 1, 'valider() refuse un e-mail invalide');

$valeurs_deja_pret = array_merge($valeurs, ['equipement_id' => 2]);
verifier(
    count(Pret::valider($valeurs_deja_pret)) === 1,
    'valider() refuse un équipement déjà prêté'
);

verifier(Pret::enregistrer($valeurs) === true, 'enregistrer() réussit');
verifier(
    Equipement::estDisponible(3) === false,
    "après enregistrer(), l'équipement 3 n'est plus disponible"
);

$prets = Pret::deEquipement(3);
$id_pret = $prets[0]['id'];
verifier(Pret::rendre($id_pret) === true, 'rendre() réussit');
verifier(
    Equipement::estDisponible(3) === true,
    "après rendre(), l'équipement 3 est de nouveau disponible"
);

$decompte = Equipement::decompte();
verifier($decompte['Disponible'] === 2, 'decompte() compte 2 équipements disponibles');

$valeurs_15_jours = array_merge($valeurs, [
    'date_sortie' => '2026-12-15',
    'date_retour' => '2026-12-30',
]);
verifier(count(Pret::valider($valeurs_15_jours)) === 1, 'valider() refuse un prêt de 15 jours');

$valeurs_14_jours = array_merge($valeurs, [
    'date_sortie' => '2026-12-15',
    'date_retour' => '2026-12-29',
]);
verifier(Pret::valider($valeurs_14_jours) === [], 'valider() accepte un prêt de 14 jours');

$pdo = null;
Database::deconnexion();
unlink(DB_FILE);
exit($echecs > 0 ? 1 : 0);