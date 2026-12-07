
<?php

require_once __DIR__ . '/Produit.php';

class StockManager
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // 1. Récupérer tous les produits
    public function getAllProduits(
        ?int $categorieId = null,
        ?string $recherche = null
    ): array {

        $sql = "SELECT * FROM produits WHERE 1=1";
        $params = [];

        if ($categorieId !== null) {
            $sql .= " AND categorie_id = :cat";
            $params['cat'] = $categorieId;
        }

        if ($recherche !== null && trim($recherche) !== '') {
            $sql .= " AND libelle LIKE :recherche";
            $params['recherche'] = '%' . trim($recherche) . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $produits = [];

        while ($row = $stmt->fetch()) {
            $produits[] = new Produit(
                (int)$row['id'],
                $row['libelle'],
                (float)$row['prix'],
                (int)$row['quantite'],
                (int)$row['seuil_alerte'],
                $row['categorie_id'] !== null
                    ? (int)$row['categorie_id']
                    : null
            );
        }

        return $produits;
    }

    // 2. Récupérer un produit par ID
    public function getProduitById(int $id): ?Produit
    {
        $sql = "SELECT * FROM produits WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new Produit(
            (int)$row['id'],
            $row['libelle'],
            (float)$row['prix'],
            (int)$row['quantite'],
            (int)$row['seuil_alerte'],
            $row['categorie_id'] !== null
                ? (int)$row['categorie_id']
                : null
        );
    }

    // 3. Statistiques du dashboard
    public function getStatistiques(): array
    {
        $sql = "SELECT
                COALESCE(SUM(prix * quantite), 0) AS valeur_totale,
                COUNT(*) AS nb_references,
                SUM(CASE
                    WHEN quantite <= seuil_alerte
                    THEN 1 ELSE 0
                END) AS nb_alertes
                FROM produits";

        return $this->db->query($sql)->fetch();
    }

    // 4. Ajouter un produit
    public function ajouterProduit(Produit $p): bool
    {
        $sql = "INSERT INTO produits
                (libelle, prix, quantite, seuil_alerte, categorie_id)
                VALUES (:libelle, :prix, :quantite, :seuil, :categorie)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'libelle' => $p->getLibelle(),
            'prix' => $p->getPrix(),
            'quantite' => $p->getQuantite(),
            'seuil' => $p->getSeuilAlerte(),
            'categorie' => $p->getCategorie()
        ]);
    }

    // 5. Modifier un produit
    public function modifierProduit(Produit $p): bool
    {
        $sql = "UPDATE produits SET
                libelle = :libelle,
                prix = :prix,
                quantite = :quantite,
                seuil_alerte = :seuil,
                categorie_id = :categorie
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'libelle' => $p->getLibelle(),
            'prix' => $p->getPrix(),
            'quantite' => $p->getQuantite(),
            'seuil' => $p->getSeuilAlerte(),
            'categorie' => $p->getCategorie(),
            'id' => $p->getId()
        ]);
    }

    // 6. Ajuster la quantité
        public function modifierQuantite(
        int $idProduit,
        int $delta
    ): bool {
        if (!in_array($delta, [-1, 1], true)) {
            return false;
        }

        $sql = "UPDATE produits
                SET quantite = quantite + :delta
                WHERE id = :id
                AND quantite >= :minimum";
                
        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'delta' => $delta,
            'id' => $idProduit,
            'minimum' => max(0, -$delta)
        ]);

        return $stmt->rowCount() > 0;
    }

    // 7. Supprimer un produit
    public function supprimerProduit(int $idProduit): bool
    {
        $sql = "DELETE FROM produits WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $idProduit]);
    }

    
    // 8. Exporter le stock en CSV
    public function exporterStockCSV($file): void
    {
        $sql = "SELECT
                p.id,
                p.libelle,
                p.prix,
                p.quantite,
                p.seuil_alerte,
                c.libelle AS categorie
                FROM produits p
                LEFT JOIN categories c
                ON p.categorie_id = c.id";

        $stmt = $this->db->query($sql);

        fputcsv($file, [
            'ID',
            'Libelle',
            'Prix',
            'Quantite',
            'Statut',
            'Categorie'
        ], ';');

        while ($row = $stmt->fetch()) {
            $statut = ($row['quantite'] <= $row['seuil_alerte'])
                ? 'ALERTE STOCK'
                : 'EN STOCK';

            fputcsv($file, [
                $row['id'],
                $row['libelle'],
                $row['prix'],
                $row['quantite'],
                $statut,
                $row['categorie'] ?? ''
            ], ';');
        }
    }
}