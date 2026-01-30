<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <a href="/">retour page d'accueil</a>
    <title>Document</title>
</head>
<body>


<?php
if ($user == null) { ?>
    <form method="post" action="/login">
    <div>
        <label>Username: <input type="text" name="user"></label>
    </div>
    <div>
        <label>Password: <input type="password" name="pass"></label>
    </div>
    <div>
        <button>Envoyer</button>
    </div>
    </form>
<?php } else { ?>
    <p>connecté</p>
    <a href="/logout">se deconnecter</a>
<?php } ?>
    

    

    
</body>
</html>
