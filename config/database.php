<?php
// =============================================================
//  config/database.php
//  Une seule fonction : get_pdo()
//  Elle retourne la connexion PDO à MySQL
//  Utilisation dans les models : $pdo = get_pdo();
// =============================================================

function get_pdo(): PDO {

    // Ces 4 variables sont les seules à modifier si tu changes d'environnement
    $host     = 'localhost';
    $dbname   = 'gestion_stagiaires';
    $username = 'root';   // Par défaut sur XAMPP
    $password = '';       // Vide par défaut sur XAMPP

    // static : la connexion est créée UNE SEULE FOIS
    // Si get_pdo() est appelée 10 fois, elle ne se reconnecte pas 10 fois
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

            $pdo = new PDO($dsn, $username, $password, [
                // Lance une exception si une requête SQL échoue
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                // Les résultats arrivent sous forme $row['nom'] et non $row[0]
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Vraies requêtes préparées = protection anti-injection SQL
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);

        } catch (PDOException $e) {
            // Pendant le développement on affiche l'erreur
            // En production : remplacer par un message générique
            die("Erreur de connexion : " . $e->getMessage());
        }
    }

    return $pdo;
}