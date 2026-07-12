package views;

import controllers.PrestationController;
import models.Admin;
import models.Client;
import models.Utilisateur;
import java.util.Scanner;

public class ConsoleMain {
    public static void main(String[] args) {
        PrestationController controller = new PrestationController();
        Scanner scanner = new Scanner(System.in);
        
        System.out.println("=========================================");
        System.out.println("     LASH BY ESTHER  ");
        System.out.println("=========================================");
        
        System.out.print("Entrez votre identifiant : ");
        String identifiant = scanner.nextLine();

        Utilisateur utilisateurConnecte;

        if (identifiant.equalsIgnoreCase("admin") || identifiant.equalsIgnoreCase("esther")) {
           
            utilisateurConnecte = new Admin("Esther");
        } else {
            
            utilisateurConnecte = new Client(identifiant);
        }

        System.out.println("\nConnexion réussie en tant que : " + utilisateurConnecte.getRole());

        utilisateurConnecte.afficherMenu(controller);

        System.out.println("\nApplication fermée. À bientôt !");
        scanner.close();
    }
}