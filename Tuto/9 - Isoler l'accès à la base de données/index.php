<?php 
require_once'db.php';

$query_tous_livres = '
SELECT *,nom as cat_nom
from livres
INNER JOIN categories
ON livres.categorie_id = categories.id;
';

$stmt_tous_livres = $pdo -> query($query_tous_livres);

$tous_livres = $stmt_tous_livres -> fetchall();

// print_r($tous_livres);
require'index-template.php';