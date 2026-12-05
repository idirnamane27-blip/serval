<?php

namespace Serval\Tests\Functional;

use PDO;
use PHPUnit\Framework\TestCase;

abstract class DatabaseTestCase extends TestCase
{
    protected $pdo;
    protected $base;

    protected function setUp(): void
    {
        $this->base = tempnam(sys_get_temp_dir(), 'serval_');

        copy(
            __DIR__ . '/../../data/serval.sqlite',
            $this->base
        );

        $this->pdo = new PDO('sqlite:' . $this->base);

        $this->pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $this->pdo->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );
    }

    protected function tearDown(): void
    {
        $this->pdo = null;
        unlink($this->base);
    }
}