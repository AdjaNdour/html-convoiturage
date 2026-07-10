<?php

$voitures = [
    [
        "id" => 1,
        "marque" => "Toyota",
        "modele" => "Corolla",
        "couleur" => "Gris",
        "immatriculation" => "DK-2024-AB",
        "places" => 4,
        "status" => "disponible"
    ]
];


function ajouterVoiture($voiture){
    global $voitures;
    $voiture['id'] = count($voitures) + 1;
    $voitures[] = $voiture;
    return true;
}

function listerVoitures(){
    global $voitures;
    return $voitures;
}


function rechercherVoitureParId($id){
    global $voitures;
    foreach ($voitures as $voiture) {
        if ($voiture['id'] == $id) {
            return $voiture;
        }
    }

    return null;
}

function countVoiture(){
    global $voitures;
    return count($voitures);
}
