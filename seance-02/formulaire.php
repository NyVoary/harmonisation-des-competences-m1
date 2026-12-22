<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
</head>
<body>
  <nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="index.php">Prêt de matériel</a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="liste.php">Équipements</a></li>
          <li class="nav-item"><a class="nav-link active" href="formulaire.php" aria-current="page">Nouveau prêt</a></li>
          <li class="nav-item"><a class="nav-link" href="detail.php">Détails</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <h2>Nouveau prêt</h2>
    <form action="#" method="post">

    <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" id="emprunteur" name="nom" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" id="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select id="equipement" name="equipement" class="form-select">
            <option value="VP-001">Vidéoprojecteur</option>
            <option value="ORD-002">Ordinateur portable</option>
            <option value="CAM-003">Caméra</option>
            <option value="MIC-004">Microphone</option>
        </select>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label for="date_retour" class="form-label">Retour prévu</label>
        <input type="date" id="date_retour" name="date_retour" class="form-control" required>
      </div>
    </div>

    <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="text-center text-body-secondary border-top py-3 mt-5">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
