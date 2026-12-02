<?php
//balise php slide 58
//  cours tableaux slide  associatif (slide 64)
$etudiantsNote = array(
    "JOHN" => 9,
    "BOB" => 15.5,
    "RAYANE" => 7,
    "ROSIE" => 13
);
// Cours fonction  slide 71
function estAdmissible($note)
{
    if ($note >= 10) {//operateur slide 66 et if else slide 67
        return true;
    } else {
        return false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!--  tableau HTML -->
    <table id="table1" border="1">
        <tr class="row">
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php // boucle foreach slide 69
        foreach ($etudiantsNote as $nom => $note) {
            // if else slide 67
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";//variable slide 65
            } else {
                $couleur = "rgb(251,173,173)";
            }
            ?>
            <tr class="row">
               <td class="etud"><?php echo $nom; ?></td>   <!-- echo slide 49 -->
                <td class="note" style="background-color: <?php echo $couleur; ?>">
                    <?php echo $note; ?>
                </td>
            </tr>
            <?php
        }?>
    </table>

</body>