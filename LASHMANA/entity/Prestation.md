type Prestation = Classe
Debut
    prive id: entier
    prive nomClient: chaine
    prive telephoneClient: chaine
    prive typePose: chaine
    prive dateRendezvous: chaine
    prive heureRendezvous: chaine
    prive moyenPaiement: chaine
    prive statut: chaine

    public Prestation()
    Debut
    Fin

    public Prestation(id: entier, nom: chaine, tel: chaine, pose: chaine, dt: chaine, hr: chaine, paye: chaine, st: chaine)
    Debut
        this.id <-- id
        this.nomClient <-- nom
        this.telephoneClient <-- tel
        this.typePose <-- pose
        this.dateRendezvous <-- dt
        this.heureRendezvous <-- hr
        this.moyenPaiement <-- paye
        this.statut <-- st
    Fin

    public fonction getId(): entier Debut retourner this.id Fin
    public fonction getNomClient(): chaine Debut retourner this.nomClient Fin
    public fonction getStatut(): chaine Debut retourner this.statut Fin
    public procedure setStatut(st: chaine) Debut this.statut <-- st Fin
    
    public fonction toString(): chaine
    Debut
        retourner "ID: ", this.id, " | Client: ", this.nomClient, " | Pose: ", this.typePose, " | [", this.statut, "]"
    Fin
FinClasse