<?php
    include 'connexion.php';

    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];

    // Si une nouvelle photo est uploadée
    if(!empty($_FILES['photo']['name'])) {
        $photo = 'uploads/' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);

        $sql = "UPDATE etudiant SET nom='$nom', prenom='$prenom', email='$email', photo='$photo' WHERE id=$id";
    } else {
        // Garder l'ancienne photo
        $sql = "UPDATE etudiant SET nom='$nom', prenom='$prenom', email='$email' WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    header('Location: liste.php');
    mysqli_close($conn);
?>