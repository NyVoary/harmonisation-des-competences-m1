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
          <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          <li class="nav-item"><a class="nav-link active" href="detail.php" aria-current="page">Détails</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <a href="liste.php">← Retour à la liste</a>
    <div class="card mb-3">
      <div class="card-body">
        <p class="card-text"></p>VP-001 · Vidéoprojecteur <span class="badge text-bg-success">Disponible</span></p>
        <p class="card-text"></p>Salle B12 · acheté en 2023</p>
        <td><a href="formulaire.php" class="btn btn-outline-primary btn-sm">Emprunter</a></td>
      </div>
    </div>

    <h3>Historique des prêts</h3>
    <li>Rakoto · 12/11 → 14/11 </li>
    <li>Rasoa  · 03/11 → 05/11 </li>
  </main>

</body>
</html>
