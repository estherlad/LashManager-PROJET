package models;

public abstract class Utilisateur {
    protected String login;
    protected String role;

    public Utilisateur(String login, String role) {
        this.login = login;
        this.role = role;
    }

    public String getLogin() { return login; }
    public String getRole() { return role; }
    
    
    public abstract void afficherMenu(controllers.PrestationController controller);
}