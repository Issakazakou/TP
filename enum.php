<?php
// CORRECTION : faute de frappe "Postions" -> "Positions" + ajout du type ": string"
// obligatoire pour une énumération avec valeurs (backed enum).
enum Positions: string {
    // CORRECTION : pas de ":" après "case", et point-virgule ";" au lieu de virgule "," à la fin de chaque cas.
    // Valeurs harmonisées avec joueurs.json (GRD et MIL).
    case GRD = "GRD";
    case DF = "DF";
    case MIL = "MIL";
    case ATT = "ATT";
}
?>