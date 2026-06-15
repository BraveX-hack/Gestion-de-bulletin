<?php
include 'connexion.php';
require 'phpqrcode/qrlib.php';

if (empty($_POST['select_etudiant'])) {
    die("Aucun étudiant sélectionné.");
}

$ids = $_POST['select_etudiant'];
$etudiants = [];

foreach ($ids as $id) {
    $id = (int) $id; // ✅ Sécurisation
    $stmt = mysqli_prepare($conn, "SELECT id, nom, prenom, email FROM etudiant WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $ligne = mysqli_fetch_assoc($result);

    if ($ligne) {
        $dossier = 'qrcodes/';
        if (!file_exists($dossier)) mkdir($dossier, 0755, true);

        $fichier = $dossier . 'qr_' . $ligne['id'] . '.png';
        $contenu = "ID: " . $ligne['id'] . "\nNom: " . $ligne['nom'] .
                   "\nPrénom: " . $ligne['prenom'] . "\nEmail: " . $ligne['email'];

        QRcode::png($contenu, $fichier, QR_ECLEVEL_L, 5);
        $ligne['qr'] = $fichier;
        $etudiants[] = $ligne;
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>QR Codes générés</title>
    <link rel="stylesheet" href="global.css">
    <link rel="stylesheet" href="qr_code.css">
</head>
<body>
<h2>QR Codes des étudiants sélectionnés</h2>

<?php if (empty($etudiants)): ?>
    <p>Aucun étudiant trouvé.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>QR Code</th>
        </tr>
        <?php foreach ($etudiants as $e): ?>
        <tr>
            <td><?php echo htmlspecialchars($e['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($e['prenom'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($e['email'], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><img src="<?php echo htmlspecialchars($e['qr'], ENT_QUOTES, 'UTF-8'); ?>"
                     width="120" height="120" alt="QR Code"></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
</body>
</html>