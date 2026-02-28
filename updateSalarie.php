<?php
session_start();

if(!isset($_SESSION['admin'])){
    header('Location: login.php');
    exit();
}

require_once('fonctions.php');

if(
    isset($_POST['id']) && !empty($_POST['id']) &&
    isset($_POST['nom']) && !empty($_POST['nom']) &&
    isset($_POST['prenom']) && !empty($_POST['prenom']) &&
    isset($_POST['date_naissance']) && !empty($_POST['date_naissance']) &&
    isset($_POST['date_embauche']) && !empty($_POST['date_embauche']) &&
    isset($_POST['salaire']) && !empty($_POST['salaire']) &&
    isset($_POST['service']) && !empty($_POST['service'])
){

    updateSalarie(
        $_POST['id'],
        $_POST['nom'],
        $_POST['prenom'],
        $_POST['date_naissance'],
        $_POST['date_embauche'],
        $_POST['salaire'],
        $_POST['service']
    );

    header('Location: listeSalaries.php');
    exit();
}
else{
    header('Location: listeSalaries.php');
    exit();
}