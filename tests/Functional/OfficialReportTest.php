<?php

namespace Serval\Tests\Functional;

use Serval\Report\OfficialReportService;
use Serval\Import\ExcelServiceImporter;
use Serval\Import\CsvLegacyImporter;

require_once __DIR__ . '/DatabaseTestCase.php';

final class OfficialReportTest extends DatabaseTestCase
{
    public function testEtatOfficielApresImports(): void
    {
        $excel = new ExcelServiceImporter($this->pdo);

        $excel->importer(
            __DIR__ .
            '/../../archives/excel/Services_2024-2025.xlsx'
        );

        $csv = new CsvLegacyImporter($this->pdo);

        $csv->importer(
            __DIR__ .
            '/../../archives/csv/vacataires_2024-2025.csv',
            '2024-2025'
        );

        $service = new OfficialReportService($this->pdo);

        $lignes = $service->lignes('2024-2025');

        $this->assertCount(16, $lignes);

        $enseignants = array_column(
            $lignes,
            null,
            'teacher_id'
        );

        $this->assertArrayHasKey('E001', $enseignants);

        $this->assertEquals(
            386.0,
            $enseignants['E001']['total_officiel']
        );

        $this->assertEquals(
            194.0,
            $enseignants['E001']['solde']
        );

        $csv = $service->toCsv('2024-2025');

        $this->assertStringContainsString(
            'annee;matricule;nom;prenom;statut;',
            $csv
        );

        $this->assertStringContainsString(
            '2024-2025;E001;BERNARD;Claire;',
            $csv
        );
    }
}