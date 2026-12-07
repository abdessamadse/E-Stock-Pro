
<?php

class ConnexionBDD
{
    private static ?PDO $connexion = null;

    public static function getInstance(): PDO
    {
        if (self::$connexion === null) {

            $host = 'localhost';
            $dbname = 'gestion_stock_db';
            $username = 'root';
            $password = '';

            $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

            try {
                self::$connexion = new PDO(
                    $dsn,
                    $username,
                    $password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );

            } catch (PDOException $e) {
                die("Erreur de connexion à la base de données.");
            }
        }

        return self::$connexion;
    }
}

// Fonction de protection contre XSS
function e(?string $val): string
{
    return htmlspecialchars(
        $val ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}
