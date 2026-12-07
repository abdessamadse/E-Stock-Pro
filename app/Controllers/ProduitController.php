
<?php

require_once __DIR__ . '/../Core/Controller.php';
require_once __DIR__ . '/../Models/StockManager.php';
require_once __DIR__ . '/../Models/Produit.php';
require_once __DIR__ . '/../../config/database.php';

class ProduitController extends Controller
{
    private StockManager $stockManager;
    private PDO $db;

    public function __construct()
    {
        $this->db = ConnexionBDD::getInstance();
        $this->stockManager = new StockManager($this->db);
    }
private function getCategories(): array
{
    $stmt = $this->db->query(
        "SELECT id, libelle FROM categories ORDER BY libelle"
    );

    return $stmt->fetchAll();
}

private function categorieExiste(?int $id): bool
{
    if ($id === null) {
        return true;
    }

    $stmt = $this->db->prepare(
        "SELECT COUNT(*) FROM categories WHERE id = :id"
    );

    $stmt->execute(['id' => $id]);

    return (int) $stmt->fetchColumn() > 0;
}
    

    public function index(): void
    {
        $this->requireLogin();

        $recherche = trim($_GET['recherche'] ?? '');

        $categorieId = isset($_GET['categorie'])
            && $_GET['categorie'] !== ''
            ? (int) $_GET['categorie']
            : null;

        $produits = $this->stockManager->getAllProduits(
            $categorieId,
            $recherche
        );

        $statistiques = $this->stockManager->getStatistiques();
        $categories = $this->getCategories();

        $this->render('produits/index', [
            'produits' => $produits,
            'statistiques' => $statistiques,
            'recherche' => $recherche,
            'categorieId' => $categorieId,
            'categories' => $categories,
        ]);
    }

    public function ajouter(): void
    {
        $this->requireRole('ADMIN');

        $categories = $this->getCategories();
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {
                $libelle = trim($_POST['libelle'] ?? '');
                $prix = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
                $quantite = filter_var($_POST['quantite'] ?? '', FILTER_VALIDATE_INT);
                $seuil = filter_var($_POST['seuil_alerte'] ?? '', FILTER_VALIDATE_INT);

                $categorie = ($_POST['categorie_id'] ?? '') !== ''
                    ? (int) $_POST['categorie_id']
                    : null;

                if (
                    $libelle === '' ||
                    $prix === false ||
                    $prix <= 0 ||
                    $quantite === false ||
                    $quantite < 0 ||
                    $seuil === false ||
                    $seuil < 0
                ) {
                    if (!$this->categorieExiste($categorie)) {
    throw new InvalidArgumentException(
        "Catégorie invalide."
    );
}
                    throw new InvalidArgumentException(
                        "Veuillez vérifier les informations saisies."
                    );
                }

                $produit = new Produit(
                    null,
                    $libelle,
                    (float) $prix,
                    (int) $quantite,
                    (int) $seuil,
                    $categorie
                );

                $this->stockManager->ajouterProduit($produit);

                $this->redirect('index.php?route=produits');

            } catch (InvalidArgumentException $e) {
                $erreur = $e->getMessage();
            } catch (PDOException $e) {
                $erreur = "Erreur lors de l'ajout du produit.";
            }
        }

        $this->render('produits/ajouter', [
            'categories' => $categories,
            'erreur' => $erreur
        ]);
    }

public function modifier(): void
{
    $this->requireRole('ADMIN');

    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0) {
        $this->redirect('index.php?route=produits');
    }

    $produit = $this->stockManager->getProduitById($id);

    if (!$produit) {
        $this->redirect('index.php?route=produits');
    }

    $categories = $this->getCategories();
    $erreur = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            $libelle = trim($_POST['libelle'] ?? '');
            $prix = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
            $quantite = filter_var($_POST['quantite'] ?? '', FILTER_VALIDATE_INT);
            $seuil = filter_var($_POST['seuil_alerte'] ?? '', FILTER_VALIDATE_INT);

            $categorie = ($_POST['categorie_id'] ?? '') !== ''
                ? (int) $_POST['categorie_id']
                : null;

            if (
                $libelle === '' ||
                $prix === false || $prix <= 0 ||
                $quantite === false || $quantite < 0 ||
                $seuil === false || $seuil < 0
            ) {
                if (!$this->categorieExiste($categorie)) {
    throw new InvalidArgumentException(
        "Catégorie invalide."
    );
}
                throw new InvalidArgumentException(
                    "Veuillez vérifier les informations."
                );
            }

            $nouveauProduit = new Produit(
                $id,
                $libelle,
                (float) $prix,
                (int) $quantite,
                (int) $seuil,
                $categorie
            );

            $this->stockManager->modifierProduit($nouveauProduit);

            $this->redirect('index.php?route=produits');

        } catch (InvalidArgumentException $e) {
            $erreur = $e->getMessage();
        } catch (PDOException $e) {
            $erreur = "Erreur lors de la modification.";
        }
    }

    $this->render('produits/modifier', [
        'produit' => $produit,
        'categories' => $categories,
        'erreur' => $erreur
    ]);
}

public function supprimer(): void
{
    $this->requireRole('ADMIN');

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Méthode non autorisée');
    }

    $id = filter_var(
        $_POST['id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (!$id || $id <= 0) {
        $this->redirect('index.php?route=produits');
    }

    try {
        $this->stockManager->supprimerProduit($id);
        $this->redirect('index.php?route=produits');
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Erreur lors de la suppression.');
    }
}

public function ajusterQuantite(): void
{
    $this->requireLogin();

    if (!in_array($_SESSION['user']['role'], ['ADMIN', 'GESTIONNAIRE'], true)) {
        http_response_code(403);
        exit('Accès interdit');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Méthode non autorisée');
    }

    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    $delta = filter_var($_POST['delta'] ?? '', FILTER_VALIDATE_INT);

    if (!$id || $id <= 0 || !in_array($delta, [-1, 1], true)) {
        $this->redirect('index.php?route=produits');
    }

    try {
        $this->stockManager->modifierQuantite($id, $delta);
        $this->redirect('index.php?route=produits');
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Erreur lors de la modification du stock.');
    }
}

}
