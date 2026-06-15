<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin Scolaire</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="bulletin.css">
 
</head>
<body>

<?php include 'nav.html'; ?>

<?php
    include 'connexion.php';

    $id = (int) $_GET['id'];

    // Récupérer l'étudiant
    $sql = "SELECT * FROM etudiant WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $etudiant = mysqli_fetch_assoc($result);

    // Récupérer les notes
    $sql_notes = "SELECT * FROM notes WHERE id_etudiant = $id ORDER BY id_ec ASC";
    $result_notes = mysqli_query($conn, $sql_notes);
    $notes = [];
    while ($n = mysqli_fetch_assoc($result_notes)) {
        $notes[] = $n;
    }

    mysqli_close($conn);
?>

<div class="bulletin">

    <!-- EN-TÊTE -->
    <div class="header">
        <!-- Photo -->
        <div>
            <?php if (!empty($etudiant['photo'])): ?>
                <img class="photo" src="<?php echo htmlspecialchars($etudiant['photo'], ENT_QUOTES, 'UTF-8'); ?>" alt="Photo">
            <?php endif; ?>
        </div>

        <!-- Infos étudiant -->
        <div class="etudiant-info">
            <h2>Bulletin Scolaire</h2>
            <p><strong>Matricule :</strong> B-2026-<?php echo $etudiant['id']; ?></p>
            <p><strong>Nom :</strong> <?php echo htmlspecialchars($etudiant['nom'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Prénom :</strong> <?php echo htmlspecialchars($etudiant['prenom'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Email :</strong> <?php echo htmlspecialchars($etudiant['email'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>

        <!-- QR Code -->
        <div>
            <img class="qr" src="qrcodes/qr_<?php echo $etudiant['id']; ?>.png" alt="QR Code">
        </div>
    </div>

    <!-- TABLEAU DES NOTES -->
    <table id="tableau-notes">
        <tr>
            <th>UE</th>
            <th>EC</th>
            <th>Contrôle Continu (CC)</th>
            <th>Contrôle Terminal (CT)</th>
            <th>Moyenne EC</th>
            <th>Moyenne UE</th>
        </tr>

        <?php
        // Structure UE/EC
        $ues = [
            'UE1' => ['EC1', 'EC2'],
            'UE2' => ['EC1', 'EC2'],
            'UE3' => ['EC1', 'EC2'],
            'UE4' => ['EC1', 'EC2'],
        ];
        $i = 0;
        foreach ($ues as $ue => $ecs) {
            $nb_ec = count($ecs);
            $first = true;
            foreach ($ecs as $ec) {
                $note = isset($notes[$i]) ? $notes[$i] : ['valeur_cc' => '', 'valeur_ct' => ''];
                $cc = htmlspecialchars($note['valeur_cc'], ENT_QUOTES, 'UTF-8');
                $ct = htmlspecialchars($note['valeur_ct'], ENT_QUOTES, 'UTF-8');
                echo "<tr>";
                if ($first) {
                    echo "<td rowspan='$nb_ec' class='ue-cell' data-ue='$ue'>$ue</td>";
                    $first = false;
                }
                echo "<td>$ec</td>";
                echo "<td class='cc' data-ue='$ue'>$cc</td>";
                echo "<td class='ct' data-ue='$ue'>$ct</td>";
                echo "<td class='moy-ec'></td>";
                if ($ec === 'EC1') {
                    echo "<td rowspan='$nb_ec' class='moy-ue' id='moy-$ue'></td>";
                }
                echo "</tr>";
                $i++;
            }
        }
        ?>

        <!-- Moyenne générale -->
        <tr class="moyenne-generale">
            <td colspan="5"><strong>Moyenne Générale</strong></td>
            <td id="moy-generale"></td>
        </tr>
    </table>

    <button class="btn-print" onclick="window.print()">🖨️ Imprimer le bulletin</button>
</div>

<script>
    // Calcul des moyennes EC, UE et générale en JavaScript
    document.addEventListener('DOMContentLoaded', function () {

        const ues = ['UE1', 'UE2', 'UE3', 'UE4'];
        let somme_ues = 0;
        let nb_ues = 0;

        ues.forEach(function (ue) {
            // Récupérer les CC et CT de chaque EC de cette UE
            const ccs = document.querySelectorAll(`.cc[data-ue="${ue}"]`);
            const cts = document.querySelectorAll(`.ct[data-ue="${ue}"]`);
            const moy_ec_cells = document.querySelectorAll(`.moy-ec`);

            let somme_ec = 0;
            let nb_ec = 0;
            let index_ec = 0;

            // Trouver l'index de départ des cellules moy-ec pour cette UE
            const all_rows = document.querySelectorAll(`#tableau-notes tr`);
            let ec_index_global = 0;

            ccs.forEach(function (cc_cell, idx) {
                const cc = parseFloat(cc_cell.textContent);
                const ct = parseFloat(cts[idx].textContent);

                if (!isNaN(cc) && !isNaN(ct)) {
                    const moy = (cc + ct) / 2;
                    somme_ec += moy;
                    nb_ec++;
                }
            });

            // Remplir les moyennes EC dans les bonnes cellules
            ccs.forEach(function (cc_cell, idx) {
                const cc = parseFloat(cc_cell.textContent);
                const ct = parseFloat(cts[idx].textContent);
                // Trouver la cellule moy-ec dans la même ligne
                const row = cc_cell.parentElement;
                const moy_ec_cell = row.querySelector('.moy-ec');
                if (moy_ec_cell && !isNaN(cc) && !isNaN(ct)) {
                    moy_ec_cell.textContent = ((cc + ct) / 2).toFixed(2);
                }
            });

            // Calculer et afficher la moyenne UE
            if (nb_ec > 0) {
                const moy_ue = somme_ec / nb_ec;
                document.getElementById('moy-' + ue).textContent = moy_ue.toFixed(2);
                somme_ues += moy_ue;
                nb_ues++;
            }
        });

        // Calculer et afficher la moyenne générale
        if (nb_ues > 0) {
            document.getElementById('moy-generale').textContent = (somme_ues / nb_ues).toFixed(2);
        }
    });
</script>

</body>
</html>