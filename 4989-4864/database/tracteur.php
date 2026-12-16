<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/tracteur.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('DROP TABLE IF EXISTS chauffeur');
$pdo->exec('CREATE TABLE chauffeur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_tracteur INTEGER,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL
)');



$pdo->exec('DROP TABLE IF EXISTS tracteur');
$pdo->exec('CREATE TABLE tracteur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    numero INTEGER
)');



$st = $pdo->prepare('INSERT INTO chauffeur (id,id_tracteur , nom , prenom ) VALUES (?,?,?,?)');
foreach ([
    [12, 50000 ,'Andry', 'andryNekena'],
    [1, 52000 ,'Daniel', 'Dani'],
    [2, 4600 ,'Gule', 'Paul']
] as $row) { $st->execute($row); }
echo "Base créée : database/chauffeur.sqlite\n";

$st = $pdo->prepare('INSERT INTO tracteur(numero) VALUES (?)');
foreach ([
    ['0344'],
    ['0341'],
    ['0345']
] as $row) { $st->execute($row); }
echo "Base créée : database/tracteur.sqlite\n";



$pdo->exec('DROP TABLE IF EXISTS intervention');
$pdo->exec('CREATE TABLE intervention (
    id_chauffeur INTEGER,
    id_tracteur INTEGER,
    parcelle TEXT NOT NULL,
    hectare INTEGER,
    date_debut DATE,
    date_fin DATE,
    recette INTEGER,
    gasoille INTEGER
)');
$st = $pdo->prepare('INSERT INTO intervention (id_chauffeur, id_tracteur, parcelle , hectare , date_debut , date_fin , recette , gasoille) VALUES (?,?,?,?,?,?,?,?)');
foreach ([
    ['1', '12', 'besarety' , 60 , '2026-12-20', '2026-12-27' , 677777 , 40000],
    ['2', '1', 'andoharanofotsy' , 6 , '2026-11-20', '2026-12-27' , 678777 , 48000],
    ['3', '2', 'analakely' , 65 , '2026-09-20', '2026-12-27' , 677977 , 40000],
    ['3', '12', 'malaza' , 30 , '2026-16-20', '2026-12-27' , 677577 ,740000],
    ['2', '2', 'ambatolampy' , 20 , '2026-08-20', '2026-12-27' , 678777 , 48000],
    ['1', '12', 'analamahintsy' , 60 , '2026-12-20', '2026-12-27' , 677777 , 40000],
    ['2', '1', 'betongolo' , 70, '2026-11-30', '2026-12-27' , 67779 , 9000],
    ['3', '2', 'tanjombato' , 65 , '2026-09-20', '2026-12-27' , 67977 , 90000],
    ['3', '12', 'fasika' , 20 , '2026-07-20', '2026-12-27' , 977577 ,740000],
    ['2', '2', 'by pass' , 30 , '2026-08-20', '2026-12-27' , 978777 , 78000]
] as $row) { $st->execute($row); }

echo "Base créée : database/intevention.sqlite\n";