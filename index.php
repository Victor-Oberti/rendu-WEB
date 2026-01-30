<?php


declare(strict_types=1);

require_once 'flight/Flight.php';
// require 'flight/autoload.php';

$link = mysqli_connect('u2.ensg.eu', 'geo', '', 'geobase');
mysqli_set_charset($link, "utf8");


// stocker une variable globale
Flight::set('geobase', $link);
// récupérer la variable
Flight::get('geobase');

Flight::route('/departements', function(){
    $departements = [];
    $nomreg = [];
    if (isset($_GET['region'])) {
        $depreg = 'SELECT nom, insee FROM departements WHERE region_insee = ' . $_GET['region'];
        $departements = mysqli_query(Flight::get('geobase'), $depreg);
        $requete_nom = 'SELECT nom FROM regions WHERE insee = ' . $_GET['region'];
        $nomreg = mysqli_query(Flight::get('geobase'), $requete_nom);
        };


    $regions = mysqli_query(Flight::get('geobase'),"SELECT nom, insee FROM regions ORDER BY nom");    
    Flight::render('departements', ['regions' => $regions , 'nomreg' => $nomreg, 'departements' => $departements]);
});


Flight::route('/communes', function(){
    $query = 'SELECT nom, insee FROM communes WHERE departement_insee = ' . $_GET['id_dep'];
    $communes = mysqli_query(Flight::get('geobase'), $query);

    $requete = 'SELECT nom FROM departements WHERE insee = ' . $_GET['id_dep'] ;
    $nomdep = mysqli_query(Flight::get('geobase'), $requete);

    Flight::render('communes', ['communes' => $communes, 'nomdep' => $nomdep]);
});

Flight::route('/regions', function(){
    $regions = mysqli_query(Flight::get('geobase'),"SELECT nom, insee FROM regions");
    Flight::render('regions', ['regions' => $regions]);
});

Flight::route('/', function () {
    Flight::render('accueil');
});


Flight::route('/today', function () {
    $moisFr = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $moisEnCours = $moisFr[date('m')-1];    
    $dateJour = date('d') . ' '. $moisEnCours . ' ' . date('Y');

    $joursFr = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche']; 
    $joursAujourdhui = $joursFr[date('N') - 1];

    Flight::render('today', [
        'dateJour' => $dateJour,
        'joursFr' => $joursFr,
        'joursEnCours'=> $joursAujourdhui]);
});

Flight::route('GET /login', function(){
    $user = null;
    Flight::render('login', ['user' => $user]);

});

Flight::route('POST /login', function(){
    $user = $_POST['user'];
    Flight::render('login', ['user' => $user]);

});

Flight::route('/logout', function(){
   $_SESSION = [];
   flight::redirect('/login');
});


Flight::start();
