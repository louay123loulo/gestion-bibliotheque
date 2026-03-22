<?php
// Classe de configuration pour la connexion à la base de données
// Utilise le pattern Singleton pour éviter les connexions multiples
// Auteur : Louay

class Config
{
    // Instance unique de PDO (connexion à la BDD)
    private static $pdo = null;

    // Méthode statique pour récupérer la connexion
    public static function getConnexion()
    {
        // Vérifier si la connexion existe déjà
        if (!isset(self::$pdo)) {
            // Paramètres de connexion
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "projetweb";

            try {
                // Création de la connexion PDO avec les paramètres
                self::$pdo = new PDO(
                    "mysql:host=$servername;dbname=$dbname",
                    $username,
                    $password
                );
                // Activer le mode exception pour les erreurs
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                // Définir le mode de récupération par défaut en tableau associatif
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}