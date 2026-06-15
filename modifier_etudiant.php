<link rel="stylesheet" href="global.css">
<link rel="stylesheet" href="modifier_etudiant.css">
<?php
    include 'connexion.php';
    $id = $_GET['id'];
    $sql = "SELECT * FROM etudiant WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $ligne = mysqli_fetch_assoc($result);
?>

<form action="update_etudiant.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $ligne['id']; ?>">
    <input type="text" name="nom" value="<?php echo $ligne['nom']; ?>">
    <input type="text" name="prenom" value="<?php echo $ligne['prenom']; ?>">
    <input type="email" name="email" value="<?php echo $ligne['email']; ?>">

    <!-- Afficher la photo actuelle -->
    <?php if(!empty($ligne['photo'])): ?>
        <img src="<?php echo $ligne['photo']; ?>" width="60" height="60">
    <?php endif; ?>

    <input type="file" name="photo">
    <button type="submit">Enregistrer</button>
</form>