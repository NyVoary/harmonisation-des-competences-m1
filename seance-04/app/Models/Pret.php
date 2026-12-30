<?php
namespace App\Models;

use App\Core\Database;
use PDOException;

class Pret
{
    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        $nom           = trim($valeurs['nom'] ?? '');
        $email         = trim($valeurs['email'] ?? '');
        $date_sortie   = $valeurs['date_sortie'] ?? '';
        $date_retour   = $valeurs['date_retour'] ?? '';
        $equipement_id = (int) ($valeurs['equipement_id'] ?? 0);

        if ($nom === '') {
            $erreurs[] = 'Le nom de l\'emprunteur est obligatoire.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'L\'adresse e-mail n\'est pas valide.';
        }
        if ($date_sortie === '') {
            $erreurs[] = 'La date de sortie est obligatoire.';
        }
        if ($date_retour === '') {
            $erreurs[] = 'La date de retour prévue est obligatoire.';
        }
        if ($date_sortie !== '' && $date_retour !== '' && $date_retour < $date_sortie) {
            $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
        }
        if (!Equipement::estDisponible($equipement_id)) {
            $erreurs[] = 'Cet équipement n\'existe pas ou n\'est pas disponible.';
        }
        
        if ($date_sortie !== '' && $date_retour !== '') {
            $durree = (strtotime($date_retour) - strtotime($date_sortie)) / (60 * 60 * 24);
            if ($durree > 14) {
                $erreurs[] = 'La durée maximale de prêt est de 14 jours.';
            }
        }

        return $erreurs;
    }

    public static function deEquipement(int $id): array
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare(
            'SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective
             FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    public static function trouver(int $id): array|false
    {
        $pdo = Database::connexion();
        $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $ajout = $pdo->prepare(
                'INSERT INTO prets
                    (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES
                    (:equipement_id, :nom, :email, :date_sortie, :date_retour, :remarques)'
            );
            $ajout->execute([
                ':equipement_id' => (int) $valeurs['equipement_id'],
                ':nom'           => $valeurs['nom'],
                ':email'         => $valeurs['email'],
                ':date_sortie'   => $valeurs['date_sortie'],
                ':date_retour'   => $valeurs['date_retour'],
                ':remarques'     => $valeurs['remarques'] ?? '',
            ]);

            $maj = $pdo->prepare('UPDATE equipements SET etat = :etat WHERE id = :id');
            $maj->execute([':etat' => 'Prêté', ':id' => (int) $valeurs['equipement_id']]);

            $pdo->commit();
            return true;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }

    public static function rendre(int $id): bool
    {
        $pret = self::trouver($id);
        if (!$pret) {
            return false;
        }

        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $maj = $pdo->prepare(
                "UPDATE prets SET date_retour_effective = date('now')
                 WHERE id = :id AND date_retour_effective IS NULL"
            );
            $maj->execute([':id' => $id]);
            if ($maj->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $maj = $pdo->prepare('UPDATE equipements SET etat = :etat WHERE id = :id');
            $maj->execute([':etat' => 'Disponible', ':id' => (int) $pret['equipement_id']]);

            $pdo->commit();
            return true;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }
}
