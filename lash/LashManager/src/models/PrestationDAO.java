package models;

import java.sql.*;
import java.util.ArrayList;
import java.util.List;

public class PrestationDAO {

 
    public List<Prestation> obtenirToutes() {
        List<Prestation> liste = new ArrayList<>();
        String sql = "SELECT * FROM prestations ORDER BY date_rendezvous ASC";
        
        try (Connection conn = Database.getConnection();
             Statement stmt = conn.createStatement();
             ResultSet rs = stmt.executeQuery(sql)) {

            while (rs.next()) {
                liste.add(new Prestation(
                    rs.getInt("id"),
                    rs.getString("nom_client"),
                    rs.getString("telephone_client"),
                    rs.getString("type_pose"),
                    rs.getString("date_rendezvous"),
                    rs.getString("heure_rendezvous"),
                    rs.getString("moyen_paiement"),
                    rs.getString("statut")
                ));
            }
        } catch (SQLException e) {
            System.err.println("Erreur de lecture : " + e.getMessage());
        }
        return liste;
    }


    public boolean ajouter(String nom, String tel, String pose, String date, String heure, String paiement) {
        String sql = "INSERT INTO prestations (nom_client, telephone_client, type_pose, date_rendezvous, heure_rendezvous, moyen_paiement, statut) VALUES (?, ?, ?, ?, ?, ?, 'En attente')";
        
        try (Connection conn = Database.getConnection();
             PreparedStatement pstmt = conn.prepareStatement(sql)) {
            
            pstmt.setString(1, nom);
            pstmt.setString(2, tel);
            pstmt.setString(3, pose);
            pstmt.setString(4, date);
            pstmt.setString(5, heure);
            pstmt.setString(6, paiement);
            
            return pstmt.executeUpdate() > 0;
        } catch (SQLException e) {
            System.err.println("Erreur d'insertion : " + e.getMessage());
            return false;
        }
    }

    // 3. Équivalent de ton bouton "Annuler" ou "Valider"
    public boolean modifierStatut(int id, String nouveauStatut) {
        String sql = "UPDATE prestations SET statut = ? WHERE id = ?";
        
        try (Connection conn = Database.getConnection();
             PreparedStatement pstmt = conn.prepareStatement(sql)) {
            
            pstmt.setString(1, nouveauStatut);
            pstmt.setInt(2, id);
            
            return pstmt.executeUpdate() > 0;
        } catch (SQLException e) {
            System.err.println("Erreur de mise à jour : " + e.getMessage());
            return false;
        }
    }
}