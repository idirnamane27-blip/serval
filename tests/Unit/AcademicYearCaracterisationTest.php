<?php
declare(strict_types=1);

namespace Serval\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Serval\AcademicYear;

final class AcademicYearCaracterisationTest extends TestCase
{
    /**
     * @dataProvider formats
     */
    public function testNormalisation($entree, string $attendu): void
    {
        $this->assertSame(
            $attendu,
            AcademicYear::normalize($entree)
        );
    }

    public static function formats(): array
    {
        return [
            'Format normal' => ['2024-2025', '2024-2025'],
            'Barre oblique' => ['2024/2025', '2024-2025'],
            'Annee courte' => ['24-25', '2024-2025'],
            'Annee courte oblique' => ['24/25', '2024-2025'],
            'Sans separateur' => ['20242025', '2024-2025'],
            'Annee seule' => ['2024', '2024-2025'],
            'Nombre entier' => [2024, '2024-2025'],
            'Avec espaces' => [' 2024 - 2025 ', '2024-2025'],
            'Ancien siecle' => ['98-99', '1998-1999'],
            'Changement de siecle' => ['99-00', '1999-2000'],
        ];
    }

    /**
     * @dataProvider anneesInvalides
     */
    public function testAnneeInvalide($entree): void
    {
        $this->expectException(\InvalidArgumentException::class);

        AcademicYear::normalize($entree);
    }

    public static function anneesInvalides(): array
    {
        return [
            'Texte' => ['bonjour'],
            'Vide' => [''],
            'Null' => [null],
            'Annees non consecutives' => ['2024-2026'],
            'Annees inversees' => ['2025-2024'],
            'Limite du siecle' => ['69-70'],
        ];
    }

    public function testVariantes(): void
    {
        $this->assertSame([
            '2024-2025',
            '2024/2025',
            '24-25',
            '24/25',
            '20242025',
            '2024'
        ], AcademicYear::variants('2024'));
    }
}