const MAX = 500
type TabPrestations = tableau[1..MAX] Prestation

type PrestationService = Classe
Debut
    prive listeRDV: TabPrestations
    prive nbreRDV: entier

    public PrestationService()
    Debut
        this.nbreRDV <-- 0
    Fin

 
    public procedure ajouterRendezVous(p: Prestation)
    Debut
        si (this.nbreRDV < MAX) alors
            this.nbreRDV <-- this.nbreRDV + 1
            this.listeRDV[this.nbreRDV] <-- p
            Ecrire("Rendez-vous enregistré !")
        sinon
            Ecrire("Mémoire saturée.")
        Fsi
    Fin

 
    public procedure listerTout()
    var i: entier
    Debut
        pour (i <-- 1; i <= this.nbreRDV; i <-- i + 1) faire
            Ecrire(this.listeRDV[i].toString())
        Fpour
    Fin

    
    public procedure listerParClient(nom: chaine)
    var i: entier
    Debut
        pour (i <-- 1; i <= this.nbreRDV; i <-- i + 1) faire
            si (this.listeRDV[i].getNomClient() = nom) alors
                Ecrire(this.listeRDV[i].toString())
            Fsi
        Fpour
    Fin

   
    public procedure modifierStatut(id: entier, nvStatut: chaine)
    var i: entier trouve: booleen
    Debut
        trouve <-- faux
        pour (i <-- 1; i <= this.nbreRDV; i <-- i + 1) faire
            si (this.listeRDV[i].getId() = id) alors
                this.listeRDV[i].setStatut(nvStatut)
                trouve <-- vrai
                Ecrire("Statut mis à jour avec succès.")
            Fsi
        Fpour
        si (trouve = faux) alors Ecrire("Aucun rendez-vous trouvé avec cet ID.") Fsi
    Fin
FinClasse