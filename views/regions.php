<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>regions</title>
</head>
<body>
    

    <table>
        <tr>
            <th>nom</th>
            <th>insee</th>
        </tr>
    <?php foreach ($regions as $result) { ?>
    <tr>
        <td><?php echo $result["nom"] ?></td>
        <td><?php echo $result["insee"] ?></td>
    </tr>
    <?php } ?>
    </table>

</body>
</html>