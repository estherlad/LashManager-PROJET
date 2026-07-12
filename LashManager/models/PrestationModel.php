<?php

require_once __DIR__ . '/Database.php';

class PrestationModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function inserer($nom_client, $numero_cabine, $nombre_seances, $type_pose) {
        $sql = "INSERT INTO prestations (nom_client, numero_cabine, nombre_seances, type_pose) 
                VALUES (:nom, :cabine, :seances, :type_p)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom' => $nom_client,
            ':cabine' => $numero_cabine,
            ':seances' => $nombre_seances,
            ':type_p' => $type_pose
        ]);
    }

    public function obtenirActives() {
        $sql = "SELECT * FROM prestations WHERE statut = 'VALIDEE'";
        return $this->db->query($sql)->fetchAll();
    }

    public function modifierStatut($id, $statut) {
        $sql = "UPDATE prestations SET statut = :statut WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':statut' => $statut, ':id' => $id]);
    }

    public function verifierExiste($id) {
        $sql = "SELECT COUNT(*) FROM prestations WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetchColumn() > 0;
    }

    public function obtenirSejourPlusLong() {
        
        $sql = "SELECT * FROM prestations 
                WHERE statut = 'VALIDEE' 
                AND nombre_seances = (SELECT MAX(nombre_seances) FROM prestations WHERE statut = 'VALIDEE')";
        return $this->db->query($sql)->fetchAll();
    }
}