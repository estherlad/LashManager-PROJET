type Utilisateur = Classe
Debut
    protege login: chaine
    protege role: chaine

    public Utilisateur(login: chaine, role: chaine)
    Debut
        this.login <-- login
        this.role <-- role
    Fin

    public fonction getLogin(): chaine Debut retourner this.login Fin
    public fonction getRole(): chaine Debut retourner this.role Fin
FinClasse