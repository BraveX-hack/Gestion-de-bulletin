<?php
    include 'connexion.php';

    $id_etudiant = $_POST['id'];

    // UE1 - EC1 (id_ec = 1)
    $sql = "INSERT INTO notes (valeur_cc, valeur_ct, id_ec, id_etudiant)
            VALUES ('$_POST[cc_ue1_ec1]', '$_POST[ct_ue1_ec1]', 1, '$id_etudiant')";
    mysqli_query($conn, $sql);

    // UE1 - EC2 (id_ec = 2)
    $sql = "INSERT INTO notes (valeur_cc, valeur_ct, id_ec, id_etudiant)
            VALUES ('$_POST[cc_ue1_ec2]', '$_POST[ct_ue1_ec2]', 2, '$id_etudiant')";
    mysqli_query($conn, $sql);

    // UE2 - EC1 (id_ec = 3)
    $sql = "INSERT INTO notes (valeur_cc, valeur_ct, id_ec, id_etudiant)
            VALUES ('$_POST[cc_ue2_ec1]', '$_POST[ct_ue2_ec1]', 3, '$id_etudiant')";
    mysqli_query($conn, $sql);

    // UE2 - EC2 (id_ec = 4)
    $sql = "INSERT INTO notes (valeur_cc, valeur_ct, id_ec, id_etudiant)
            VALUES ('$_POST[cc_ue2_ec2]', '$_POST[ct_ue2_ec2]', 4, '$id_etudiant')";
    mysqli_query($conn, $sql);

    // UE3 - EC1 (id_ec = 5)
    $sql = "INSERT INTO notes (valeur_cc, valeur_ct, id_ec, id_etudiant)
            VALUES ('$_POST[cc_ue3_ec1]', '$_POST[ct_ue3_ec1]', 5, '$id_etudiant')";
    mysqli_query($conn, $sql);

    // UE3 - EC2 (id_ec = 6)
    $sql = "INSERT INTO notes (valeur_cc, valeur_ct, id_ec, id_etudiant)
            VALUES ('$_POST[cc_ue3_ec2]', '$_POST[ct_ue3_ec2]', 6, '$id_etudiant')";
    mysqli_query($conn, $sql);

    // UE4 - EC1 (id_ec = 7)
    $sql = "INSERT INTO notes (valeur_cc, valeur_ct, id_ec, id_etudiant)
            VALUES ('$_POST[cc_ue4_ec1]', '$_POST[ct_ue4_ec1]', 7, '$id_etudiant')";
    mysqli_query($conn, $sql);

    // UE4 - EC2 (id_ec = 8)
    $sql = "INSERT INTO notes (valeur_cc, valeur_ct, id_ec, id_etudiant)
            VALUES ('$_POST[cc_ue4_ec2]', '$_POST[ct_ue4_ec2]', 8, '$id_etudiant')";
    mysqli_query($conn, $sql);

    header('Location: saisie_note.php');
    mysqli_close($conn);
?>