<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php
// Tableau associatif contenant les 6 serveurs (slide 64)
$serveurs = array(
    "api-01" => array("cpu" => 45, "ram" => 60, "status" => "1"),
    "api-02" => array("cpu" => 92, "ram" => 78, "status" => "1"),
    "db-prod" => array("cpu" => 70, "ram" => 95, "status" => "1"),
    "web-01" => array("cpu" => 30, "ram" => 40, "status" => "1"),
    "web-02" => array("cpu" => 55, "ram" => 65, "status" => "0"),
    "cache-01" => array("cpu" => 88, "ram" => 92, "status" => "1")
);
$total_online_servers = 0;
$somme_scores = 0;
$best_score = -1;
$best_serv = "";
?>
<table id="table1" border="1">
    <tr>
        <th>Serveur</th>
        <th>CPU%</th>
        <th>RAM%</th>
        <th>Status</th>
        <th>Score</th>
        <th>État</th>
    </tr>
    <?php //boucle  foreach slide 69
    foreach ($serveurs as $nom => $infos) {

        $cpu = $infos["cpu"];//variable slide 65
        $ram = $infos["ram"];
        $status = $infos["status"];

        // Calcul du score demandé dans le TP
        $score = 100 - ($cpu + $ram) / 2;

        // Vérification de l'état du serveur if else (slide 67)
        if ($status == "0") {
            $couleur = "rgb(200,200,200)";
            $etat = "ATTENTION";
        }
        elseif ($cpu > 85 || $ram > 90) {
            $couleur = "rgb(255,180,180)";
            $etat = "CRITIQUE";
        }
        elseif ($score >= 50) {
            $couleur = "rgb(180,255,180)";
            $etat = "OK";
        }
        else {
            $couleur = "rgb(255,220,150)";
            $etat = "ATTENTION";
        }

        // Calcul du nombre de serveurs online /if else (slide 67)
        if ($status == "1") {
            $total_online_servers++;
        }

        // Calcul de la somme des scores/ operateurs slide 66
        $somme_scores += $score;

        // Recherche du meilleur serveur/ if else (slide 67)
        if ($score > $best_score) {
            $best_score = $score;
            $best_serv = $nom;
        }
    ?>
    <tr class="row" style="background-color: <?php echo $couleur; ?>"> <!-- echo slide 61 -->

        <td class="serveur"><?php echo $nom; ?></td>
        <td class="cpu"><?php echo $cpu; ?></td>
        <td class="ram"><?php echo $ram; ?></td>
        <td class="status">
            <?php
            if ($status == "1") {
                echo "online";
            }
            else {
                echo "offline";
            }
            ?>
        </td>
        <td class="score"><?php echo $score; ?></td>
        <td class="etat"><?php echo $etat; ?></td>
    </tr>

    <?php
    }
    ?>

</table>

<?php
// Calcul du score moyen
$moy_scores = $somme_scores / count($serveurs);
?>
<h3>Résumé</h3>

<p>Serveurs online:
    <span id="total_online_servers">
        <?php echo $total_online_servers; ?>
    </span>
</p>

<p>Score moyen:
    <span id="moy_scores">
        <?php echo $moy_scores; ?>
    </span>
</p>

<p>Meilleur serveur:
    <span id="best_serv">
        <?php echo $best_serv . " (" . $best_score . ")"; ?>
    </span>
</p>

</body>
</html>