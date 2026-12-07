<?php
// Tableau associatif de 6 serveurs : clé = nom, valeur = tableau cpu/ram/status (slide 58 : tableaux associatifs et tableaux imbriqués)
$serveurs = [
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"],
];

// Score = 100 - (cpu+ram)/2 (slide 71 : fonctions et opérateurs arithmétiques)
function calculerScore($cpu, $ram) {
    return 100 - ($cpu + $ram) / 2;
}

// Critique si cpu > 85 OU ram > 90 (slide 71 : opérateurs logiques)
function estCritique($cpu, $ram) {
    return $cpu > 85 || $ram > 90;
}

// Variables utilisées pour le résumé (slide 60: variables)
$totalOnline   = 0;
$sommeScores   = 0;
$meilleurNom   = "";
$meilleurScore = -1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Monitoring de serveurs</title>
</head>
<body>

<table id="table1" border="1">
    <tr>
        <th>Serveur</th>
        <th>CPU%</th>
        <th>RAM%</th>
        <th>Status</th>
        <th>Score</th>
        <th>État</th>
    </tr>

    <?php
    // Boucle sur tous les serveurs (slide 69 : boucle foreach)
    foreach ($serveurs as $nom => $infos) {
        $cpu    = $infos["cpu"];
        $ram    = $infos["ram"];
        $online = ($infos["status"] == "1");
        $score  = calculerScore($cpu, $ram);

        // Texte de la colonne État (slide 67 : if / elseif / else)
        if (estCritique($cpu, $ram)) {
            $etat = "CRITIQUE";
        } elseif ($score >= 50) {
            $etat = "OK";
        } else {
            $etat = "ATTENTION";
        }

        // Couleur de la ligne : offline en premier, car il est prioritaire (slide 67: conditions)
        if (!$online) {
            $couleur = "rgb(200,200,200)";   // gris
        } elseif (estCritique($cpu, $ram)) {
            $couleur = "rgb(255,180,180)";   // rouge
        } elseif ($score >= 50) {
            $couleur = "rgb(180,255,180)";   // vert
        } else {
            $couleur = "rgb(255,220,150)";   // orange
        }

        // Cumul des données pour le résumé
        if ($online) {
            $totalOnline++;
        }
        $sommeScores += $score;
        if ($score > $meilleurScore) {
            $meilleurScore = $score;
            $meilleurNom   = $nom;
        }
        ?>
        <!-- CSS inline comme demandé dans l'énoncé -->
        <tr class="row" style="background-color: <?= $couleur ?>;">
            <td class="serveur"><?= $nom ?></td>
            <td class="cpu"><?= $cpu ?></td>
            <td class="ram"><?= $ram ?></td>
            <td class="status"><?= $online ? "online" : "offline" ?></td>
            <td class="score"><?= $score ?></td>
            <td class="etat"><?= $etat ?></td>
        </tr>
    <?php } ?>
</table>

<?php
// Moyenne des scores sur tous les serveurs (slide 65 : fonction count)
$moyenne = $sommeScores / count($serveurs);
?>

<h3>Résumé</h3>
<p>Serveurs online: <span id="total_online_servers"><?= $totalOnline ?></span></p>
<p>Score moyen: <span id="moy_scores"><?= $moyenne ?></span></p>
<p>Meilleur serveur: <span id="best_serv"><?= $meilleurNom ?> (<?= $meilleurScore ?>)</span></p>

</body>
</html>