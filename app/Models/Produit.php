
<?php

class Produit
{
    private ?int $id;
    private string $libelle;
    private float $prix;
    private int $quantite;
    private int $seuilAlerte;
    private ?int $categorie;

    public function __construct(
        ?int $id,
        string $libelle,
        float $prix,
        int $quantite,
        int $seuilAlerte,
        ?int $categorie
    ) {
        $this->id = $id;
        $this->setLibelle($libelle);
        $this->setPrix($prix);
        $this->setQuantite($quantite);
        $this->setSeuilAlerte($seuilAlerte);
        $this->categorie = $categorie;
    }

    public function setLibelle(string $libelle): void
    {
        if (trim($libelle) === '') {
            throw new InvalidArgumentException("Libellé obligatoire");
        }

        $this->libelle = trim($libelle);
    }

    public function setPrix(float $prix): void
    {
        if ($prix <= 0) {
            throw new InvalidArgumentException("Prix invalide");
        }

        $this->prix = $prix;
    }

    public function setQuantite(int $quantite): void
    {
        if ($quantite < 0) {
            throw new InvalidArgumentException("Quantité invalide");
        }

        $this->quantite = $quantite;
    }

    public function setSeuilAlerte(int $seuil): void
    {
        if ($seuil < 0) {
            throw new InvalidArgumentException("Seuil invalide");
        }

        $this->seuilAlerte = $seuil;
    }

    public function getId(): ?int { return $this->id; }
    public function getLibelle(): string { return $this->libelle; }
    public function getPrix(): float { return $this->prix; }
    public function getQuantite(): int { return $this->quantite; }
    public function getSeuilAlerte(): int { return $this->seuilAlerte; }
    public function getCategorie(): ?int { return $this->categorie; }

    public function estEnAlerte(): bool
    {
        return $this->quantite <= $this->seuilAlerte;
    }

    public function __toString(): string
    {
        return $this->libelle . ' - ' . $this->prix . ' DH';
    }
}
