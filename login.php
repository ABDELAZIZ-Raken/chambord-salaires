<?php
session_start();

if(isset($_POST['login']) && isset($_POST['password'])){

    if($_POST['login'] === "sio" && $_POST['password'] === "sio"){
        $_SESSION['admin'] = true;
        header('Location: listeSalaries.php');
        exit();
    }
    else{
        $erreur = "Identifiants incorrects";
    }
}
?>

<!doctype html>
<html>
<head>
<title>Connexion</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Connexion administrateur</h3>

<?php if(isset($erreur)) echo "<p class='text-danger'>$erreur</p>"; ?>

<form method="post">
<input type="text" name="login" class="form-control mb-2" placeholder="Login" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Mot de passe" required>
<button type="submit" class="btn btn-primary">Se connecter</button>
</form>

</body>
</html>