<?php
    include 'connexion.php';
    $sql = "SELECT * FROM etudiant";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while($ligne = mysqli_fetch_assoc($result)) {
?>
<link rel="stylesheet" href="global.css">
<link rel="stylesheet" href="saisie_note.css">
    <section class="note-affichage">
        <div class="head-table">
            <div class="etudiant-info">
                <?php echo "Matricule: B-2026-" . $ligne['id']; ?><br>
                <?php echo "Nom: " . $ligne['nom']; ?><br>
                <?php echo "Prénom: " . $ligne['prenom']; ?><br>
            </div>
            <div class="qr-code">
                <img src="qrcodes/qr_<?php echo $ligne['id']; ?>.png" width="100" height="100" alt="QR Code">
            </div>

        </div>
            <div class="note-table">
                <?php include 'table_notes.php'; ?>
            </div>
            <button type="submit">Soumettre</button>
        
    </section>
    <a href="bulletin.php?id=<?php echo $ligne['id']; ?>">
    <button type="button">Voir le bulletin</button>
</a>
<?php
        }
    } else {
        echo "Aucun étudiant inscrit";
    }
?>