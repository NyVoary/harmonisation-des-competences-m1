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
          <li class="nav-item"><a class="nav-link active" href="liste.php" aria-current="page">Équipements</a></li>
          <li class="nav-item"><a class="nav-link" href="formulaire.php">Nouveau prêt</a></li>
          <li class="nav-item"><a class="nav-link" href="detail.php">Détails</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    <h2>Équipements</h2>
    <table class="table table-striped table-hover">
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td><td>Vidéoprojecteur</td><td><span class="badge text-bg-success">Disponible</span></td>
          <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
        </tr>
        <tr>
          <td>ORD-002</td><td>Ordinateur portable</td><td><span class="badge text-bg-warning">En prêt</span></td>
          <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
        </tr>
        <tr>
          <td>CAM-003</td><td>Caméra</td><td><span class="badge text-bg-danger">En panne</span></td>
          <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
        </tr>
        <tr>
          <td>MIC-004</td><td>Microphone</td><td><span class="badge text-bg-success">Disponible</span></td>
          <td><a href="detail.php" class="btn btn-outline-primary btn-sm">Voir</a></td>
        </tr>
      </tbody>
    </table>
  </main>

  <footer class="text-center text-body-secondary border-top py-3 mt-5">
    <p>© 2026 ITUniversity</p>
  </footer >
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
