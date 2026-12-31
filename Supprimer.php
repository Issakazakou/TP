<?php
require_once 'Acces.php';

$j = Acces::recupere();
$indice = $_GET["id"] ?? null;

// CORRECTION : comparaison stricte (===) au lieu de == pour éviter les bugs avec l'index 0.
if ($indice === null || $indice === "") {
    echo "<h1>Aucun joueur à supprimer</h1>";
} elseif (isset($j[$indice])) {
    unset($j[$indice]);
    // CORRECTION : sans array_values(), unset() crée un "trou" dans les indices et json_encode()
    // transforme alors le tableau JSON [...] en objet JSON {"0":..., "2":...} !
    // (À garder commenté seulement si votre prof veut volontairement observer l'effet de unset seul.)
    $j = array_values($j);
    Acces::ecraser($j);
    // CORRECTION : ajout d'un espace après "Location:" et d'un exit; pour stopper le script après redirection
    // (sinon le echo en dessous s'exécutait quand même).
    header("Location: index.php");
    exit;
} else {
    // CORRECTION : avant, le message "joueurs supprimer avec succes" s'affichait même si l'id n'existait pas !
    echo "<h1>Joueur introuvable</h1>";
}
?>