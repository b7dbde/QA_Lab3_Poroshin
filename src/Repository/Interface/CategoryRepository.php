<?php

namespace App\Repository\Interface;

use App\Entity\Category;

interface CategoryRepository
{
    public function find(int $id): ?Category;
}