<?php

require __DIR__ . '/../../vendor/autoload.php';

use Serval\Database;
use Serval\Repository\TeacherRepository;

if (!getenv('SERVAL_DB')) {
    exit("SERVAL_DB obligatoire\n");
}

$repository = new TeacherRepository(Database::get());

$fichier = fopen(
    __DIR__ . '/../../archives/csv/enseignants_rh.csv',
    'r'
);

fgetcsv($fichier, 0, ';');

$nombre = 0;

while (($ligne = fgetcsv($fichier, 0, ';')) !== false) {
    $repository->save([
        'id' => $ligne[0],
        'nom' => $ligne[1],
        'prenom' => $ligne[2],
        'statut' => $ligne[3],
        'service_du' => $ligne[4],
        'email' => $ligne[5]
    ]);

    $nombre++;
}

fclose($fichier);

echo "$nombre enseignants importés\n";