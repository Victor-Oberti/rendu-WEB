<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>communes</title>
    
</head>
<body>

<a href="/departements?region=<?php echo $_GET['region'] ?>">retour à la région</a>

 <h3>  Les communes de 
            <?php 
            $nom_departement = mysqli_fetch_assoc($nomdep);
            echo $nom_departement["nom"]
            ?> 
        
        </h3>


<ul>
    <?php foreach ($communes as $resultat) { ?>
        <li>
            <?php echo $resultat["nom"] ?>
</li>

    <?php } ?>
</ul>
</body>
</html>