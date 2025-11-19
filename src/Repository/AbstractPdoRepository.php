<?php

namespace App\Repository;

use \PDO;

abstract class AbstractPdoRepository
{
    public function __construct(
        protected PDO $pdo
    ) {}
}