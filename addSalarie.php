<?php
session_start();

if(!isset($_SESSION['admin'])){
    header('Location: login.php');
    exit();
}

require_once('header.html');
?>

<div class="container my-5">

  <h4>Ajouter un salarié</h4>

  <form method="post" action="insertSalarie.php">

    <input type="text" name="nom" class="form-control mb-2" placeholder="Nom" required>
    <input type="text" name="prenom" class="form-control mb-2" placeholder="Prénom" required>
    <input type="date" name="date_naissance" class="form-control mb-2" required>
    <input type="date" name="date_embauche" class="form-control mb-2" required>
    <input type="number" name="salaire" class="form-control mb-2" placeholder="Salaire" required>
    <input type="text" name="service" class="form-control mb-2" placeholder="Service" required>

    <button type="submit" class="btn btn-success">Ajouter</button>

  </form>

</div>

<?php require_once('footer.html'); ?>