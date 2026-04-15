<?php
session_start();
require_once '../config.php';


// Vérifie si l'utilisateur est administrateur
if (!isset($_SESSION['admin_id'])) {               //La fonction isset() vérifie si une variable existe et n’est pas nulle.
                                                   //retourne true si admin_id est déjà défini dans la session.
    header('Location: ../public/connexion.php');
    exit();
}


if (isset($_GET['logout']) && $_GET['logout'] == 'true') {  //vérifier si l’utilisateur veut se déconnecter.
                                                           // $_GET['logout'] → récupère la valeur de "logout" dans l’URL. deja mawjouda fi herf 
                                                           //  <a href="admin.php?logout=true">Se déconnecter</a>


    session_unset();        //Supprime toutes les variables stockées dans $_SESSION.
    session_destroy();      //Destruction de la session en cours
    header('Location: ../index.php');
    exit(); 
}


include('header.php'); //Inclusion du fichier header.php
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <section>
        <h2>Bienvenue, Administrateur</h2>
        <p>Vous pouvez gérer les clients et les guides à partir des liens ci-dessus.</p>
    </section>

<?php
include('footer.php');
?>

</body>
</html>