<?php

namespace App\Repository\Interface;

use App\Entity\Event;

interface EventRepository
{
    public function find(int $id): ?Event;

    public function findAll(): array;

    public function findUpcoming(int $limit = 5): array;

    public function findWhen(\DateTimeImmutable $date): array;

    public function add(Event $event): void;

    public function update(Event $event): void;

    public function remove(Event $event): void;
}