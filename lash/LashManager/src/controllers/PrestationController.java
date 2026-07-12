package controllers;

import models.Prestation;
import models.PrestationDAO;
import java.util.List;

public class PrestationController {
    private PrestationDAO dao = new PrestationDAO();

    // Pour l'Admin
    public void afficherPlanningGlobal() {
        System.out.println("\n--- PLANNING GLOBAL DE TOUTES LES CLIENTES ---");
        List<Prestation> liste = dao.obtenirToutes();
        for (Prestation p : liste) {
            System.out.printf("ID: %d | Cliente: %s | %s à %s | Pose: %s | [%s]\n", 
                p.getId(), p.getNomClient(), p.getDateRendezvous(), p.getHeureRendezvous(), p.getTypePose(), p.getStatut());
        }
    }

    public void afficherPlanningPourClient(String loginClient) {
        System.out.println("\n--- VOS RENDEZ-VOUS ---");
        List<Prestation> liste = dao.obtenirToutes();
        boolean trouve = false;
        for (Prestation p : liste) {
            if (p.getNomClient().equalsIgnoreCase(loginClient)) {
                System.out.printf("ID: %d | Date: %s à %s | Pose: %s | Statut: [%s]\n", 
                    p.getId(), p.getDateRendezvous(), p.getHeureRendezvous(), p.getTypePose(), p.getStatut());
                trouve = true;
            }
        }
        if (!trouve) System.out.println("Vous n'avez aucun rendez-vous de planifié.");
    }

    public void inscrireNouveauRendezVous(String nom, String tel, String pose, String date, String heure, String paiement) {
        if (dao.ajouter(nom, tel, pose, date, heure, paiement)) {
            System.out.println(" Rendez-vous enregistré avec succès !");
        } else {
            System.out.println("Erreur lors de l'enregistrement.");
        }
    }

    public void modifierStatutRendezVous(int id, String statut) {
        if (dao.modifierStatut(id, statut)) {
            System.out.println(" Le rendez-vous n°" + id + " est maintenant : " + statut);
        } else {
            System.out.println("Aucun rendez-vous trouvé avec cet ID.");
        }
    }
}