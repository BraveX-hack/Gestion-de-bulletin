<?php
    include 'connexion.php';

    $id = $_GET['id'];

    $sql = "DELETE FROM etudiant WHERE id = $id";
    mysqli_query($conn, $sql);

    header('Location: liste.php');
    mysqli_close($conn);
?>