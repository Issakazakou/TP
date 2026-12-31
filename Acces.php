<?php
class Acces {
    public static function recupere(): array {
        $chemin = "joueurs.json";
        // CORRECTION : vérifier que le fichier existe et n'est pas vide,
        // sinon fread($fichier, 0) lève une ValueError en PHP 8+ et json_decode peut retourner null.
        if (!file_exists($chemin) || filesize($chemin) === 0) {
            return [];
        }
        $fichier = fopen($chemin, "r");
        $donnes = fread($fichier, filesize($chemin));
        fclose($fichier);

        // CORRECTION : suppression de l'affectation inutile "$json=" dans le return
        // + garantie de retourner un tableau même si le JSON est invalide.
        $json = json_decode($donnes, true); // désérialisation
        return is_array($json) ? $json : [];
    }

    public static function ecraser(array $donnes): void {
        $chemin = "joueurs.json";
        $fichier = fopen($chemin, "w");
        // CORRECTION : le 2e paramètre de json_encode() n'est PAS un booléen (contrairement à json_decode).
        // Passer "true" valait JSON_HEX_TAG (1) par accident.
        // On utilise JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE pour un JSON lisible avec accents.
        $json = json_encode($donnes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        fwrite($fichier, $json);
        fclose($fichier);
    }
}
?>