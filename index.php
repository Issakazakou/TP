<?php 
require_once 'Acces.php';
$joueurs=Acces::recupere(); 
include("ihm.html");//inclusion du fichier html  atravers la methode  inclusion //

?>