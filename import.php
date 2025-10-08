
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <pre>
    <?php
    if (isset(($_FILES['fichier']['tmp_name']))) {
               
        $MonTab = file(($_FILES['fichier']['tmp_name']));

        print_r($MonTab);

        $tabt = "";
        
        foreach ($MonTab as $line ) {

        $altab = explode(";",$line);

        $nom = $altab[0];
        
        $prenom = $altab[1];

        $email = $altab[2];

        $insee = $altab[3];

        $classe = $altab[4];

        $sexe = $altab[5];


        $tabt = "$tabt$nom,$prenom,$email,$insee,$classe,$sexe";

        
        
        }
        file_put_contents("data.csv",$tabt);
    }
    else{
    ?>

    <form action="import.php" method="post" enctype="multipart/form-data">

        <label for="fichier">Choissisez un fichier :</label>
        <input type="file" id="fichier" name="fichier" required><br><br>

    <!-- Envoyer -->
        <input type="submit" value="Envoyer" />

    </form>

</body>
</html>

<?php
    }
?>

</pre>