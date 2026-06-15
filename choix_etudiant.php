<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="choix_etudiant.css">
</head>
<body>
<?php include 'nav.html'; ?>
<?php
    include 'connexion.php';
    $sql = "SELECT * FROM etudiant";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
?>
<!-- ✅ Formulaire qui entoure le tableau -->
<form action="qr_code.php" method="POST">
    <table>
        <tr>
            <th>Sélection</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
        <?php while($ligne = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><input type="checkbox" name="select_etudiant[]" value="<?php echo (int)$ligne['id']; ?>"></td>
            <td><?php echo htmlspecialchars($ligne['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($ligne['prenom'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
                <?php if(!empty($ligne['photo'])): ?>
                    <img src="<?php echo htmlspecialchars($ligne['photo'], ENT_QUOTES, 'UTF-8'); ?>"
                         width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                <?php endif; ?>
            </td>
            <td>
                <!-- Modifier -->
                <a href="modifier_etudiant.php?id=<?php echo (int)$ligne['id']; ?>">
                    <i class="fa-solid fa-pen-to-square" style="color: blue; font-size: 20px;"></i>
                </a>

                <!-- Supprimer -->
                <a href="supprimer_etudiant.php?id=<?php echo (int)$ligne['id']; ?>"
                   onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')">
                    <i class="fa-solid fa-trash" style="color: red; font-size: 20px;"></i>
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
    <!-- ✅ Bouton lié au formulaire principal -->
    <button type="submit" class="btn-liste">Valider</button>
</form>
<?php
    } else {
        echo "Aucun étudiant inscrit";
    }
?>
</body>
</html>