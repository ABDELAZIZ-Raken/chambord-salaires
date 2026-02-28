<?php

require_once("connexion.php");

function getLesSalaries(){
    global $conn;
    $sql = "SELECT * FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getUnSalarie($id){
    global $conn;
    $id = (int) $id;
    $sql = "SELECT * FROM salaries WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function insertSalarie($nom, $prenom, $date_naissance, $date_embauche, $salaire, $service){
    global $conn;
    $sql = "INSERT INTO salaries (nom, prenom, date_naissance, date_embauche, salaire, service)
            VALUES (:nom, :prenom, :date_naissance, :date_embauche, :salaire, :service)";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':nom', htmlspecialchars(trim($nom)));
    $stmt->bindValue(':prenom', htmlspecialchars(trim($prenom)));
    $stmt->bindValue(':date_naissance', $date_naissance);
    $stmt->bindValue(':date_embauche', $date_embauche);
    $stmt->bindValue(':salaire', $salaire);
    $stmt->bindValue(':service', htmlspecialchars(trim($service)));
    $stmt->execute();
}

function updateSalarie($id, $nom, $prenom, $date_naissance, $date_embauche, $salaire, $service){
    global $conn;
    $id = (int) $id;
    $sql = "UPDATE salaries
            SET nom = :nom,
                prenom = :prenom,
                date_naissance = :date_naissance,
                date_embauche = :date_embauche,
                salaire = :salaire,
                service = :service
            WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':nom', htmlspecialchars(trim($nom)));
    $stmt->bindValue(':prenom', htmlspecialchars(trim($prenom)));
    $stmt->bindValue(':date_naissance', $date_naissance);
    $stmt->bindValue(':date_embauche', $date_embauche);
    $stmt->bindValue(':salaire', $salaire);
    $stmt->bindValue(':service', htmlspecialchars(trim($service)));
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

function deleteSalarie($id){
    global $conn;
    $id = (int) $id;
    $sql = "DELETE FROM salaries WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
}

function getNbSalaries(){
    global $conn;
    $sql = "SELECT COUNT(*) as nb FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat['nb'];
}

function getSalaireMoyen(){
    global $conn;
    $sql = "SELECT AVG(salaire) as moyenne FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat['moyenne'];
}

function getSalaireMax(){
    global $conn;
    $sql = "SELECT MAX(salaire) as maximum FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat['maximum'];
}

function getSalaireMin(){
    global $conn;
    $sql = "SELECT MIN(salaire) as minimum FROM salaries";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultat['minimum'];
}

function getNbSalariesParService(){
    global $conn;
    $sql = "SELECT service, COUNT(*) as nb FROM salaries GROUP BY service";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}