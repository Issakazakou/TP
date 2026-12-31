<?php
require_once 'Acces.php';
// CORRECTION : suppression de require_once 'joueurs.php' (inutile ici car la classe n'est pas utilisée).
// CORRECTION : suppression de require_once 'index.php' !
// Inclure index.php envoyait déjà du HTML avant header("Location: ..."),
// ce qui bloquait la redirection ("headers already sent") et affichait l'ancien tableau.

// CORRECTION : les noms des paramètres $_GET doivent correspondre aux attributs "name" de form.php
// (dateNaissance et positions[] au lieu de date et pos[]).
// On utilise trim() pour nettoyer les espaces autour du nom.
$nom = isset($_GET["nom"]) ? trim($_GET["nom"]) : null;
$date = $_GET["dateNaissance"] ?? null;
$pos = $_GET["positions"] ?? [];

// CORRECTION : validation minimale pour éviter d'ajouter des entrées vides/null dans joueurs.json
// si on ouvre Ajouter.php directement ou sans remplir le formulaire.
if ($nom === null || $nom === "" || $date === null || $date === "") {
    header("Location: form.php");
    exit; // CORRECTION : toujours arrêter le script après une redirection header().
}

// CORRECTION : s'assurer que $pos est bien un tableau avant de l'enregistrer.
if (!is_array($pos)) {
    $pos = [];
}

// CORRECTION : la clé doit être "positions" (avec un "s") pour correspondre à joueurs.json et ihm.html
// (avant : "position" sans "s", ce qui provoquait une erreur "Undefined array key").
$T = [
    "nom" => $nom,
    "dateNaissance" => $date,
    "positions" => array_values($pos)
];

// Mise à jour du fichier JSON
$j = Acces::recupere();
array_push($j, $T);
Acces::ecraser($j);

// CORRECTION : suppression de "echo $nom;" avant header().
// Tout affichage (echo, HTML, espace avant <?php) avant header() empêche la redirection HTTP.
header("Location: index.php");
exit; // CORRECTION : arrête l'exécution après la redirection.
?>