<?php
class Joueurs {
    private string $nom;
    private string $d;
    private array $positions;

    // CORRECTION : ajout des types sur les paramètres du constructeur pour cohérence avec les propriétés.
    public function __construct(string $n, string $d, array $pos) {
        $this->nom = $n;
        $this->d = $d;
        $this->positions = $pos;
    }

    public function get_Nom(): string {
        return $this->nom;
    }

    public function get_Date(): string {
        return $this->d;
    }

    public function get_Position(): array {
        return $this->positions;
    }

    public function set_Nom(string $nom): void {
        $this->nom = $nom;
    }

    // CORRECTION : l'ancienne méthode s'appelait set_D() mais modifiait $this->positions (erreur de nom/logique).
    // On sépare correctement set_Date() et set_Positions().
    public function set_Date(string $d): void {
        $this->d = $d;
    }

    public function set_Positions(array $pos): void {
        $this->positions = $pos;
    }
}
?>