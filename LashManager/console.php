<?php

require_once __DIR__ . '/controllers/PrestationController.php';
require_once __DIR__ . '/views/console/PrestationConsoleView.php';

$controller = new PrestationController();

while (true) {
    PrestationConsoleView::afficherMenu();
    $choix = trim(readline());

    switch ($choix) {
        case '1':
            echo "\n--- NOUVELLE PRESTATION ---\n";
            $nom = readline("Nom de la cliente : ");
            $cabine = intval(readline("Numéro de cabine : "));
            $seances = intval(readline("Nombre de séances : "));
            echo "Types disponibles : STANDARD, CONFORT, SUITE\n";
            $type = strtoupper(trim(readline("Type de pose choisie : ")));
            
            $res = $controller->creerPrestation($nom, $cabine, $seances, $type);
            PrestationConsoleView::afficherMessage($res);
            break;

        case '2':
            $list = $controller->listerActives();
            PrestationConsoleView::afficherListe($list);
            break;

        case '3':
            echo "\n--- ANNULATION PRESTATION ---\n";
            $id = intval(readline("Entrez l'ID de la prestation à annuler : "));
            $res = $controller->annulerPrestation($id);
            PrestationConsoleView::afficherMessage($res);
            break;

        case '4':
            $ca = $controller->calculerCA();
            PrestationConsoleView::afficherCA($ca);
            break;

        case '5':
            $records = $controller->sejourPlusLong();
            PrestationConsoleView::afficherPlusLong($records);
            break;

        case '6':
            echo "\nAu revoir et bonne journée chez Lash by Esther !\n";
            exit(0);

        default:
            echo "\n[!] Choix invalide. Veuillez réessayer.\n";
            break;
    }
}