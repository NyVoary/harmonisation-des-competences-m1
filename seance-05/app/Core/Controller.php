<?php
namespace App\Core;

class Controller
{
    public function __construct(protected Request $requete) {}

    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void {
        extract($donnees);
        ob_start();
        require RACINE . 'app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();
        require RACINE . 'app/Views/layout.php';
    }

    protected function rediriger(string $chemin, int $code = 302): void {
        header('Location: ' . url($chemin), true, $code);
        exit;
    }

    public function erreur(int $code, string $message): void {
        http_response_code($code);
        $this->vue('erreur', ['message' => $message], 'Erreur');
        exit;
    }

    protected function json(array $donnees = [], int $code = 200): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
        exit;
    }
}