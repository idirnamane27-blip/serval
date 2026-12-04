<?php
// Diagnostic en lecture de la base fournie, calculs effectués sur une copie temporaire.
// Usage : php7.4 livrables/preuves/05_diagnostic.php
require __DIR__ . '/../../vendor/autoload.php';
use Serval\Report\ReportService;
use Serval\Report\OfficialReportService;
use Serval\Repository\ServiceRepository;
use Serval\Calculator\ServiceCalculator;
use Serval\Calculator\LegacyServiceCalculator;
$root = dirname(__DIR__, 2);
$tmp = tempnam(sys_get_temp_dir(), 'serval-etape5-');
try {
    if (!copy($root . '/data/serval.sqlite', $tmp)) { throw new RuntimeException('Copie impossible'); }
    $pdo = new PDO('sqlite:' . $tmp);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $config = require $root . '/config/config.php';
    $out = ['source_sha256' => hash_file('sha256', $root . '/data/serval.sqlite'), 'php' => PHP_VERSION, 'annees' => []];
    foreach (['2024-2025', '2025-2026'] as $year) {
        $report = new ReportService($pdo, $config);
        $display = [];
        foreach ($report->totalsForYear($year) as $r) { $display[(string)$r['teacher']['id']] = $r['total']; }
        $fresh = [];
        foreach ($report->totalsForYear($year, false) as $r) { $fresh[(string)$r['teacher']['id']] = $r['total']; }
        $official = new OfficialReportService($pdo);
        $out['annees'][$year] = ['csv_officiel' => $official->toCsv($year), 'enseignants' => []];
        foreach ($official->lignes($year) as $r) {
            $id = (string)$r['teacher_id'];
            $lines = (new ServiceRepository($pdo))->findByTeacherAndYear($id, $year);
            $detail = [];
            foreach ($lines as $l) {
                $web = (new ServiceCalculator($config['coefficients']))->etdLigne($l);
                $legacy = (new LegacyServiceCalculator())->calculerLigne($l);
                $detail[] = ['id'=>$l['id'],'ue'=>$l['ue'],'type'=>$l['type'],'heures'=>$l['heures'],'groupes'=>$l['groupes'],'part'=>$l['part'],'etd_impose'=>$l['etd_impose'],'commentaire'=>$l['commentaire'],'source'=>$l['source'],'web'=>$web,'ancien'=>$legacy,'difference'=>$web-$legacy];
            }
            $out['annees'][$year]['enseignants'][] = ['id'=>$id,'nom'=>$r['prenom'].' '.$r['nom'],'affiche'=>$display[$id]??null,'sans_cache'=>$fresh[$id]??null,'ancien'=>$r['total_etd'],'ajustements'=>$r['ajustements'],'officiel'=>$r['total_officiel'],'decharges'=>$r['decharges'],'solde'=>$r['solde'],'observations'=>$r['observations'],'lignes'=>$detail];
        }
    }
    $out['archives_signees'] = [];
    foreach (['2018-2019','2019-2020','2020-2021','2021-2022','2022-2023','2023-2024'] as $year) {
        $csv = (new OfficialReportService($pdo))->toCsv($year);
        $out['archives_signees'][$year] = ($csv === file_get_contents($root.'/reference/etat_services_'.$year.'.csv'));
    }
    $out['provisoire_identique_reference'] = ($out['annees']['2024-2025']['csv_officiel'] === file_get_contents($root.'/reference/etat_services_2024-2025_provisoire.csv'));
    $out['excel'] = [];
    foreach ([
        ['Services_2024-2025.xlsx','Parametres','B6'],
        ['Services_2024-2025.xlsx','Services','K2'],
        ['Services_2024-2025.xlsx','Services','G31'],
        ['Services_2024-2025.xlsx','Services','K31'],
        ['Services_2024-2025.xlsx','Services','I88'],
        ['Services_2024-2025.xlsx','Services','K88'],
        ['services_2025-2026.xlsx','Parametres','B6'],
        ['services_2025-2026.xlsx','Parametres','B9'],
        ['services_2025-2026.xlsx','Services','G32'],
        ['services_2025-2026.xlsx','Services','M32'],
    ] as $entry) {
        list($file,$sheet,$address) = $entry;
        if (!isset($books[$file])) { $books[$file] = PhpOffice\PhpSpreadsheet\IOFactory::load($root.'/archives/excel/'.$file); }
        $cell = $books[$file]->getSheetByName($sheet)->getCell($address);
        $out['excel'][] = ['fichier'=>$file,'feuille'=>$sheet,'cellule'=>$address,'brut'=>$cell->getValue(),'calcul'=>$cell->getCalculatedValue(),'affiche'=>$cell->getFormattedValue()];
    }
    echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
} finally {
    $pdo = null;
    unlink($tmp);
}
