<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliotheque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section>

        <?php foreach ($tous_livres as $livre) : ?>

        <div class="carte">
            <h3>Titre: <?= $livre ['titre'] ?></h3>
            <p>auteur: <?= $livre ['auteur'] ?></p>
            <p>annee de publication: <?= $livre ['annee_publication'] ?></p>
            <p class="
            <?= $livre ['disponible'] ===1? "vert": "rouge" ?>
            ">disponible: <?= $livre ['disponible'] ===1? "dispo": "indispo" ?></p>
            <p>categorie: <?= $livre ['cat_nom'] ?></p>
            <p>prix: <?= $livre ['prix'] ?> DHs</p>
        </div>
        
        <?php endforeach ; ?>

    </section>
</body>
</html>