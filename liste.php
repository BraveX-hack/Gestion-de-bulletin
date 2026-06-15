<link rel="stylesheet" href="global.css">
<link rel="stylesheet" href="liste.css">
<?php include 'nav.html'; ?>
<?php
    include 'connexion.php';
    $sql = "SELECT * FROM etudiant";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) { 
?>
    <table>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Photo</th>
            <th>Modifier</th>

        </tr>
        <?php while($ligne = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $ligne['id']; ?></td>
            <td><?php echo $ligne['nom']; ?></td>
            <td><?php echo $ligne['prenom']; ?></td>
            <td><?php echo $ligne['email']; ?></td>
            <td>
                <?php if(!empty($ligne['photo'])): ?>
                    <img src="<?php echo $ligne['photo']; ?>" width="60" height="60" style="object-fit: cover; border-radius: 5px;">
                <?php endif; ?>
            </td>

           <td>
                <!-- Modifier -->
                <a href="modifier_etudiant.php?id=<?php echo $ligne['id']; ?>">
                    <i class="fa-solid fa-pen-to-square" style="color: blue; font-size: 20px;"></i>
                </a>

                <!-- Supprimer -->
                <a href="supprimer_etudiant.php?id=<?php echo $ligne['id']; ?>"
                onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?')">
                    <i class="fa-solid fa-trash" style="color: red; font-size: 20px;"></i>
                </a>
            </td> 
        </tr>
        <?php } ?>
    </table>
<?php
    } else {
        echo "Aucun étudiant inscrit";
    }
?>