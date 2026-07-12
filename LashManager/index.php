<?php

session_start();

require_once 'models/Database.php';
$db = Database::getConnection();

$message_erreur = "";
$message_succes = "";


if (isset($_POST['bouton_connexion'])) {
    $identifiant = $_POST['identifiant'];
    $mot_de_passe = $_POST['mot_de_passe'];

    if ($identifiant == "admin" && $mot_de_passe == "admin123") {
        $_SESSION['role'] = "admin";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['role'] = "client";
        $_SESSION['nom_client'] = $identifiant;
        header("Location: index.php");
        exit;
    }
}


if (isset($_GET['action']) && $_GET['action'] == "deconnexion") {
    session_destroy();
    header("Location: index.php");
    exit;
}


if (isset($_POST['bouton_reserver'])) {
    $nom = $_SESSION['nom_client'];
    $tel = $_POST['tel'];
    $pose = $_POST['type_pose'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $paiement = $_POST['paiement'];

    $verification = $db->query("SELECT * FROM prestations WHERE date_rendezvous = '$date' AND heure_rendezvous = '$heure' AND statut = 'VALIDEE'");
    $deja_pris = $verification->fetch();

    if ($deja_pris) {
        $message_erreur = "Désolé, ce créneau horaire est déjà réservé !";
    } else {
        $sql = "INSERT INTO prestations (nom_client, telephone_client, type_pose, date_rendezvous, heure_rendezvous, moyen_paiement) 
                VALUES ('$nom', '$tel', '$pose', '$date', '$heure', '$paiement')";
        $db->query($sql);
        $message_succes = "Rendez-vous validé ! Acompte de 1000 FCFA payé via " . $paiement;
    }
}

if (isset($_GET['action']) && $_GET['action'] == "client_annuler") {
    $id_rdv = $_GET['id'];
    $db->query("UPDATE prestations SET statut = 'ANNULEE' WHERE id = $id_rdv");
    $message_succes = "Votre rendez-vous a bien été annulé.";
}


if (isset($_POST['admin_ajouter_client'])) {
    $nom = $_POST['nom'];
    $tel = $_POST['tel'];
    $pose = $_POST['type_pose'];
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $paiement = $_POST['paiement'];

    $sql = "INSERT INTO prestations (nom_client, telephone_client, type_pose, date_rendezvous, heure_rendezvous, moyen_paiement) 
            VALUES ('$nom', '$tel', '$pose', '$date', '$heure', '$paiement')";
    $db->query($sql);
    $message_succes = "Client ajouté manuellement par l'admin.";
}

if (isset($_GET['action']) && $_GET['action'] == "admin_annuler") {
    $id_rdv = $_GET['id'];
    $db->query("UPDATE prestations SET statut = 'ANNULEE' WHERE id = $id_rdv");
}

if (isset($_GET['action']) && $_GET['action'] == "admin_supprimer") {
    $id_rdv = $_GET['id'];
    $db->query("DELETE FROM prestations WHERE id = $id_rdv");
}

$page = "accueil";
if (isset($_GET['page'])) {
    $page = $_GET['page'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Lash by Esther</title>
    <style>
    
        body {
            font-family: Arial, sans-serif;
            background-color: #FFF0F5;
            margin: 0;
            padding: 0;
        }
        
       
        header {
            background-color: #1A1A1A;
            color: #FFB6C1;
            padding: 20px;
            overflow: hidden; 
        }
        .header-logo img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #FFB6C1; 
        }
        .header-logo {
            float: left;
            width: 15%;
            text-align: left;
        }
        .header-titre {
            float: left;
            width: 85%;
            text-align: center;
            margin-top: 10px;
        }
        header h1 {
            margin: 0;
            font-size: 32px;
            letter-spacing: 2px;
        }
        header p {
            margin: 5px 0 0 0;
            color: #FFFFFF;
        }

    
        nav {
            background-color: #000000;
            padding: 15px;
            overflow: hidden;
        }
        .menu-liens {
            float: left;
        }
        .menu-deconnexion {
            float: right;
        }
        nav a {
            color: #FFFFFF;
            text-decoration: none;
            margin-left: 15px;
            margin-right: 15px;
            font-weight: bold;
        }
        nav a:hover {
            color: #FFB6C1;
        }
        .lien-deco {
            color: #FFB6C1;
        }
        .lien-deco:hover {
            color: #FF69B4; 
        }

        
        .contenu {
            width: 900px;
            margin-top: 30px;
            margin-bottom: 30px;
            margin-left: auto;
            margin-right: auto;
            background-color: #FFFFFF;
            padding: 25px;
            border: 2px solid #FFB6C1;
            border-radius: 5px;
        }

       
        .service {
            background-color: #1A1A1A;
            color: #FFFFFF;
            padding: 20px;
            margin-top: 15px;
            margin-bottom: 15px;
            border-left: 8px solid #FFB6C1;
        }
        .service h3 {
            margin: 0;
            color: #FFB6C1;
        }

        /* Blocs statistiques de l'admin */
        .bloc-stat {
            background-color: #FFB6C1;
            color: #1A1A1A;
            padding: 20px;
            width: 220px;
            display: inline-block;
            text-align: center;
            margin: 15px;
            font-weight: bold;
            border: 2px solid #1A1A1A;
            font-size: 16px;
        }

       
        .form-connexion {
            width: 350px;
            margin-left: auto;
            margin-right: auto;
            padding: 25px;
            border: 2px solid #FFB6C1;
            background-color: #FFFFFF;
        }

       
        .bouton-rose {
            padding: 10px 20px;
            background-color: #1A1A1A;
            color: #FFB6C1;
            font-weight: bold;
            cursor: pointer;
            border: 2px solid #FFB6C1;
        }
        .bouton-rose:hover {
            background-color: #FFB6C1;
            color: #1A1A1A;
        }

        footer {
            background-color: #1A1A1A;
            color: #FFFFFF;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
            border-top: 3px solid #FFB6C1;
        }
    </style>
</head>
<body>

<header>
    <div class="header-logo">
        <img src="./logo.png.jpg" alt="Logo" width="50">
    </div>
    <div class="header-titre">
        <h1>LASH BY ESTHER</h1>
        <p>Salon d'extensions de cils - Médina, Dakar</p>
    </div>
</header>

<?php if (!isset($_SESSION['role'])) { ?>
    <div class="contenu">
        <h2 style="text-align: center; color: #1A1A1A;">CONNEXION</h2>
        <div class="form-connexion">
            <form method="POST" action="index.php">
                <p>Identifiant (Votre nom ou "admin") : <br>
                <input type="text" name="identifiant" required style="width: 93%; padding: 6px; margin-top: 5px;"></p>
                
                <p>Mot de passe (Laisser vide si cliente/admin123) : <br>
                <input type="password" name="mot_de_passe" style="width: 93%; padding: 6px; margin-top: 5px;"></p>
                
                <p style="text-align: center;"><input type="submit" name="bouton_connexion" value="Se connecter" class="bouton-rose" style="width: 100%;"></p>
            </form>
        </div>
    </div>

<?php } else { ?>

    <nav>
        <div class="menu-liens">
            <?php if ($_SESSION['role'] == "client") { ?>
                <a href="index.php?page=accueil">Accueil</a>
                <a href="index.php?page=prestations">Prestations & Réservation</a>
                <a href="index.php?page=contact">Contact</a>
            <?php } else if ($_SESSION['role'] == "admin") { ?>
                <a href="index.php?page=admin">Tableau de Bord </a>
                <a href="index.php?page=admin_ajouter">Ajouter un Client</a>
            <?php } ?>
        </div>
        <div class="menu-deconnexion">
            <a href="index.php?action=deconnexion" class="lien-deco">DECONNEXION</a>
        </div>
    </nav>

    <div class="contenu">
        <?php if ($message_erreur != "") { echo "<p style='color:red; font-weight:bold;'>❌ $message_erreur</p>"; } ?>
        <?php if ($message_succes != "") { echo "<p style='color:green; font-weight:bold;'>🎉 $message_succes</p>"; } ?>

        <?php if ($_SESSION['role'] == "client") { ?>
            
            <?php if ($page == "accueil") { ?>
                <h2>Bienvenue chez Lash by Esther !</h2>
                <p>Venez sublimer votre regard dans notre salon situé à la Médina.</p>
                
                <h3 style="margin-top: 30px; color: #1A1A1A;">Vos rendez-vous en cours chez nous :</h3>
                <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; border-color: #FFB6C1;">
                    <tr style="background-color: #1A1A1A; color: #FFB6C1;">
                        <th>Prestation</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                    <?php
                    $nom_cli = $_SESSION['nom_client'];
                    $req = $db->query("SELECT * FROM prestations WHERE nom_client = '$nom_cli'");
                    while ($r = $req->fetch()) {
                    ?>
                    <tr>
                        <td><strong><?php echo $r['type_pose']; ?></strong></td>
                        <td><?php echo $r['date_rendezvous']; ?></td>
                        <td><?php echo $r['heure_rendezvous']; ?></td>
                        <td style="font-weight: bold; color: <?php echo $r['statut'] == 'VALIDEE' ? 'green' : 'red'; ?>;"><?php echo $r['statut']; ?></td>
                        <td>
                            <?php if ($r['statut'] == "VALIDEE") { ?>
                                <a href="index.php?action=client_annuler&id=<?php echo $r['id']; ?>" style="color: red; font-weight: bold; text-decoration: none;" onclick="return confirm('Annuler votre rendez-vous ?')">Annuler mon RDV</a>
                            <?php } else { echo "-"; } ?>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            <?php } ?>

            <?php if ($page == "prestations") { ?>
                <h2>Nos Prestations & Tarifs</h2>
                <div class="service">
                    <h3>Yeux de biche Naturel — 2 500 FCFA</h3>
                    <p>Une pose légère pour un effet naturel au quotidien.</p>
                </div>
                <div class="service">
                    <h3>Yeux de biche Volume — 3 000 FCFA</h3>
                    <p>Une pose plus fournie pour un regard intense et glamour.</p>
                </div>
                
                <hr style="border: 1px solid #FFB6C1; margin-top: 30px; margin-bottom: 30px;">

                <h2>Réserver un créneau (Acompte obligatoire de 1 000 FCFA)</h2>
                <form method="POST" action="index.php?page=prestations">
                    <p>Téléphone de contact : <br><input type="text" name="tel" placeholder="+221..." required style="width: 98%; padding: 6px; margin-top: 5px;"></p>
                    <p>Prestation désirée : <br>
                        <select name="type_pose" style="width: 100%; padding: 6px; margin-top: 5px;">
                            <option value="YEUX DE BICHE NATUREL">Yeux de biche Naturel (2 500 FCFA)</option>
                            <option value="YEUX DE BICHE VOLUME">Yeux de biche Volume (3 000 FCFA)</option>
                        </select>
                    </p>
                    <p>Choisir la date : <br><input type="date" name="date" required style="padding: 5px; margin-top: 5px;"></p>
                    <p>Choisir l'heure : <br><input type="time" name="heure" required style="padding: 5px; margin-top: 5px;"></p>
                    <p>Moyen de paiement de l'acompte : <br>
                        <select name="paiement" style="width: 100%; padding: 6px; margin-top: 5px;">
                            <option value="WAVE">Wave</option>
                            <option value="ORANGE MONEY">Orange Money</option>
                            <option value="CARTE">Carte Bancaire</option>
                        </select>
                    </p>
                    <p style="margin-top: 20px;"><input type="submit" name="bouton_reserver" value="Payer l'acompte & Réserver" class="bouton-rose"></p>
                </form>
            <?php } ?>

            <?php if ($page == "contact") { ?>
                <h2>Nos Contacts</h2>
                <p><strong> Téléphone :</strong> +221 777432772</p>
                <p><strong> TikTok :</strong> Lash by Esther</p>
                <p><strong> Snapchat :</strong> Esther Lengoma</p>
                <p><strong> Adresse :</strong> Dakar, Sénégal - Médina, Rue 39X22</p>
                <br>
                <h3>Notre Emplacement :</h3>
                <iframe width="100%" height="280" frameborder="0" src="https://www.openstreetmap.org/export/embed.html?bbox=-17.4526%2C14.6780%2C-17.4370%2C14.6920&amp;layer=mapnik&amp;marker=14.6853%2C-17.4448" style="border: 2px solid #FFB6C1;"></iframe>
            <?php } ?>

        <?php } else if ($_SESSION['role'] == "admin") { ?>
            
            <?php if ($page == "admin") { ?>
                <h2>Espace Gestion </h2>

                <fieldset style="margin-bottom: 25px; padding: 15px; border: 2px solid #1A1A1A;">
                    <legend> Filtrer la liste des clientes</legend>
                    <form method="GET" action="index.php">
                        <input type="hidden" name="page" value="admin">
                        Date précise : <input type="date" name="filtre_date" style="padding: 3px;">
                        &nbsp;&nbsp;&nbsp;
                        Type de Pose : 
                        <select name="filtre_pose" style="padding: 3px;">
                            <option value="">-- Toutes les poses --</option>
                            <option value="YEUX DE BICHE NATUREL">Naturel (2500)</option>
                            <option value="YEUX DE BICHE VOLUME">Volume (3000)</option>
                        </select>
                        &nbsp;&nbsp;&nbsp;
                        <input type="submit" value="Appliquer le filtre" style="padding: 5px; font-weight: bold; background-color: #1A1A1A; color: white; cursor: pointer;">
                        &nbsp;&nbsp;
                        <a href="index.php?page=admin" style="color: #1A1A1A;">Effacer les filtres</a>
                    </form>
                </fieldset>

                <?php
                $conditions = " WHERE 1=1 ";
                if (isset($_GET['filtre_date']) && $_GET['filtre_date'] != "") {
                    $f_date = $_GET['filtre_date'];
                    $conditions .= " AND date_rendezvous = '$f_date' ";
                }
                if (isset($_GET['filtre_pose']) && $_GET['filtre_pose'] != "") {
                    $f_pose = $_GET['filtre_pose'];
                    $conditions .= " AND type_pose = '$f_pose' ";
                }

                $requete = $db->query("SELECT * FROM prestations $conditions");
                $liste = $requete->fetchAll();

                $total_rdv = 0; $total_ca = 0;
                foreach ($liste as $l) {
                    if ($l['statut'] == "VALIDEE") { $total_rdv++; $total_ca += $l['acompte_paye']; }
                }
                ?>

                <div style="text-align: center; margin-bottom: 25px;">
                    <div class="bloc-stat">Rendez-vous Actifs <br><br><span style="font-size: 20px;"><?php echo $total_rdv; ?></span></div>
                    <div class="bloc-stat">Acomptes cumulés <br><br><span style="font-size: 20px;"><?php echo $total_ca; ?> FCFA</span></div>
                </div>

                <h3>Récapitulatif des Réservations</h3>
                <table border="1" cellpadding="10" cellspacing="0" style="width: 100%; border-collapse: collapse; border-color: #1A1A1A;">
                    <tr style="background-color: #1A1A1A; color: #FFB6C1;">
                        <th>Nom Cliente</th>
                        <th>Téléphone</th>
                        <th>Pose Choise</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Moyen</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                    <?php foreach ($liste as $rdv) { ?>
                    <tr>
                        <td><strong><?php echo $rdv['nom_client']; ?></strong></td>
                        <td><?php echo $rdv['telephone_client']; ?></td>
                        <td><?php echo $rdv['type_pose']; ?></td>
                        <td><?php echo $rdv['date_rendezvous']; ?></td>
                        <td><?php echo $rdv['heure_rendezvous']; ?></td>
                        <td><?php echo $rdv['moyen_paiement']; ?></td>
                        <td style="font-weight: bold; color: <?php echo $rdv['statut'] == 'VALIDEE' ? 'green' : 'red'; ?>;"><?php echo $rdv['statut']; ?></td>
                        <td>
                            <?php if ($rdv['statut'] == "VALIDEE") { ?>
                                <a href="index.php?page=admin&action=admin_annuler&id=<?php echo $rdv['id']; ?>" style="color: orange; font-weight: bold; text-decoration: none;">Annuler</a> |
                            <?php } ?>
                            <a href="index.php?page=admin&action=admin_supprimer&id=<?php echo $rdv['id']; ?>" style="color: red; font-weight: bold; text-decoration: none;" onclick="return confirm('Supprimer définitivement cette ligne de la BDD ?')">Supprimer</a>
                        </td>
                    </tr>
                    <?php } ?>
                </table>
            <?php } ?>

            <?php if ($page == "admin_ajouter") { ?>
                <h2>Ajouter  une cliente</h2>
                <form method="POST" action="index.php?page=admin">
                    <p>Nom de la cliente : <br><input type="text" name="nom" required style="width: 50%; padding: 6px; margin-top: 5px;"></p>
                    <p>Téléphone : <br><input type="text" name="tel" required style="width: 50%; padding: 6px; margin-top: 5px;"></p>
                    <p>Prestation : <br>
                        <select name="type_pose" style="padding: 6px; width: 51%; margin-top: 5px;">
                            <option value="YEUX DE BICHE NATUREL">Yeux de biche Naturel (2500)</option>
                            <option value="YEUX DE BICHE VOLUME">Yeux de biche Volume (3000)</option>
                        </select>
                    </p>
                    <p>Date : <br><input type="date" name="date" required style="padding: 5px; margin-top: 5px;"></p>
                    <p>Heure : <br><input type="time" name="heure" required style="padding: 5px; margin-top: 5px;"></p>
                    <p>Moyen de paiement de l'acompte : <br>
                        <select name="paiement" style="padding: 6px; width: 51%; margin-top: 5px;">
                            <option value="WAVE">Wave</option>
                            <option value="ORANGE MONEY">Orange Money</option>
                        </select>
                    </p>
                    <p style="margin-top: 20px;"><input type="submit" name="admin_ajouter_client" value="Enregistrer" class="bouton-rose" style="background-color: #1A1A1A; color: #FFB6C1;"></p>
                </form>
            <?php } ?>

        <?php } ?>
    </div>
<?php } ?>

<footer>
    <p>&copy; 2026 Lash by Esther..</p>
</footer>

</body>
</html>