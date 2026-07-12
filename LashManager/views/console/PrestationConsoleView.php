<?php


class PrestationConsoleView {
    public static function afficherMenu() {
        echo "\n==================================\n";
        echo "       LASH BY ESTHER (CLI)       \n";
        echo "==================================\n";
        echo "1. Créer une prestation\n";
        echo "2. Afficher les prestations actives\n";
        echo "3. Annuler une prestation\n";
        echo "4. Calculer le Chiffre d'Affaires\n";
        echo "5. Afficher le suivi le plus long\n";
        echo "6. Quitter\n";
        echo "Votre choix : ";
    }

    public static function afficherMessage($msg) {
        echo "\n[INFO] -> " . $msg . "\n";
    }

    public static function afficherListe($prestations) {
        if (empty($prestations)) {
            echo "\nAucune prestation active enregistrée.\n";
            return;
        }
        echo "\n--- LISTE DES PRESTATIONS ACTIVES ---\n";
        foreach ($prestations as $p) {
            echo "ID: {$p['id']} | Cliente: {$p['nom_client']} | Cabine: {$p['numero_cabine']} | Séances: {$p['nombre_seances']} | Type: {$p['type_pose']}\n";
        }
    }

    public static function afficherCA($montant) {
        echo "\n-------------------------------------------------\n";
        echo "Chiffre d'Affaires Prévisionnel : " . number_format($montant, 0, ',', ' ') . " FCFA\n";
        echo "-------------------------------------------------\n";
    }

    public static function afficherPlusLong($records) {
        if (empty($records)) {
            echo "\nAucune donnée disponible.\n";
            return;
        }
        echo "\n--- PRESTATION(S) LA/LES PLUS LONGUE(S) ---\n";
        foreach ($records as $r) {
            echo " {$r['nom_client']} - {$r['nombre_seances']} séances (Cabine {$r['numero_cabine']})\n";
        }
    }
}