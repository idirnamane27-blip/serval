<?php

namespace Serval\Tests\Regression;

use Serval\Calculator\ServiceCalculator;
use Serval\Calculator\LegacyServiceCalculator;
use Serval\Report\ReportService;
use Serval\Tests\Functional\DatabaseTestCase;

require_once __DIR__ . '/../Functional/DatabaseTestCase.php';

/**
 * @group defauts-connus
 */
final class Ticket01RegressionTest extends DatabaseTestCase
{
    /**
     * @dataProvider anomaliesCalcul
     */
    public function testCalculWeb($modifications, $attendu): void
    {
        $ligne = array_merge([
            'type' => 'TD',
            'heures' => 30,
            'groupes' => 1,
            'part' => 1,
            'etd_impose' => null
        ], $modifications);

        $calculateur = new ServiceCalculator();

        $this->assertEqualsWithDelta(
            $attendu,
            $calculateur->etdLigne($ligne),
            0.00001
        );
    }

    public function anomaliesCalcul(): array
    {
        return [
            'Coefficient TP' => [
                ['type' => 'TP'], 20
            ],
            'Alias LAB' => [
                ['type' => 'LAB'], 20
            ],
            'Alias PRJ' => [
                ['type' => 'PRJ'], 15
            ],
            'Alias PROJECT' => [
                ['type' => 'PROJECT'], 15
            ],
            'Alias COURS' => [
                ['type' => 'COURS'], 45
            ],
            'Part vide' => [
                ['heures' => 18, 'part' => ''], 18
            ],
            'Part avec virgule' => [
                ['heures' => 24, 'part' => '0,5'], 12
            ],
            'Correction negative' => [
                ['type' => 'TP', 'heures' => -20], -13.33
            ],
            'Heures a recalculer' => [
                ['type' => 'PROJET', 'heures' => 999], 0
            ]
        ];
    }

    public function testPartAvecVirguleOfficiel(): void
    {
        $calculateur = new LegacyServiceCalculator();

        $ligne = [
            'type' => 'TD',
            'heures' => 24,
            'groupes' => 1,
            'part' => '0,5',
            'etd_impose' => null
        ];

        $this->assertEqualsWithDelta(
            12,
            $calculateur->calculerLigne($ligne),
            0.00001
        );
    }

    public function testCacheCoherent(): void
    {
        $rapport = new ReportService($this->pdo);

        $avecCache = $rapport->totalsForYear('2024-2025');

        $sansCache = $rapport->totalsForYear(
            '2024-2025',
            false
        );

        $this->assertSame($sansCache, $avecCache);
    }
}