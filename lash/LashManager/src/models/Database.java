package models;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.SQLException;

public class Database {
    private static Connection connection = null;

    
    private static final String URL = "jdbc:mysql://localhost:3306/lashmanager?useSSL=false&serverTimezone=UTC";
    private static final String USER = "root";
    private static final String PASSWORD = "passer123@"; 

    public static Connection getConnection() {
        if (connection == null) {
            try {
                
                Class.forName("com.mysql.cj.jdbc.Driver");
                connection = DriverManager.getConnection(URL, USER, PASSWORD);
                System.out.println("Connexion BDD réussie en Java !");
            } catch (ClassNotFoundException e) {
                System.err.println(" Erreur : Pilote JDBC MySQL introuvable dans le dossier lib.");
            } catch (SQLException e) {
                System.err.println("Erreur de connexion BDD : " + e.getMessage());
            }
        }
        return connection;
    }
}