<header>
    <div class="header-container">
        <div class="logo">
            <a href="index.php">Dour Tounes - Admin</a>
        </div>
        <nav class="admin-nav">
            <ul>
                <li><a href="index.php">Tableau de bord</a></li>
                <li><a href="gerer_admins.php">Gérer les Administrateurs</a></li>
                <li><a href="gerer_guides.php">Gérer les guides</a></li> 
                <li><a href="gerer_clients.php">Gérer les Clients</a></li> 
                <li><a href="avis.php">Gérer les Avis</a></li>
                <li><a href="index.php?logout=true">Se déconnecter</a></li>   <!--  <a href="logout.php">Se déconnecter</a> 
                                                                                   crée un fichier logout.php avec ceci :
                                                                                   <php
                                                                                   session_start();
                                                                                   session_unset();
                                                                                   session_destroy();
                                                                                   header("Location: ../index.php");
                                                                                   exit();
                                                                                    
                                                                                    -->
            </ul>
        </nav>
    </div>
</header>
