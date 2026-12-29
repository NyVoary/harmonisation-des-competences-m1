<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function index(): void {
        $compteurs = array_merge(
            ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0],
            Equipement::decompte()
        );
        $this->vue('accueil', ['compteurs' => $compteurs], 'Tableau de bord');
    }
}
