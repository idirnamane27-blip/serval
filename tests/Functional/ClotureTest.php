<?php

namespace Serval\Tests\Functional;

use Serval\Report\OfficialReportService;
use Serval\Repository\SnapshotRepository;
use Serval\Repository\YearRepository;

require_once __DIR__ . '/DatabaseTestCase.php';

final class ClotureTest extends DatabaseTestCase
{
    public function testClotureFigeEtatOfficiel(): void
    {
        $annee = '2024-2025';

        $service = new OfficialReportService($this->pdo);
        $snapshots = new SnapshotRepository($this->pdo);
        $annees = new YearRepository($this->pdo);

        $this->assertEquals(
            0,
            $annees->find($annee)['cloturee']
        );

        $avant = $service->toCsv($annee);
        $lignes = $service->lignes($annee);

        $this->pdo->beginTransaction();

        foreach ($lignes as $ligne) {
            $snapshots->insert($ligne);
        }

        $annees->cloturer($annee, '2025-09-30', 'test');

        $this->pdo->commit();

        $this->assertEquals(
            1,
            $annees->find($annee)['cloturee']
        );

        $this->assertCount(
            count($lignes),
            $snapshots->findByYear($annee)
        );

        $this->assertSame(
            $avant,
            $service->toCsv($annee)
        );
    }

    public function testModificationEtatSigneInterdite(): void
    {
        $this->expectException(\PDOException::class);

        $this->expectExceptionMessage(
            'modification interdite'
        );

        $this->pdo->exec(
            "UPDATE snapshots
             SET total_officiel = 0
             WHERE annee = '2018-2019'"
        );
    }

    public function testSuppressionEtatSigneInterdite(): void
    {
        $this->expectException(\PDOException::class);

        $this->expectExceptionMessage(
            'suppression interdite'
        );

        $this->pdo->exec(
            "DELETE FROM snapshots
             WHERE annee = '2018-2019'"
        );
    }
}