<?php

namespace App\Repository;

use App\Entity\Transaction;
use App\Repository\Interface\TransactionRepository;
use PDO;

class PdoTransactionRepository extends AbstractPdoRepository implements TransactionRepository
{
    public function find(int $id): ?Transaction
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, event_id, email
             FROM transactions
             WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToTransaction($row);
    }

    public function add(Transaction $transaction): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO transactions (event_id, email)
             VALUES (:event_id, :email)'
        );

        $stmt->execute([
            'event_id' => $transaction->getEventId(),
            'email'    => $transaction->getEmail(),
        ]);

        $id = (int)$this->pdo->lastInsertId();
        $transaction->setId($id);
    }

    public function update(Transaction $transaction): void
    {
        if ($transaction->getId() === null) {
            throw new \RuntimeException('Cannot update Transaction without ID');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE transactions SET
                event_id = :event_id,
                email = :email
             WHERE id = :id'
        );

        $stmt->execute([
            'id'       => $transaction->getId(),
            'event_id' => $transaction->getEventId(),
            'email'    => $transaction->getEmail(),
        ]);
    }

    public function remove(Transaction $transaction): void
    {
        if ($transaction->getId() === null) {
            return;
        }

        $stmt = $this->pdo->prepare(
            'DELETE FROM transactions WHERE id = :id'
        );

        $stmt->execute(['id' => $transaction->getId()]);
    }

    private function mapRowToTransaction(array $row): Transaction
    {
        return new Transaction(
            id: (int)$row['id'],
            eventId: $row['event_id'] !== null ? (int)$row['event_id'] : null,
            email: $row['email'],
        );
    }
}
