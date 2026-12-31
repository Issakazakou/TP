<?php
require_once "Acces.php";

// REMARQUE : cette classe porte le même nom "Joueurs" que dans joueurs.php.
// Ne pas inclure les deux fichiers en même temps (sinon erreur "Cannot declare class Joueurs").
class Joueurs {
    // CORRECTION : ?string au lieu de string car fabrique() et depuisGet() acceptent null.
    private ?string $nom;
    private ?string $dateNaissance;
    private array $positions;

    private function __construct(?string $nom, ?string $dateNaissance, array $pos) {
        $this->nom = $nom;
        $this->dateNaissance = $dateNaissance;
        // CORRECTION : avant, c'était "$this->pos = $pos;" alors que la propriété déclarée était "$position"
        // (erreur fatale : Typed property not initialized). Harmonisé sur "$this->positions".
        $this->positions = $pos;
    }

    // Fonction fabrique
    public static function fabrique(?string $nom, ?string $dateNaissance, array $pos = []): static {
        return new static($nom, $dateNaissance, $pos);
    }

    public static function depuisGet(): static {
        return static::fabrique(
            $_GET["nom"] ?? null,
            // CORRECTION : harmonisé avec form.php (dateNaissance et positions[])
            $_GET["dateNaissance"] ?? $_GET["date"] ?? null,
            $_GET["positions"] ?? $_GET["pos"] ?? []
        );
    }

    public function toArray(): array {
        return [
            "nom" => $this->nom,
            "dateNaissance" => $this->dateNaissance,
            // CORRECTION : clé "positions" (avec un "s") pour correspondre à joueurs.json et ihm.html
            "positions" => $this->positions,
        ];
    }

    public function __toString(): string {
        // CORRECTION : ajout des espaces manquants et gestion du cas null avec ?? ''
        $msg = "Le joueur du nom : " . htmlspecialchars($this->nom ?? '');
        $msg .= ", né le : " . htmlspecialchars($this->dateNaissance ?? '');
        $msg .= ", joue aux positions : " . implode(", ", array_map('htmlspecialchars', $this->positions));
        return $msg;
    }
}

$joueur = Joueurs::depuisGet();

// CORRECTION : avant, "Acces::ecraser($joueurs->toArray());" écrasait TOUT le fichier joueurs.json
// avec un seul joueur ! Il faut d'abord récupérer la liste, ajouter le joueur, puis sauvegarder.
$liste = Acces::recupere();
$liste[] = $joueur->toArray();
Acces::ecraser($liste);

// Affichage via __toString()
echo "<h1>$joueur</h1>";
?>
