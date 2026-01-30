<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <a href="/">retour page d'accueil</a>
    <title>departements</title>
</head>
<body>

<h1> Les Régions, les départements et les communes de France</h1>

    <form action="/departements" method="get">
    <select name="region">
        <?php foreach($regions as $choix) { ?>
        <option value="<?php echo $choix["insee"] ?>"><?php echo $choix["nom"] ?> </option>
        <?php } ?>    
    </select>
    <input type="submit" name="envoi" value="OK">



    <table>
        <?php if ($departements == TRUE) {?>
        <h3>  
            <?php 
            $nom_region = mysqli_fetch_assoc($nomreg);
            echo $nom_region["nom"]
            ?> 
        
        </h3>
            <tr>
                <th>nom</th>
                <th>insee</th>
            </tr>
        <?php } ?>

        <?php foreach ($departements as $dep) { ?>
        <tr>
            <td><a href="/communes?id_dep=<?php echo $dep["insee"] ?>&region=<?php echo $_GET['region'] ?>"><?php echo $dep["nom"] ?></a></td>
            <td><?php echo $dep["insee"] ?></td>
        </tr>
        <?php } ?>
        </table>


    




    
    </form>

</body>
</html>