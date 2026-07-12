type App = Classe
Debut
    prive App()
    Debut
    Fin

    public static procedure main()
    var 
        service: PrestationService
        userConnecte: Utilisateur
        identifiant, motDePasse: chaine
        choix, idChoisi, autoId: entier
        tel, pose, dt, hr, paye, nomC: chaine
    Debut
        service <-- new PrestationService()
        autoId <-- 0
        
        Ecrire("=========================================")
        Ecrire("     LASH BY ESTHER - PAGE DE CONNEXION  ")
        Ecrire("=========================================")
        Ecrire("Entrez votre identifiant : ")
        Lire(identifiant)

        
        si (identifiant = "admin" ou identifiant = "esther") alors
            userConnecte <-- new Admin("Esther")
        sinon
            userConnecte <-- new Client(identifiant)
        Fsi

        Ecrire("Connexion réussie en tant que : ", userConnecte.getRole())

       
        choix <-- 0
        
        si (userConnecte.getRole() = "ADMIN") alors
            
            faire
                Ecrire("\n--- TABLEAU DE BORD  ---")
                Ecrire("1- Voir TOUT le planning global")
                Ecrire("2- Valider/Annuler un rendez-vous")
                Ecrire("3- Inscrire et ajouter un client")
                Ecrire("4- Quitter")
                Lire(choix)

                cas (choix) vaut
                    1: service.listerTout()
                    2: 
                        Ecrire("Entrez l'ID du rendez-vous : ")
                        Lire(idChoisi)
                        Ecrire("Nouveau statut (Valide/Annule) : ")
                        Lire(dt) 
                        service.modifierStatut(idChoisi, dt)
                    3:
                        Ecrire("Nom de la cliente : ") Lire(nomC)
                        Ecrire("Téléphone : ") Lire(tel)
                        Ecrire("Type de pose : ") Lire(pose)
                        Ecrire("Date (AAAA-MM-JJ) : ") Lire(dt)
                        Ecrire("Heure (HH:MM) : ") Lire(hr)
                        Ecrire("Paiement : ") Lire(paye)
                        autoId <-- autoId + 1
                        service.ajouterRendezVous(new Prestation(autoId, nomC, tel, pose, dt, hr, paye, "En attente"))
                FinCas
            Tantque (choix != 4)

        sinon
        
            faire
                Ecrire("\n--- ESPACE CLIENT  ---")
                Ecrire("1- Voir mes rendez-vous")
                Ecrire("2- Prendre un nouveau rendez-vous")
                Ecrire("3- Annuler un de mes rendez-vous")
                Ecrire("4- Quitter")
                Lire(choix)

                cas (choix) vaut
                    1: service.listerParClient(userConnecte.getLogin())
                    2:
                        Ecrire("Téléphone : ") Lire(tel)
                        Ecrire("Type de pose : ") Lire(pose)
                        Ecrire("Date (AAAA-MM-JJ) : ") Lire(dt)
                        Ecrire("Heure (HH:MM) : ") Lire(hr)
                        Ecrire("Paiement : ") Lire(paye)
                        autoId <-- autoId + 1
                        // Le nom est automatiquement pris du compte connecté
                        service.ajouterRendezVous(new Prestation(autoId, userConnecte.getLogin(), tel, pose, dt, hr, paye, "En attente"))
                    3:
                        service.listerParClient(userConnecte.getLogin())
                        Ecrire("Entrez l'ID du rendez-vous à annuler : ")
                        Lire(idChoisi)
                        service.modifierStatut(idChoisi, "Annulé")
                FinCas
            Tantque (choix != 4)
        Fsi

        Ecrire(" Au revoir !")
    Fin
FinClasse