<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Qui nous sommee?</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="presentation.css">

</head>
<body>
     <section class="accueil-section1">
        <?php include 'nav.html'; ?>
    </section>
    <h1>liste des étudiants</h1>
    <?php
    include 'connexion.php';
    $sql = "SELECT * FROM etudiant";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
?>
        <?php while($ligne = mysqli_fetch_assoc($result)) { ?>
        <section class="affichage">
            <div class="aff-id"><?php echo $ligne['id']; ?></div>
            <div class="aff-nom"><?php echo $ligne['nom']; ?></div>
            <div class="aff-prenom"><?php echo $ligne['prenom']; ?></div>
            <div class="aff-email"><?php echo $ligne['email']; ?></div>
            <div class="aff-photo">
                <?php if(!empty($ligne['photo'])): ?>
                    <img src="<?php echo $ligne['photo']; ?>" width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                <?php endif; ?>
            </div>
            <div class="aff-actions">
                <!-- Modifier -->
                <a href="modifier_etudiant.php?id=<?php echo $ligne['id']; ?>">
                    <i class="fa-solid fa-pen-to-square" style="color: blue; font-size: 20px;"></i>
                </a>

                <!-- Supprimer -->
                <a href="supprimer_etudiant.php?id=<?php echo $ligne['id']; ?>"
                onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')">
                    <i class="fa-solid fa-trash" style="color: red; font-size: 20px;"></i>
                </a>
            </div>
        </section>
        <?php } ?>
<?php
    } else {
        echo "Aucun membre inscrit";
    }
?>
</body>
</html>
