<?php

namespace Serval\Tests\NonRegression;

use Serval\Tests\Functional\DatabaseTestCase;
use Serval\Report\OfficialReportService;

require_once __DIR__ . '/../Functional/DatabaseTestCase.php';

final class GoldenMasterTest extends DatabaseTestCase
{
    /**
     * @dataProvider anneesCloturees
     */
    public function testEtatSigne($annee): void
    {
        $service = new OfficialReportService($this->pdo);

        $reference = __DIR__
            . '/../../reference/etat_services_'
            . $annee . '.csv';

        $this->assertFileExists($reference);

        $this->assertSame(
            file_get_contents($reference),
            $service->toCsv($annee)
        );
    }

    public function anneesCloturees(): array
    {
        return [
            ['2018-2019'],
            ['2019-2020'],
            ['2020-2021'],
            ['2021-2022'],
            ['2022-2023'],
            ['2023-2024']
        ];
    }

    public function testEtatProvisoire(): void
    {
        $service = new OfficialReportService($this->pdo);

        $reference = __DIR__
            . '/../../reference/'
            . 'etat_services_2024-2025_provisoire.csv';

        $this->assertSame(
            file_get_contents($reference),
            $service->toCsv('2024-2025')
        );
    }
    public function testDetailProvisoire(): void
    {
        $service = new OfficialReportService($this->pdo);

        $reference = __DIR__
            . '/../../reference/'
            . 'detail_lignes_2024-2025_provisoire.csv';

        $this->assertSame(
            file_get_contents($reference),
            $service->detailCsv('2024-2025')
        );
    }
}