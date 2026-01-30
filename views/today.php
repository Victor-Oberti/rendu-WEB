<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>today</title>
    <a href="/">retour page d'accueil</a>
    <link rel="stylesheet" href="assets/pagephp.css">
</head>
<body>
    <p> 
    <?php $moisFr = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $moisEnCours = $moisFr[date('m')-1];
    echo date('d') . ' '. $moisEnCours . ' ' . date('Y'); ?>
</p>


<?php $joursFr = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche']; 
        $joursAujourdhui = $joursFr[date('N') - 1] ?>

<table>
    <tr>
        <?php 
        foreach ($joursFr as $jours) {
            if ($jours == $joursAujourdhui) { ?>
                <td class= "today"><?= $jours ?></td>
            <?php
            } else { ?>
                <td><?= $jours ?></td>
            <?php }
        } ?>
        
    </tr>
</table>

</body>
</html>