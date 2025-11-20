<?php

namespace App\Entity;

/**
 * @brief Сущность транзакции.
 */
class Transaction
{
    /**
     * @brief Создаёт объект транзакции.
     *
     * @param int|null $id ID транзакции.
     * @param int|null $eventId ID события.
     * @param string $email Email покупателя.
     *
     * @throws \InvalidArgumentException Если email недействителен.
     */
    public function __construct(
        private ?int $id,
        private ?int $eventId,
        private string $email,
    ) {
        $this->setEmail($email);
    }

    private ?Event $event = null;

    /**
     * @brief Возвращает ID транзакции.
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @brief ID события, к которому относится транзакция.
     *
     * @return int|null
     */
    public function getEventId(): ?int
    {
        return $this->eventId;
    }

    /**
     * @brief Возвращает email покупателя.
     *
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @brief Возвращает объект события, связанного с транзакцией.
     *
     * @return Event|null
     */
    public function getEvent(): ?Event
    {
        return $this->event;
    }

    /**
     * @brief Устанавливает ID транзакции.
     *
     * @param int $id ID транзакции.
     *
     * @return void
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @brief Устанавливает ID события.
     *
     * @param int|null $eventId ID события.
     *
     * @return void
     */
    public function setEventId(?int $eventId): void
    {
        $this->eventId = $eventId;
    }

    /**
     * @brief Устанавливает email покупателя.
     *
     * @param string $email Email покупателя.
     *
     * @throws \InvalidArgumentException Если email недействителен.
     *
     * @return void
     */
    public function setEmail(string $email): void
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('Invalid email: ' . $email);
        }

        $this->email = $email;
    }

    /**
     * @brief Устанавливает объект события.
     *
     * @param Event $event Экземпляр события.
     *
     * @return void
     */
    public function setEvent(Event $event): void
    {
        $this->event = $event;

        if ($event->getId() !== null) {
            $this->eventId = $event->getId();
        }
    }

    /**
     * @brief Очищает связь с событием.
     *
     * Устанавливает event и eventId в null.
     *
     * @return void
     */
    public function clearEvent(): void
    {
        $this->event = null;
        $this->eventId = null;
    }
}
