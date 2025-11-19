<?php

namespace App\Repository\Interface;

use App\Entity\Transaction;

interface TransactionRepository
{
    public function find(int $id): ?Transaction;

    public function add(Transaction $transaction): void;

    public function update(Transaction $transaction): void;

    public function remove(Transaction $transaction): void;
}