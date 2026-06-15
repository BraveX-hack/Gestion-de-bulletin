<form action="traitement_note.php" method="POST">
<input type="hidden" name="id" value="<?php echo $ligne['id']; ?>">
<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
    <tr style="background-color: #c0c0c0;">
        <th>UE</th>
        <th>EC</th>
        <th>Contrôle Continu (CC)</th>
        <th>Contrôle Terminal (CT)</th>
        <th>Moyenne EC</th>
        <th>Moyenne UE</th>
    </tr>

    <!-- UE1 -->
    <tr>
        <td rowspan="2">UE1</td>
        <td>EC1</td>
        <td><input type="number" name="cc_ue1_ec1" min="0" max="20"></td>
        <td><input type="number" name="ct_ue1_ec1" min="0" max="20"></td>
        <td></td>
        <td rowspan="2"></td>
    </tr>
    <tr>
        <td>EC2</td>
        <td><input type="number" name="cc_ue1_ec2" min="0" max="20"></td>
        <td><input type="number" name="ct_ue1_ec2" min="0" max="20"></td>
        <td></td>
    </tr>

    <!-- UE2 -->
    <tr>
        <td rowspan="2">UE2</td>
        <td>EC1</td>
        <td><input type="number" name="cc_ue2_ec1" min="0" max="20"></td>
        <td><input type="number" name="ct_ue2_ec1" min="0" max="20"></td>
        <td></td>
        <td rowspan="2"></td>
    </tr>
    <tr>
        <td>EC2</td>
        <td><input type="number" name="cc_ue2_ec2" min="0" max="20"></td>
        <td><input type="number" name="ct_ue2_ec2" min="0" max="20"></td>
        <td></td>
    </tr>

    <!-- UE3 -->
    <tr>
        <td rowspan="2">UE3</td>
        <td>EC1</td>
        <td><input type="number" name="cc_ue3_ec1" min="0" max="20"></td>
        <td><input type="number" name="ct_ue3_ec1" min="0" max="20"></td>
        <td></td>
        <td rowspan="2"></td>
    </tr>
    <tr>
        <td>EC2</td>
        <td><input type="number" name="cc_ue3_ec2" min="0" max="20"></td>
        <td><input type="number" name="ct_ue3_ec2" min="0" max="20"></td>
        <td></td>
    </tr>

    <!-- UE4 -->
    <tr>
        <td rowspan="2">UE4</td>
        <td>EC1</td>
        <td><input type="number" name="cc_ue4_ec1" min="0" max="20"></td>
        <td><input type="number" name="ct_ue4_ec1" min="0" max="20"></td>
        <td></td>
        <td rowspan="2"></td>
    </tr>
    <tr>
        <td>EC2</td>
        <td><input type="number" name="cc_ue4_ec2" min="0" max="20"></td>
        <td><input type="number" name="ct_ue4_ec2" min="0" max="20"></td>
        <td></td>
    </tr>

    <!-- Moyenne générale -->
    <tr>
        <td colspan="5"><strong>Moyenne de l'étudiant</strong></td>
        <td></td>
    </tr>
</table>
<button type="submit">Enregistrer les notes</button>
</form>