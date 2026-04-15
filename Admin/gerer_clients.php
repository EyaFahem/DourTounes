<?php
session_start();
require_once '../config.php';

// Vérifie si l'utilisateur est administrateur
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../public/connexion.php');
    exit();
}

$message = '';

// Ajout ou modification d'un client
if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Si l'utilisateur a envoyé un formulaire avec method="POST", cette condition est true.
                                            // Sinon (si la page est juste affichée normalement ou via un lien), c’est false.
    if (isset($_POST['ajouter_modifier_client'])) { // On vérifie si le champ nommé ajouter_modifier_client a bien été envoyé.(button)
        $nom = $_POST['nom'];
        $email = $_POST['email'];
        $mot_de_passe = $_POST['mot_de_passe'];

        // Hachage du mot de passe
        $password_hash = password_hash($mot_de_passe, PASSWORD_BCRYPT);

        // Si l'ID est défini, on modifie un client
        if (isset($_POST['client_id']) && $_POST['client_id'] !== '') { //Vérifie que la valeur n’est pas une chaîne vide 
            $client_id = $_POST['client_id'];
            $stmt = $pdo->prepare("UPDATE clients SET nom = ?, email = ?, password = ? WHERE id = ?");
            $stmt->execute([$nom, $email, $password_hash, $client_id]);
            $message = "Client modifié avec succès.";
        } else {
            // Ajouter un nouveau client
            $stmt = $pdo->prepare("INSERT INTO clients (nom, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $password_hash]);
            $message = "Client ajouté avec succès.";
        }
    }

    // Supprimer un client
    if (isset($_POST['supprimer_client'])) {
        $client_id = $_POST['client_id'];
        $stmt = $pdo->prepare("DELETE FROM clients WHERE id = ?");
        $stmt->execute([$client_id]);
        $message = "Client supprimé avec succès.";
    }
}

// Récupérer tous les clients
$stmt_clients = $pdo->query("SELECT * FROM clients");
$clients = $stmt_clients->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Guides</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header>
        <h1>Gestion des Clients</h1>
        <a href="index.php">Retour au Tableau de Bord</a>
    </header>

    <section>
        <?php if (!empty($message)): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <h2>Liste des Clients</h2>
        <table>
            <thead> <!-- ligne eli nekteb fiha asemi colonne -->
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody> <!-- ligne eli nekteb fiha donnees -->
                <?php foreach ($clients as $client): ?> <!-- Boucle sur chaque client de la liste $clients -->
                    <tr> <!--Nouvelle ligne dans le tableau HTML.-->
                        <td><?= htmlspecialchars($client['nom']) ?></td> <!--htmlspecialchars(...)< est utilisé pour éviter les failles XSS (protection sécurité). -->
                        <td><?= htmlspecialchars($client['email']) ?></td>
                        <td>
                            <a href="?edit=<?= $client['id'] ?>">Modifier</a>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="client_id" value="<?= $client['id'] ?>">
                                <button type="submit" name="supprimer_client">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3><?= isset($_GET['edit']) ? 'Modifier' : 'Ajouter' ?> un Client</h3> <!--condition ? valeur_si_vrai : valeur_si_faux  -->
                                                           <!--➜ C’est un raccourci de <//?php echo ... ?>, utilisé pour afficher directement une valeur..-->
        <form method="POST"> <!--  la méthode POST (les infos ne sont pas visibles dans l’URL).-->
            <?php
            $client_edit = null;
            if (isset($_GET['edit'])) { //clients.php?edit=5 → on cherche le client avec id = 5 dans la base.
                $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
                $stmt->execute([$_GET['edit']]);
                $client_edit = $stmt->fetch();
            }
            ?>
            <?php if ($client_edit): ?> <!-- beech naaml champ deja maktoub fih les valeurs mte3 eli aamatlou fetch -->
                <input type="hidden" name="client_id" value="<?= $client_edit['id'] ?>"> <!-- Champ cache qui contient l'ID du client à modifier.-->
            <?php endif; ?>

            <input type="text" name="nom" placeholder="Nom" value="<?= $client_edit['nom'] ?? '' ?>" required> <!--  Si $client_edit['nom'] existe et n’est pas null, alors utilise-le, sinon utilise la valeur après ?? -->
            <input type="email" name="email" placeholder="Email" value="<?= $client_edit['email'] ?? '' ?>" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>

            <button type="submit" name="ajouter_modifier_client">
                <?= isset($_GET['edit']) ? 'Mettre à jour' : 'Ajouter' ?> le Client
            </button>
        </form>
    </section>
    <?php include 'footer.php'; ?>
</body>
</html>
