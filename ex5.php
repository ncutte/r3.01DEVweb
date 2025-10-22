<?php

class Coureur{
    private $dossard ;
    private $nom;
    

    function __construct($dossard, $nom = '',) {
        $this->dossard = intval($dossard);
        $this->nom = $nom;
        
    }
    function __get($nom_att) {
        if ($nom_att === 'nom') {
        return $this->nom;
        } else if ($nom_att === 'dossard') {
        return $this->dossard;
        } 
    }

    // TODO faire des getter en PHP
    

}

class Equipe{
    private $nom;
    private $numerodequipe;
    private $coureurs ;


 
    function __construct($nom,$numerodequipe){
        $this->nom = $nom;
        $this->numerodequipe = $numerodequipe;
        $this->coureurs = [];

    }
    function __get($nom_att) {
        if ($nom_att === 'nuEquipe') {
        return $this->numerodequipe;
        } else if ($nom_att === 'nomEquipe') {
        return $this->nomEquipe;
        } 
    }

    // TODO faire des getter en PHP


    function remplirListeCoureur($dir = 'TDF_2023'){
        $nomFichier = str_replace("","_",trim($this->nom));
        $lignes = file("TDF_2023/",$nomFichier);
        // TODO : parcourir les lignes
        // TODO : séparer avec explode
        // TODO : créer un coureur
        // TODO : ajouter le coureur à la liste des coureurs de l'équipe
        //$this -> coureur = $ficEquipe;
    }

}
$lignes = file('TDF_2023/EQUIPES_TDF_2023');


$tableau_equipe = [];

$compteur = 0;
foreach ($lignes as $valeur) {
    $compteur ++;
    $tmpEquipe = new Equipe($valeur, $compteur);
    $tmpEquipe->remplirListeCoureur();
    $tableau_equipe[] = $tmpEquipe;
}
echo "<pre>";
print_r($tableau_equipe);
echo "</pre>";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>