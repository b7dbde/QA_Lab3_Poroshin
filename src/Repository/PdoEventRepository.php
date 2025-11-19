<?php

namespace App\Repository;

use App\Entity\Event;
use App\Repository\Interface\EventRepository;
use PDO;

class PdoEventRepository extends AbstractPdoRepository implements EventRepository
{
    public function find(int $id): ?Event
    {
        $stmt = $this->pdo->prepare(
            'SELECT 
                id,
                name,
                description,
                age_rating,
                category_id,
                date,
                location_name,
                location_address,
                price,
                ticket_initial_count,
                ticket_current_count,
                image_path
            FROM event
            WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToEvent($row);
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT 
                id,
                name,
                description,
                age_rating,
                category_id,
                date,
                location_name,
                location_address,
                price,
                ticket_initial_count,
                ticket_current_count,
                image_path
            FROM event
            ORDER BY date ASC'
        );

        $events = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $events[] = $this->mapRowToEvent($row);
        }

        return $events;
    }


    public function findUpcoming(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, description, age_rating, category_id, date,
                    location_name, location_address, price,
                    ticket_initial_count, ticket_current_count, image_path
             FROM event
             ORDER BY date ASC
             LIMIT :limit'
        );

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $events = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $events[] = $this->mapRowToEvent($row);
        }

        return $events;
    }

    public function findWhen(\DateTimeImmutable $date): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT
                id,
                name,
                description,
                age_rating,
                category_id,
                date,
                location_name,
                location_address,
                price,
                ticket_initial_count,
                ticket_current_count,
                image_path
            FROM event
            WHERE DATE(date) = :date
            ORDER BY date ASC'
        );
        
        $stmt->execute([
            'date' => $date->format('Y-m-d'),
        ]);

        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $events = [];
        foreach ($rows as $row) {
            $events[] = $this->mapRowToEvent($row);
        }

        return $events;
    }

    public function add(Event $event): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO event (
                name, description, age_rating, category_id, date,
                location_name, location_address, price,
                ticket_initial_count, ticket_current_count, image_path
             )
             VALUES (
                :name, :description, :age_rating, :category_id, :date,
                :location_name, :location_address, :price,
                :ticket_initial_count, :ticket_current_count, :image_path
             )'
        );

        $stmt->execute([
            'name'                 => $event->getName(),
            'description'          => $event->getDescription(),
            'age_rating'           => $event->getAgeRating(),
            'category_id'          => $event->getCategoryId(),
            'date'                 => $event->getDate()?->format('Y-m-d H:i:s'),
            'location_name'        => $event->getLocationName(),
            'location_address'     => $event->getLocationAddress(),
            'price'                => $event->getPrice(),
            'ticket_initial_count' => $event->getTicketInitialCount(),
            'ticket_current_count' => $event->getTicketCurrentCount(),
            'image_path'           => $event->getImagePath(),
        ]);

        $id = (int)$this->pdo->lastInsertId();
        $event->setId($id);
    }

    public function update(Event $event): void
    {
        if ($event->getId() === null) {
            throw new \RuntimeException('Cannot update Event without ID');
        }

        $stmt = $this->pdo->prepare(
            'UPDATE event SET
                name = :name,
                description = :description,
                age_rating = :age_rating,
                category_id = :category_id,
                date = :date,
                location_name = :location_name,
                location_address = :location_address,
                price = :price,
                ticket_initial_count = :ticket_initial_count,
                ticket_current_count = :ticket_current_count,
                image_path = :image_path
             WHERE id = :id'
        );

        $stmt->execute([
            'id'                   => $event->getId(),
            'name'                 => $event->getName(),
            'description'          => $event->getDescription(),
            'age_rating'           => $event->getAgeRating(),
            'category_id'          => $event->getCategoryId(),
            'date'                 => $event->getDate()?->format('Y-m-d H:i:s'),
            'location_name'        => $event->getLocationName(),
            'location_address'     => $event->getLocationAddress(),
            'price'                => $event->getPrice(),
            'ticket_initial_count' => $event->getTicketInitialCount(),
            'ticket_current_count' => $event->getTicketCurrentCount(),
            'image_path'           => $event->getImagePath(),
        ]);
    }

    public function remove(Event $event): void
    {
        if ($event->getId() === null) {
            return;
        }

        $stmt = $this->pdo->prepare(
            'DELETE FROM event WHERE id = :id'
        );

        $stmt->execute(['id' => $event->getId()]);
    }

    private function mapRowToEvent(array $row): Event
    {
        $date = null;
        if ($row['date'] !== null) {
            $date = new \DateTimeImmutable($row['date']);
        }

        return new Event(
            id: (int)$row['id'],
            name: $row['name'],
            description: $row['description'],
            ageRating: $row['age_rating'] !== null ? (int)$row['age_rating'] : null,
            categoryId: $row['category_id'] !== null ? (int)$row['category_id'] : null,
            date: $date,
            locationName: $row['location_name'],
            locationAddress: $row['location_address'],
            price: $row['price'] !== null ? (int)$row['price'] : null,
            ticketInitialCount: $row['ticket_initial_count'] !== null ? (int)$row['ticket_initial_count'] : null,
            ticketCurrentCount: $row['ticket_current_count'] !== null ? (int)$row['ticket_current_count'] : null,
            imagePath: $row['image_path'],
        );
    }
}
