<?php

$trajets = [
    [
        "id" => 1,
        "villeDepart" => "Dakar",
        "villeArrive" => "Saint Louis",
        "date" => "10/12/2026",
        "heure" => "09:00",
        "idVoiture" => 1,
    ]
];


function ajouterTrajet($trajet){
    global $trajets;
    $trajet['id'] = count($trajets) + 1;
    $trajets[] = $trajet;
    return true;
}

function listerMesTrajets(){
    global $trajets;
    return $trajets;
}


function rechercherTrajetParId($id){
    global $trajets;
    foreach ($trajets as $trajet) {
        if ($trajet['id'] == $id) {
            return $trajet;
        }
    }
    return null;
}

function countTrajet(){
    global $trajets;
    return count($trajets);
}
