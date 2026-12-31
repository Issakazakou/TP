<!-- CORRECTION : ajout de <!DOCTYPE html> pour éviter le mode quirks du navigateur -->
<!DOCTYPE html>
<!-- CORRECTION : lang="fr" au lieu de "en" pour une page en français -->
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un joueur</title>
</head>
<body>
    <header></header>
<main>
    <form action="Ajouter.php" method="GET">
        <fieldset>
            <legend>Joueurs</legend>
            <!-- CORRECTION : ajout de id="nom" pour relier le <label for="nom"> + required pour empêcher un nom vide -->
            <label for="nom">Nom</label>
            <input type="text" id="nom" placeholder="nom" name="nom" required><br><br>

            <!-- CORRECTION : for="dateNaissance" (avant : "prenom"), id="dateNaissance" et name="dateNaissance"
                 (avant : name="date", ce qui ne correspondait pas à Ajouter.php) + required -->
            <label for="dateNaissance">Date de naissance</label>
            <input type="date" id="dateNaissance" name="dateNaissance" required><br><br>
        </fieldset>

        <!-- CORRECTION : un seul <legend> par <fieldset> en HTML valide, donc on ouvre un second <fieldset> -->
        <fieldset>
            <legend>Postes</legend>
            <!-- CORRECTION : name="positions[]" (avant : pos[]) pour correspondre à Ajouter.php et joueurs.json.
                 Valeurs harmonisées avec joueurs.json : "MIL" (avant : "MILL") et "GRD" (avant : "GR"). -->
            <label><input type="checkbox" name="positions[]" value="MIL"> MIL</label>
            <label><input type="checkbox" name="positions[]" value="ATT"> ATT</label>
            <label><input type="checkbox" name="positions[]" value="DF"> DF</label>
            <label><input type="checkbox" name="positions[]" value="GRD"> GRD</label>
        </fieldset><br>

        <button type="submit">Ajouter</button>
        <!-- CORRECTION : faute d'orthographe "Annuller" -> "Annuler" -->
        <button type="reset">Annuler</button>
        <!-- CORRECTION : l'ancienne balise était <fieldset> au lieu de </fieldset> (balise non fermée) -->
    </form>
</main>
    <footer></footer>
</body>
</html>