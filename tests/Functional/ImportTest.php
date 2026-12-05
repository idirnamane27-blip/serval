<?php

namespace Serval\Tests\Functional;

use Serval\Import\ExcelServiceImporter;
use Serval\Import\CsvLegacyImporter;

require_once __DIR__ . '/DatabaseTestCase.php';

final class ImportTest extends DatabaseTestCase
{
    private function compterSource($source): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM services WHERE source = ?'
        );

        $stmt->execute([$source]);

        return (int) $stmt->fetchColumn();
    }

    private function verifierJournal($fichier, $nombre): void
    {
        $journal = $this->pdo->query(
            'SELECT * FROM import_log ORDER BY id DESC LIMIT 1'
        )->fetch();

        $this->assertSame($fichier, $journal['fichier']);
        $this->assertSame('OK', $journal['statut']);
        $this->assertEquals($nombre, $journal['nb_lignes']);
    }

    public function testImportExcel(): void
    {
        $fichier = __DIR__ .
            '/../../archives/excel/Services_2024-2025.xlsx';

        $importer = new ExcelServiceImporter($this->pdo);

        $this->assertSame(105, $importer->importer($fichier));

        $this->assertSame(
            210,
            $this->compterSource('excel:Services_2024-2025.xlsx')
        );

        $this->verifierJournal('Services_2024-2025.xlsx', 105);
    }

    public function testImportCsv(): void
    {
        $fichier = __DIR__ .
            '/../../archives/csv/vacataires_2024-2025.csv';

        $importer = new CsvLegacyImporter($this->pdo);

        $this->assertSame(
            9,
            $importer->importer($fichier, '2024-2025')
        );

        $this->assertSame(
            18,
            $this->compterSource('csv:vacataires_2024-2025.csv')
        );

        $this->verifierJournal('vacataires_2024-2025.csv', 9);
    }

    public function testReimportExcelAjouteDesDoublons(): void
    {
        $fichier = __DIR__ .
            '/../../archives/excel/Services_2024-2025.xlsx';

        $importer = new ExcelServiceImporter($this->pdo);
        $source = 'excel:Services_2024-2025.xlsx';

        $this->assertSame(105, $this->compterSource($source));

        $importer->importer($fichier);
        $this->assertSame(210, $this->compterSource($source));

        $importer->importer($fichier);
        $this->assertSame(315, $this->compterSource($source));
    }

    public function testFichierExcelInexistant(): void
    {
        $importer = new ExcelServiceImporter($this->pdo);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Fichier illisible');

        $importer->importer('/fichier-inexistant.xlsx');
    }
}