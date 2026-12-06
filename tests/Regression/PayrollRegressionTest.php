<?php

namespace Serval\Tests\Regression;

use Serval\Tests\Functional\DatabaseTestCase;
use Serval\Report\OfficialReportService;

require_once __DIR__ . '/../Functional/DatabaseTestCase.php';

/**
 * @group defauts-connus
 */
final class PayrollRegressionTest extends DatabaseTestCase
{
    public function testFormatPaieConformeReference(): void
    {
        $service = new OfficialReportService($this->pdo);

        $flux = fopen('php://memory', 'w+');

        $service->exportPaie(
            '2024-2025',
            '2025-06-30',
            $flux
        );

        rewind($flux);
        $resultat = stream_get_contents($flux);
        fclose($flux);

        $reference = __DIR__
            . '/../../reference/'
            . 'paie_vacataires_2024-2025_arrete_2025-06-30.csv';

        $this->assertSame(
            file_get_contents($reference),
            $resultat
        );
    }
}