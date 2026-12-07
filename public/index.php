
<?php

session_start();

require_once __DIR__ . '/../config/database.php';

// Core
require_once __DIR__ . '/../app/Core/Controller.php';
require_once __DIR__ . '/../app/Core/Router.php';

// Models
require_once __DIR__ . '/../app/Models/Personne.php';
require_once __DIR__ . '/../app/Models/Utilisateur.php';
require_once __DIR__ . '/../app/Models/Produit.php';
require_once __DIR__ . '/../app/Models/StockManager.php';

// Controllers
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/ProduitController.php';
require_once __DIR__ . '/../app/Controllers/ExportController.php';

// Création du routeur
$router = new Router();

// Création des contrôleurs
$authController = new AuthController();
$produitController = new ProduitController();
$exportController = new ExportController();

// Routes Login
$router->get('login', [$authController, 'login']);
$router->post('login', [$authController, 'login']);

// Route Dashboard
$router->get('produits', [$produitController, 'index']);
$router->get('exporter', [$exportController, 'exporter']);
$router->get('ajouter', [$produitController, 'ajouter']);
$router->post('ajouter', [$produitController, 'ajouter']);
$router->get('modifier', [$produitController, 'modifier']);
$router->post('modifier', [$produitController, 'modifier']);
$router->post('supprimer', [$produitController, 'supprimer']);
$router->post('ajusterQuantite', [$produitController, 'ajusterQuantite']);
// Route Logout
$router->get('logout', [$authController, 'logout']);

// Lancement de l'application
$router->dispatch();
