<?php

namespace Serval\Tests\E2E;

use Serval\Tests\Functional\DatabaseTestCase;

require_once __DIR__ . '/../Functional/DatabaseTestCase.php';

final class CliTest extends DatabaseTestCase
{
    private function executer($commande): string
    {
        $racine = __DIR__ . '/../..';

        $commande = 'cd ' . escapeshellarg($racine)
            . ' && SERVAL_DB=' . escapeshellarg($this->base)
            . ' ' . escapeshellarg(PHP_BINARY)
            . ' ' . $commande;

        exec($commande, $sortie, $code);

        $this->assertSame(0, $code);

        return implode("\n", $sortie);
    }

    public function testParcoursImportExport(): void
    {
        $excel = $this->executer(
            'bin/import_excel.php archives/excel/Services_2024-2025.xlsx'
        );

        $this->assertStringContainsString(
            '105 ligne(s) importee(s)', $excel
        );

        $csv = $this->executer(
            'bin/import_csv.php archives/csv/vacataires_2024-2025.csv'
            . ' --annee=2024-2025'
        );

        $this->assertStringContainsString(
            '9 ligne(s) importee(s)', $csv
        );

        $etat = $this->executer(
            'bin/export_officiel.php --annee=2024-2025'
        );

        $this->assertStringContainsString(
            '2024-2025;E001;BERNARD;Claire;EC;192,00;0,00;386,00',
            $etat
        );

        $cloture = $this->executer(
            'bin/cloturer_annee.php --annee=2024-2025'
        );

        $this->assertStringContainsString(
            '16 etat(s) fige(s)', $cloture
        );

        $apres = $this->executer(
            'bin/export_officiel.php --annee=2024-2025'
        );

        $this->assertSame($etat, $apres);
    }

    public function testFichierPartenairePaie(): void
    {
        $csv = $this->executer(
            'bin/export_paie.php --annee=2024-2025'
            . ' --arrete=2025-06-30'
        );

        $lignes = explode("\n", $csv);

        $this->assertSame(
            'matricule,nom,prenom,statut,annee,hetd,date_arrete',
            $lignes[0]
        );

        $this->assertCount(5, $lignes);

        foreach (array_slice($lignes, 1) as $ligne) {
            $champs = str_getcsv($ligne);

            $this->assertCount(7, $champs);
            $this->assertSame('VAC', $champs[3]);
            $this->assertSame('2024-2025', $champs[4]);
            $this->assertTrue(is_numeric($champs[5]));
            $this->assertSame('2025-06-30', $champs[6]);
        }
    }
}