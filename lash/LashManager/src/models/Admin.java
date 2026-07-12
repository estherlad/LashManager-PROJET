package models;

import controllers.PrestationController;
import java.util.Scanner;

public class Admin extends Utilisateur {

    public Admin(String login) {
        super(login, "ADMIN");
    }

    @Override
    public void afficherMenu(PrestationController controller) {
        Scanner scanner = new Scanner(System.in);
        int choix = 0;

        while (choix != 4) { 
            System.out.println("\n--- TABLEAU DE BORD  ---");
            System.out.println("1. Voir tout le planning global");
            System.out.println("2. Annuler ou valider un rendez-vous client");
            System.out.println("3. Inscrire et ajouter un client (Nouveau RDV)");
            System.out.println("4. Se déconnecter");
            System.out.print("Votre choix : ");
            choix = scanner.nextInt();
            scanner.nextLine();

            switch (choix) {
                case 1:
                    controller.afficherPlanningGlobal();
                    break;
                case 2:
                    System.out.print("\nEntrez l'ID du rendez-vous à modifier : ");
                    int id = scanner.nextInt();
                    scanner.nextLine();
                    System.out.print("Nouveau statut (Validé / Annulé) : ");
                    String statut = scanner.nextLine();
                    
                    controller.modifierStatutRendezVous(id, statut);
                    break;
                case 3:
                    System.out.println("\n--- AJOUT CLIENT PAR L'ADMIN ---");
                    System.out.print("Nom de la cliente : "); String nom = scanner.nextLine();
                    System.out.print("Téléphone : "); String tel = scanner.nextLine();
                    System.out.print("Type de pose : "); String pose = scanner.nextLine();
                    System.out.print("Date (AAAA-MM-JJ) : "); String date = scanner.nextLine();
                    System.out.print("Heure (HH:MM) : "); String heure = scanner.nextLine();
                    System.out.print("Moyen de paiement : "); String paiement = scanner.nextLine();
                    
                    
                    controller.inscrireNouveauRendezVous(nom, tel, pose, date, heure, paiement);
                    break;
                case 4:
                    System.out.println("Déconnexion de l'espace administrateur.");
                    break;
                default:
                    System.out.println("Choix invalide.");
            }
        }
    }
}