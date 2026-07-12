package models;

public class Prestation {
    private int id;
    private String nomClient;
    private String telephoneClient;
    private String typePose;
    private String dateRendezvous;
    private String heureRendezvous;
    private String moyenPaiement;
    private String statut;


    public Prestation(int id, String nomClient, String telephoneClient, String typePose, 
                      String dateRendezvous, String heureRendezvous, String moyenPaiement, String statut) {
        this.id = id;
        this.nomClient = nomClient;
        this.telephoneClient = telephoneClient;
        this.typePose = typePose;
        this.dateRendezvous = dateRendezvous;
        this.heureRendezvous = heureRendezvous;
        this.moyenPaiement = moyenPaiement;
        this.statut = statut;
    }

    
    public int getId() { return id; }
    public String getNomClient() { return nomClient; }
    public String getTelephoneClient() { return telephoneClient; }
    public String getTypePose() { return typePose; }
    public String getDateRendezvous() { return dateRendezvous; }
    public String getHeureRendezvous() { return heureRendezvous; }
    public String getMoyenPaiement() { return moyenPaiement; }
    public String getStatut() { return statut; }
    
    public void setStatut(String statut) { this.statut = statut; }
}