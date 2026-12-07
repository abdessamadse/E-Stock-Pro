
<?php

require_once __DIR__ . '/Personne.php';

class Utilisateur extends Personne
{
    private string $motDePasse;
    private string $role;

    public function __construct(
        string $nom,
        string $prenom,
        string $email,
        string $motDePasse,
        string $role
    ) {
        parent::__construct($nom, $prenom, $email);

        $this->motDePasse = $motDePasse;

        if (!in_array($role, ['ADMIN', 'GESTIONNAIRE'], true)) {
            throw new InvalidArgumentException("Role invalide");
        }

        $this->role = $role;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function verifierMotDePasse(string $mot): bool
    {
        return password_verify($mot, $this->motDePasse);
    }

    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }
    
    public static function trouverParEmail(PDO $db, string $email): ?array
    {
        $sql = "SELECT id, nom, prenom, email, mot_de_passe, role
                FROM utilisateurs
                WHERE email = :email
                LIMIT 1";

        $stmt = $db->prepare($sql);
        $stmt->execute(['email' => $email]);

        $utilisateur = $stmt->fetch();

        return $utilisateur ?: null;
    }
}

