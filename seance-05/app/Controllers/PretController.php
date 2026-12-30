<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'equipement_id' => (int) $this->requete->get('equipement'),
        ]);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'nom'           => $this->requete->post('nom'),
            'email'         => $this->requete->post('email'),
            'equipement_id' => (int) $this->requete->post('equipement'),
            'date_sortie'   => $this->requete->post('date_sortie'),
            'date_retour'   => $this->requete->post('date_retour'),
            'remarques'     => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);
        if ($erreurs === [] && !Pret::enregistrer($valeurs)) {
            $erreurs[] = 'Erreur lors de l\'enregistrement du prêt.';
        }

        if ($erreurs === []) {
            $this->rediriger('/equipements/' . $valeurs['equipement_id']);
        }

        $this->afficherFormulaire($valeurs, $erreurs);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if (!$pret) {
            $this->erreur(404, 'Prêt introuvable.');
        }
        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, 'Ce prêt est déjà rendu.');
        }
        if (!Pret::rendre($id)) {
            $this->erreur(500, 'Erreur lors du retour du prêt.');
        }

        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs = []): void
    {
        $this->vue('formulaire', [
            'erreurs'       => $erreurs,
            'nom'           => $valeurs['nom'] ?? '',
            'email'         => $valeurs['email'] ?? '',
            'date_sortie'   => $valeurs['date_sortie'] ?? '',
            'date_retour'   => $valeurs['date_retour'] ?? '',
            'remarques'     => $valeurs['remarques'] ?? '',
            'equipement_id' => (int) ($valeurs['equipement_id'] ?? 0),
            'equipements'   => Equipement::disponibles(),
        ], 'Nouveau prêt');
    }
}
