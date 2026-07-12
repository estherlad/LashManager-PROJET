package models;

import controllers.PrestationController;
import java.util.Scanner;

public class Client extends Utilisateur {
    
    public Client(String login) {
        super(login, "CLIENT");
    }

    @Override
    public void afficherMenu(PrestationController controller) {
        Scanner scanner = new Scanner(System.in);
        int choix = 0;

        while (choix != 4) { 
            System.out.println("\n--- ESPACE CLIENT (" + login + ") ---");
            System.out.println("1. Voir mes rendez-vous");
            System.out.println("2. Prendre un nouveau rendez-vous");
            System.out.println("3. Annuler un de mes rendez-vous");
            System.out.println("4. Se déconnecter");
            System.out.print("Votre choix : ");
            choix = scanner.nextInt();
            scanner.nextLine();

            switch (choix) {
                case 1:
                    controller.afficherPlanningPourClient(login);
                    break;
                case 2:
                    System.out.println("\n--- NOUVEAU RENDEZ-VOUS ---");
                    System.out.print("Téléphone : "); String tel = scanner.nextLine();
                    System.out.print("Type de pose : "); String pose = scanner.nextLine();
                    System.out.print("Date (AAAA-MM-JJ) : "); String date = scanner.nextLine();
                    System.out.print("Heure (HH:MM) : "); String heure = scanner.nextLine();
                    System.out.print("Moyen de paiement : "); String paiement = scanner.nextLine();
                    
                    controller.inscrireNouveauRendezVous(login, tel, pose, date, heure, paiement);
                    break;
                case 3:
                    
                    controller.afficherPlanningPourClient(login);
                    
                    System.out.print("\nEntrez l'ID du rendez-vous que vous souhaitez annuler : ");
                    int id = scanner.nextInt();
                    scanner.nextLine();
                    
                    
                    controller.modifierStatutRendezVous(id, "Annulé");
                    break;
                case 4:
                    System.out.println("Déconnexion de l'espace client.");
                    break;
                default:
                    System.out.println("Choix invalide.");
            }
        }
    }
}