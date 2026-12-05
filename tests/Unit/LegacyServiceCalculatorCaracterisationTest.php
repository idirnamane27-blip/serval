<?php
declare(strict_types=1);

namespace Serval\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Serval\Calculator\LegacyServiceCalculator;

final class LegacyServiceCalculatorCaracterisationTest extends TestCase
{
    /**
     * @dataProvider comportements
     */
    public function testCalcul(array $entree, float $attendu): void
    {
        $calculateur = new LegacyServiceCalculator();

        $ligne = array_merge([
            'type' => 'TD',
            'heures' => 30,
            'groupes' => 1,
            'part' => 1,
            'etd_impose' => null
        ], $entree);

        $this->assertEqualsWithDelta(
            $attendu,
            $calculateur->calculerLigne($ligne),
            1e-9
        );
    }

    public static function comportements(): array
    {
        return [
            'Coefficient CM' => [['type' => 'CM'], 45],
            'Coefficient TD' => [['type' => 'TD'], 30],
            'Coefficient TP' => [['type' => 'TP'], 20],
            'Coefficient projet' => [['type' => 'PROJET'], 15],
            'Alias COURS' => [['type' => 'COURS'], 45],
            'Alias LAB' => [['type' => 'LAB'], 20],
            'Alias PRJ' => [['type' => 'PRJ'], 15],
            'Alias PROJECT' => [['type' => 'PROJECT'], 15],
            'Type inconnu' => [['type' => 'AUTRE'], 30],
            'Type vide' => [['type' => ''], 30],
            'Type commente' => [['type' => '#TD'], 0],
            'Zero groupe' => [['groupes' => 0], 30],
            'Groupe negatif' => [['groupes' => -1], -30],
            'Part zero' => [['part' => 0], 30],
            'Demi-part' => [['part' => 0.5], 15],
            'Part en pourcentage' => [['part' => 50], 15],
            'Part avec virgule' => [['part' => '0,5'], 30],
            'Part negative' => [['part' => -0.5], -15],
            'Heures negatives' => [['heures' => -10], -10],
            'Heures 999' => [['heures' => 999], 0],
            'Heures tres grandes' => [['heures' => 100000], 100000],
            'HETD impose' => [['etd_impose' => 25], 25],
            'HETD impose zero' => [['etd_impose' => 0], 0],
            'HETD impose vide' => [['etd_impose' => ''], 30],
            'Absence arrondi' => [['etd_impose' => 12.345], 12.345],
            'Casse et espaces' => [['type' => ' cm '], 45],
        ];
    }

    public function testCompteurARecalculer(): void
    {
        $calculateur = new LegacyServiceCalculator();

        $calculateur->calculerLigne([
            'type' => 'TD',
            'heures' => 999,
            'groupes' => 1,
            'part' => 1,
            'etd_impose' => null
        ]);

        $this->assertSame(1, $calculateur->aRecalculer);
    }

    public function testTotalVide(): void
    {
        $calculateur = new LegacyServiceCalculator();

        $this->assertEquals(0, $calculateur->total([]));
    }
}