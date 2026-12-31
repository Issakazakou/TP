function supprimer(id) {
    fetch("Supprimer.php?id=" + id)
        .then(response => {
            if (response.ok) {
                document.getElementById("joueur-" + id).remove();
            } else {
                alert("Suppression impossible");
            }
        });
}