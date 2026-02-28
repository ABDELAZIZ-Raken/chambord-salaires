<?php
session_start();

if(!isset($_SESSION['admin'])){
    header('Location: login.php');
    exit();
}

require_once('fonctions.php');

if(isset($_GET['id']) && !empty($_GET['id'])){

    deleteSalarie($_GET['id']);

    header('Location: listeSalaries.php');
    exit();
}
else{
    header('Location: listeSalaries.php');
    exit();
}