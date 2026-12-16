<?php
if(isset($liste))
 {
    echo "misy";

 }   

 else 
    {
        echo "tsss";
    }

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Coopérative Tracteur</title>
    <link rel="stylesheet" href="public/styles.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <ul class="menu">
                    <li><a href="index.html">Accueil</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1>Bienvenue sur notre plateforme de Tracteur</h1>
        <h2>Liste</h2>
        <table border = 1>
            <th>Jour</th>
            <th>Tracteur</th>
            <th>Chauffeur</th>
            <th>Hectares</th>
            <th>Recette</th>
            <th>Gasoil</th>
            <th>Benefice par Tracteur</th>
            <th>Benefice par jour</th>
            <?php $benefice = 0;
            foreach($liste as $listes){
                ?><tr>
                    <td><?php 
                   /* if(!isset($jour)){ echo $listes['jour']; }
                    if(isset($jour) && $jour != $listes['jour']){
                        echo $listes['jour'];
                        $benefice = 0;
                     }
                    */    
                     ?></td>
                    <td><?= $listes['id_tracteur'] ?></td>
                    <td><?= $listes['id_chauffeur'] ?></td>
                    <td><?= $listes['hectare'] ?></td>
                    <td><?= $listes['recette'] ?></td>
                    <td><?= $listes['gasoille'] ?></td>
                    <td><?=  $listes['recette']-$listes['gasoille'] ?></td>
                    <td><?=  $benefice ?></td>
                </tr>
                <?php
                /*$jour = $listes['jour'];
                $benefice += $listes['recette']-$listes['gasoil'];*/ 
            }
               ?>
                
        </table>

    <a href="/intervention">Intervention</a>        
    </main>
    <footer>
    </footer>
</body>
</html>