<?php

require_once('fonctions.php');

ini_set('display_errors', 1);
error_reporting(E_ALL);

$lesSalaries = getLesSalaries();
$nbSalaries = getNbSalaries();
$salaireMoyen = getSalaireMoyen();
$salaireMax = getSalaireMax();
$salaireMin = getSalaireMin();
$nbParService = getNbSalariesParService();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des salariés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  </head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Chambord - Salariés</a>
  </div>
</nav>

<div class="container my-4">

  <div class="row text-center">

    <div class="col-md-3">
      <div class="card p-3">
        <h6>Nombre de salariés</h6>
        <p class="fs-4"><?= htmlspecialchars($nbSalaries); ?></p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card p-3">
        <h6>Salaire moyen</h6>
        <p class="fs-4"><?= number_format($salaireMoyen, 2); ?> €</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card p-3">
        <h6>Salaire maximum</h6>
        <p class="fs-4"><?= htmlspecialchars($salaireMax); ?> €</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card p-3">
        <h6>Salaire minimum</h6>
        <p class="fs-4"><?= htmlspecialchars($salaireMin); ?> €</p>
      </div>
    </div>

  </div>

</div>

<div class="container my-4">
  <h5>Nombre de salariés par service</h5>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Service</th>
        <th>Nombre</th>
      </tr>
    </thead>
    <tbody>

    <?php foreach ($nbParService as $service): ?>
      <tr>
        <td><?= htmlspecialchars($service['service']); ?></td>
        <td><?= htmlspecialchars($service['nb']); ?></td>
      </tr>
    <?php endforeach; ?>

    </tbody>
  </table>
</div>

<div class="container my-5">
  <h5>Liste des salariés</h5>

  <table class="table table-hover">
    <thead>
      <tr>
        <th>id</th>
        <th>nom</th>
        <th>prenom</th>
        <th>date-naissance</th>
        <th>date-embauche</th>
        <th>salaire</th>
        <th>service</th>
      </tr>
    </thead>

    <tbody>
      <?php foreach ($lesSalaries as $leSalarie): ?>
        <tr>
          <td><?= htmlspecialchars($leSalarie['id']); ?></td>
          <td><?= htmlspecialchars($leSalarie['nom']); ?></td>
          <td><?= htmlspecialchars($leSalarie['prenom']); ?></td>
          <td><?= htmlspecialchars($leSalarie['date_naissance']); ?></td>
          <td><?= htmlspecialchars($leSalarie['date_embauche']); ?></td>
          <td><?= htmlspecialchars($leSalarie['salaire']); ?> €</td>
          <td><?= htmlspecialchars($leSalarie['service']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>

  </table>
</div>

<div class="container my-5">
  <p>Copyright &copy; Mon application 2026</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="main.js"></script>

</body>
</html>