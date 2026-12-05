<?php

namespace Serval\Tests\E2E;

use Serval\Tests\Functional\DatabaseTestCase;

require_once __DIR__ . '/../Functional/DatabaseTestCase.php';

final class WebTest extends DatabaseTestCase
{
    private $serveur;
    private $url;

    protected function setUp(): void
    {
        parent::setUp();

        $socket = stream_socket_server('tcp://127.0.0.1:0');
        $adresse = stream_socket_get_name($socket, false);
        fclose($socket);

        $this->url = 'http://' . $adresse;

        $this->serveur = proc_open(
            [
                PHP_BINARY,
                '-S',
                $adresse,
                '-t',
                __DIR__ . '/../../public'
            ],
            [
                0 => ['file', '/dev/null', 'r'],
                1 => ['file', '/dev/null', 'w'],
                2 => ['file', '/dev/null', 'w']
            ],
            $tubes,
            null,
            array_merge(getenv(), [
                'SERVAL_DB' => $this->base
            ])
        );

        for ($i = 0; $i < 50; $i++) {
            $connexion = @stream_socket_client(
                'tcp://' . $adresse,
                $errno,
                $erreur,
                0.1
            );

            if ($connexion !== false) {
                fclose($connexion);
                return;
            }

            usleep(100000);
        }

        $this->fail('Le serveur web ne demarre pas');
    }

    protected function tearDown(): void
    {
        if (is_resource($this->serveur)) {
            proc_terminate($this->serveur);
            proc_close($this->serveur);
        }

        parent::tearDown();
    }

    public function testConsultationEtSaisie(): void
    {
        $accueil = file_get_contents($this->url . '/index.php');

        $this->assertStringContainsString('SERVAL', $accueil);
        $this->assertStringContainsString('2024-2025', $accueil);
        $this->assertStringContainsString('</html>', $accueil);

        $services = file_get_contents(
            $this->url . '/index.php?page=services&annee=2024-2025'
        );

        $this->assertStringContainsString('BERNARD', $services);
        $this->assertStringContainsString('Total HETD', $services);

        $adresse = $this->url
            . '/index.php?page=enseignant&id=E001&annee=2024-2025';

        $avant = file_get_contents($adresse);

        $this->assertStringContainsString('BERNARD Claire', $avant);
        $this->assertStringContainsString('Saisie rapide', $avant);
        $this->assertStringNotContainsString('UE_TEST_E2E', $avant);

        $donnees = [
            'teacher_id' => 'E001',
            'annee' => '2024-2025',
            'ue' => 'UE_TEST_E2E',
            'type' => 'TD',
            'heures' => '10',
            'groupes' => '1',
            'part' => '1',
            'commentaire' => 'Test automatique'
        ];

        $contexte = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => http_build_query($donnees),
                'follow_location' => 0
            ]
        ]);

        file_get_contents(
            $this->url . '/index.php?page=ajouter',
            false,
            $contexte
        );

        $this->assertStringContainsString(
            '302', $http_response_header[0]
        );

        $apres = file_get_contents($adresse);

        $this->assertStringContainsString('UE_TEST_E2E', $apres);
        $this->assertStringContainsString('Test automatique', $apres);

        $ligne = $this->pdo->query(
            "SELECT * FROM services WHERE ue = 'UE_TEST_E2E'"
        )->fetch();

        $this->assertSame('E001', $ligne['teacher_id']);
        $this->assertEquals(10, $ligne['heures']);
        $this->assertSame('TD', $ligne['type']);
        $this->assertSame('web', $ligne['source']);
    }
}