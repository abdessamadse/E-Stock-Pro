
<?php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/Utilisateur.php';
require_once __DIR__ . '/../../config/database.php';

class AuthController extends Controller
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $motDePasse = $_POST['mot_de_passe'] ?? '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $motDePasse === '') {
                $erreur = "Email ou mot de passe invalide.";
                $this->render('auth/login', ['erreur' => $erreur]);
                return;
            }

            try {
                $db = ConnexionBDD::getInstance();

                $utilisateur = Utilisateur::trouverParEmail($db, $email);

                if ($utilisateur && password_verify(
                    $motDePasse,
                    $utilisateur['mot_de_passe']
                )) {

                    session_regenerate_id(true);

                    $_SESSION['user'] = [
                        'id' => $utilisateur['id'],
                        'nom' => $utilisateur['nom'],
                        'prenom' => $utilisateur['prenom'],
                        'email' => $utilisateur['email'],
                        'role' => $utilisateur['role']
                    ];

                    $this->redirect('index.php?route=produits');

                } else {
                    $erreur = "Email ou mot de passe incorrect.";
                }

            } catch (PDOException $e) {
                $erreur = "Erreur de connexion à la base de données.";
            }

            $this->render('auth/login', ['erreur' => $erreur]);
            return;
        }

        $this->render('auth/login');
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        $this->redirect('index.php?route=login');
    }
}
