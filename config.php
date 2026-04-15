
<?php //Début du code PHP. Obligatoire.
      //le fichier config.php qui contient normalement la connexion à la base de données


try { //On va essayer d’exécuter du code qui peut générer une erreur (ici, la connexion à MySQL).
    /* 
    C’est ce qu’on appelle en programmation un "bloc d'exception".
    Il permet de gérer les erreurs sans que le programme plante.

    try { ... } → essaie d’exécuter un bloc de code normalement
    catch (Exception $e) { ... } → si une erreur arrive, elle est attrapée ici
    */



    $pdo = new PDO('mysql:host=localhost;dbname=dour_tounes;charset=utf8', 'root', '');
    /* On crée un objet $pdo (connexion à MySQL) :
       mysql:host=localhost → serveur MySQL est en local (sur ton PC)
       dbname=dour_tounes → le nom de la base de données est dour_tounes
       charset=utf8 → pour bien gérer les caractères spéciaux
       'root' → nom d'utilisateur MySQL (par défaut)
       '' → mot de passe vide (si tu n’en as pas mis)
       🟢 Si tout va bien, $pdo contient la connexion à la base de données. */



    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Erreur de connexion à la base de données : ' . $e->getMessage()); /*La fonction die() veut dire :
                                                                                "Arrêter le script ici immédiatement"
                                                                                afficher un message (facultatif)*/


/* $e est l’objet erreur reçu quand il y a un problème.

   $e->getMessage() : te donne le message détaillé de l’erreur
*/
}
?>
