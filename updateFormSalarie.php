<?php
session_start();

if(!isset($_SESSION['admin'])){
    header('Location: login.php');
    exit();
}

require_once('header.html');
require_once('fonctions.php');

if(isset($_GET['id']) && !empty($_GET['id'])){
    $leSalarie = getUnSalarie($_GET['id']);
}
else{
    header('Location: listeSalaries.php');
    exit();
}
?>

<div class="container my-5">

<h4>Modifier un salarié</h4>

<form method="post" action="updateSalarie.php">

<input type="hidden" name="id" value="<?= htmlspecialchars($leSalarie['id']); ?>">

<input type="text" name="nom" class="form-control mb-2"
value="<?= htmlspecialchars($leSalarie['nom']); ?>" required>

<input type="text" name="prenom" class="form-control mb-2"
value="<?= htmlspecialchars($leSalarie['prenom']); ?>" required>

<input type="date" name="date_naissance" class="form-control mb-2"
value="<?= htmlspecialchars($leSalarie['date_naissance']); ?>" required>

<input type="date" name="date_embauche" class="form-control mb-2"
value="<?= htmlspecialchars($leSalarie['date_embauche']); ?>" required>

<input type="number" name="salaire" class="form-control mb-2"
value="<?= htmlspecialchars($leSalarie['salaire']); ?>" required>

<input type="text" name="service" class="form-control mb-2"
value="<?= htmlspecialchars($leSalarie['service']); ?>" required>

<button type="submit" class="btn btn-primary">Mettre à jour</button>

</form>

</div>

<?php require_once('footer.html'); ?>