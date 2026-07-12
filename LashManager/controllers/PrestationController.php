<?php
require_once __DIR__ . '/../models/PrestationModel.php';

class PrestationController {
    private $model;

    public function __construct() {
        $this->model = new PrestationModel();
    }

    
    public function creerPrestation($nom, $cabine, $seances, $type) {
        if (empty($nom) || $cabine <= 0 || $seances <= 0) {
            return "Erreur : Numéro de cabine et nombre de séances doivent être supérieurs à 0.";
        }
        $typesAutorises = ['STANDARD', 'CONFORT', 'SUITE'];
        if (!in_array($type, $typesAutorises)) {
            return "Erreur : Type de pose invalide.";
        }

        $this->model->inserer($nom, $cabine, $seances, $type);
        return "Succès : La prestation pour $nom a bien été validée !";
    }

   
    public function listerActives() {
        return $this->model->obtenirActives();
    }

    public function annulerPrestation($id) {
        if ($id <= 0 || !$this->model->verifierExiste($id)) {
            return "Erreur : L'ID de la prestation n'existe pas.";
        }
        $this->model->modifierStatut($id, 'ANNULEE');
        return "Succès : La prestation ID $id a été annulée.";
    }


    public function calculerCA() {
        $liste = $this->model->obtenirActives();
        $total = 0;
        
        $tarifs = [
            'STANDARD' => 25000,
            'CONFORT' => 50000,
            'SUITE' => 100000
        ];

        foreach ($liste as $row) {
            $total += $row['nombre_seances'] * $tarifs[$row['type_pose']];
        }
        return $total;
    }

    public function sejourPlusLong() {
        return $this->model->obtenirSejourPlusLong();
    }
}