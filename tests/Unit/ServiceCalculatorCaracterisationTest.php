<?php
declare(strict_types=1);

namespace Serval\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Serval\Calculator\ServiceCalculator;

final class ServiceCalculatorCaracterisationTest extends TestCase
{
    /**
     * @dataProvider comportements
     */
    public function testCalcul(array $entree, float $attendu): void
    {
        $calculateur = new ServiceCalculator();

        $ligne = array_merge([
            'type' => 'TD',
            'heures' => 10,
            'groupes' => 1,
            'part' => 1,
            'etd_impose' => null
        ], $entree);

        $this->assertEqualsWithDelta(
            $attendu,
            $calculateur->etdLigne($ligne),
            1e-9
        );
    }

    public static function comportements(): array
    {
        return [
            'Coefficient CM' => [['type' => 'CM'], 15],
            'Coefficient TD' => [['type' => 'TD'], 10],
            'Coefficient TP' => [['type' => 'TP'], 6.7],
            'Coefficient projet' => [['type' => 'PROJET'], 5],
            'Deux groupes' => [['groupes' => 2], 20],
            'Zero groupe' => [['groupes' => 0], 10],
            'Groupe negatif' => [['groupes' => -2], 10],
            'Demi-part' => [['part' => 0.5], 5],
            'Part en pourcentage' => [['part' => 50], 5],
            'Part nulle' => [['part' => 0], 0],
            'Part negative' => [['part' => -0.5], -5],
            'Heures negatives' => [['heures' => -10], 0],
            'Heures nulles' => [['heures' => 0], 0],
            'Heures 999' => [['heures' => 999], 999],
            'Heures tres grandes' => [['heures' => 100000], 100000],
            'Type inconnu' => [['type' => 'AUTRE'], 0],
            'Type vide' => [['type' => ''], 0],
            'Casse et espaces' => [['type' => ' cm '], 15],
            'HETD impose' => [['etd_impose' => 25], 25],
            'HETD impose zero' => [['etd_impose' => 0], 0],
            'HETD impose vide' => [['etd_impose' => ''], 10],
            'Arrondi impose' => [['etd_impose' => 12.345], 12.35],
            'Part avec virgule' => [['part' => '0,5'], 0],
            'Heures sous forme de texte' => [['heures' => '12'], 12],
            'Heures avec virgule' => [['heures' => '10,5'], 10],
            'Part null' => [['part' => null], 0],
        ];
    }

    public function testLigneVide(): void
    {
        $calculateur = new ServiceCalculator();

        $this->assertSame(0.0, $calculateur->etdLigne([]));
    }

    public function testTotalVide(): void
    {
        $calculateur = new ServiceCalculator();

        $this->assertSame(0.0, $calculateur->total([]));
    }

    public function testTotalDeDeuxLignes(): void
    {
        $calculateur = new ServiceCalculator();

        $lignes = [
            ['type' => 'CM', 'heures' => 10, 'part' => 1],
            ['type' => 'TD', 'heures' => 20, 'part' => 1]
        ];

        $this->assertSame(35.0, $calculateur->total($lignes));
    }
}