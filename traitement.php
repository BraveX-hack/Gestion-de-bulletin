<?php
    include 'connexion.php';
    if($conn){
        // Récupérer les données de votre formulaire étudiant - CORRIGÉ
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $dateNaissance = $_POST['date_naissance'];  
    $telephone = $_POST['telephone'];         
    $email = $_POST['email'];
    $photo = 'uploads/' . $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], $photo);

    $req = sprintf(
        "INSERT INTO etudiant VALUES (NULL, '%s', '%s', '%s', '%s', '%s', '%s')",
        $nom,
        $prenom,
        $dateNaissance,
        $telephone,
        $email,
        $photo,
    );
     // Exécution de la requête
    $result = mysqli_query($conn, $req);
    // Redirection
    header('Location: accueil.php');
    exit();

}else{
    die("Erreur de connexion");
}
?>