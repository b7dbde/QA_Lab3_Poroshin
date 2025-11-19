<?php

namespace App\Entity;

class Transaction
{
    public function __construct(
        private ?int $id,
        private ?int $eventId,
        private string $email,
    ) {
        $this->setEmail($email);
    }

    private ?Event $event = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEventId(): ?int
    {
        return $this->eventId;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getEvent(): ?Event
    {
        return $this->event;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEventId(?int $eventId): void
    {
        $this->eventId = $eventId;
    }

    public function setEmail(string $email): void
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('Invalid email: ' . $email);
        }

        $this->email = $email;
    }

    public function setEvent(Event $event): void
    {
        $this->event = $event;

        if ($event->getId() !== null) {
            $this->eventId = $event->getId();
        }
    }

    public function clearEvent(): void
    {
        $this->event = null;
        $this->eventId = null;
    }
}
