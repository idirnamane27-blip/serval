<?php

$fichier = $argv[1] ?? 'build/couverture/apres.xml';

if (!is_file($fichier)) {
    exit(1);
}

$xml = simplexml_load_file($fichier);

$seuils = [
    'Serval\AcademicYear' => 95,
    'Serval\Calculator\ServiceCalculator' => 100,
    'Serval\Calculator\LegacyServiceCalculator' => 100,
    'Serval\Report\OfficialReportService' => 95,
    'Serval\Import\CsvLegacyImporter' => 90,
    'Serval\Import\ExcelServiceImporter' => 44
];

$echec = false;
$trouvees = [];

foreach ($xml->xpath('//class') as $classe) {
    $nom = (string) $classe['name'];

    if (!isset($seuils[$nom])) {
        continue;
    }

    $trouvees[$nom] = true;

    $total = (int) $classe->metrics['statements'];
    $couvertes = (int) $classe->metrics['coveredstatements'];

    $taux = $total > 0 ? 100 * $couvertes / $total : 0;

    $ok = $taux >= $seuils[$nom];

    printf(
        "%s : %.2f %% (seuil %d %%) %s\n",
        $nom,
        $taux,
        $seuils[$nom],
        $ok ? 'OK' : 'ECHEC'
    );

    if (!$ok) {
        $echec = true;
    }
}

foreach ($seuils as $nom => $seuil) {
    if (!isset($trouvees[$nom])) {
        echo "Classe absente : $nom\n";
        $echec = true;
    }
}

$metrics = $xml->project->metrics;

$global = 100 * (int) $metrics['coveredstatements']
    / max(1, (int) $metrics['statements']);

printf("Couverture globale : %.2f %% (seuil 65 %%)\n", $global);

if ($global < 65) {
    $echec = true;
}

exit($echec ? 1 : 0);