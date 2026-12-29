<?php
function action_accueil(): void {
    $pdo = connecter();

    $lignes = $pdo->query('SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat')->fetchAll();
    $compteurs = ['Disponible' => 0, 'Prêté' => 0, 'En panne' => 0];
    foreach ($lignes as $ligne) {
        $compteurs[$ligne['etat']] = (int) $ligne['nb'];
    }

    vue('accueil', ['compteurs' => $compteurs], 'Tableau de bord');
}

function action_liste(): void {
    $pdo = connecter();

    $q = trim($_GET['q'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $stmt->execute(['%' . $q . '%']);
    $equipements = $stmt->fetchAll();

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}

function action_detail(int $id): void {
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();
    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare('SELECT id, emprunteur, date_sortie, date_retour_prevue, date_retour_effective FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();

    vue('detail', ['equipement' => $equipement, 'prets' => $prets], 'Détail');
}

function action_formulaire(): void {
    afficher_formulaire(['equipement_id' => (int) ($_GET['equipement'] ?? 0)], []);
}

function afficher_formulaire(array $valeurs, array $erreurs): void {
    $pdo = connecter();

    $equipements = $pdo->query("SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

    vue('formulaire', [
        'erreurs'       => $erreurs,
        'nom'           => $valeurs['nom'] ?? '',
        'email'         => $valeurs['email'] ?? '',
        'date_sortie'   => $valeurs['date_sortie'] ?? '',
        'date_retour'   => $valeurs['date_retour'] ?? '',
        'remarques'     => $valeurs['remarques'] ?? '',
        'equipement_id' => (int) ($valeurs['equipement_id'] ?? 0),
        'equipements'   => $equipements,
    ], 'Nouveau prêt');
}

function action_enregistrer(): void {
    $pdo = connecter();
    $erreurs = [];

    $nom           = trim($_POST['nom'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $date_sortie   = $_POST['date_sortie'] ?? '';
    $date_retour   = $_POST['date_retour'] ?? '';
    $remarques     = trim($_POST['remarques'] ?? '');
    $equipement_id = (int) ($_POST['equipement'] ?? 0);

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

    $verif = $pdo->prepare('SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = ?');
    $verif->execute([$equipement_id, 'Disponible']);
    if ($verif->fetchColumn() == 0) {
        $erreurs[] = 'Cet équipement n\'existe pas ou n\'est pas disponible.';
    }

    if ($erreurs === []) {
        try {
            $pdo->beginTransaction();

            $ajout = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
            $ajout->execute([$equipement_id, $nom, $email, $date_sortie, $date_retour, $remarques]);

            $maj = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
            $maj->execute(['Prêté', $equipement_id]);

            $pdo->commit();
        } catch (PDOException $ex) {
            $pdo->rollBack();
            $erreurs[] = 'Erreur lors de l\'enregistrement du prêt.';
        }

        if ($erreurs === []) {
            rediriger('/equipements/' . $equipement_id);
        }
    }

    afficher_formulaire([
        'nom'           => $nom,
        'email'         => $email,
        'date_sortie'   => $date_sortie,
        'date_retour'   => $date_retour,
        'remarques'     => $remarques,
        'equipement_id' => $equipement_id,
    ], $erreurs);
}

function action_retour(int $id): void {
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();
    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt est déjà rendu.');
    }

    try {
        $pdo->beginTransaction();

        $maj = $pdo->prepare("UPDATE prets SET date_retour_effective = date('now') WHERE id = ?");
        $maj->execute([$id]);

        $maj = $pdo->prepare('UPDATE equipements SET etat = ? WHERE id = ?');
        $maj->execute(['Disponible', $pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        $pdo->rollBack();
        erreur(500, 'Erreur lors du retour du prêt.');
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}

function action_ancienne_liste(): void
{
    $q = trim($_GET['q'] ?? '');
    $suite = $q === '' ? '' : '?' . http_build_query(['q' => $q]);

    rediriger('/equipements' . $suite, 301);
}

function action_ancien_detail(): void
{
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        erreur(404, 'Page introuvable.');
    }

    rediriger('/equipements/' . $id, 301);
}
