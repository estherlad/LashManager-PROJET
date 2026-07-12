<?php

class Database {
    private static $pdo = null;

    public static function getConnection() {
        if (self::$pdo === null) {
            try {
                
                self::$pdo = new PDO(
                    "mysql:host=localhost;dbname=lashmanager;charset=utf8", 
                    "root", 
                    "passer123@", 
                    [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
                );
            } catch (PDOException $e) {
                die("Erreur de connexion BDD : " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}