<?php

namespace App\Repository;

use App\Entity\Category;
use App\Repository\Interface\CategoryRepository;

class PdoCategoryRepository extends AbstractPdoRepository implements CategoryRepository
{
    public function find(int $id): ?Category
    {
        $stmt = $this->pdo->prepare('SELECT id, name FROM category WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new Category((int)$row['id'], $row['name']);
    }
}