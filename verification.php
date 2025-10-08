<?php


if (strlen(($nom) > 40)) {
    return false;
}

if (!preg_match("/^[A-Za-z' -]+$/",$nom)) {
    return false ;
}

if (substr_count($nom,'--') > 1) {
    return false;
}

$nom_converti = strtoupper($nom);
$sexe_converti = preg_match("/^[HF]+$/",$sexe);
$classe_converti = preg_match("/^[1-6T]+$/",$classe);

    if (preg_match("#^[a-zA-Z0-9._-]+@[a-zA-Z0-9._-]{2,}\.[a-zA-Z]{2,4}$#", $_POST['email'])){ 


    }
?>  