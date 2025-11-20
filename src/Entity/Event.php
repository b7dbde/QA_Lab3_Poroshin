<?php

namespace App\Entity;

/**
 * @brief Сущность ивента.
 */
class Event
{
    /**
     * @brief Создаёт объект события.
     *
     * @param int|null $id ID события в БД или null для нового события.
     * @param string $name Название события.
     * @param string|null $description Описание события.
     * @param int|null $ageRating Возрастной рейтинг.
     * @param int|null $categoryId ID категории.
     * @param \DateTimeImmutable|null $date Дата проведения события.
     * @param string|null $locationName Название места проведения.
     * @param string|null $locationAddress Адрес места проведения.
     * @param int|null $price Стоимость билета.
     * @param int|null $ticketInitialCount Изначальное количество билетов.
     * @param int|null $ticketCurrentCount Текущее количество доступных билетов.
     * @param string|null $imagePath Путь к изображению события.
     */
    public function __construct(
        private ?int $id,
        private string $name,
        private ?string $description,
        private ?int $ageRating,
        private ?int $categoryId,
        private ?\DateTimeImmutable $date,
        private ?string $locationName,
        private ?string $locationAddress,
        private ?int $price,
        private ?int $ticketInitialCount,
        private ?int $ticketCurrentCount,
        private ?string $imagePath,
    )
    {}

    /**
     * @brief Возвращает ID события.
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @brief Возвращает название события.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @brief Возвращает описание события.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @brief Возвращает возрастной рейтинг события.
     *
     * @return int|null
     */
    public function getAgeRating(): ?int
    {
        return $this->ageRating;
    }

    /**
     * @brief Возвращает ID категории события.
     *
     * @return int|null
     */
    public function getCategoryId(): ?int
    {
        return $this->categoryId;
    }

    /**
     * @brief Возвращает дату проведения события.
     *
     * @return \DateTimeImmutable|null
     */
    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    /**
     * @brief Возвращает название места проведения.
     *
     * @return string|null
     */
    public function getLocationName(): ?string
    {
        return $this->locationName;
    }

    /**
     * @brief Возвращает адрес места проведения.
     *
     * @return string|null
     */
    public function getLocationAddress(): ?string
    {
        return $this->locationAddress;
    }

    /**
     * @brief Возвращает цену билета.
     *
     * @return int|null
     */
    public function getPrice(): ?int
    {
        return $this->price;
    }

    /**
     * @brief Возвращает исходное количество билетов.
     *
     * @return int|null
     */
    public function getTicketInitialCount(): ?int
    {
        return $this->ticketInitialCount;
    }

    /**
     * @brief Возвращает текущее количество доступных билетов.
     *
     * @return int|null
     */
    public function getTicketCurrentCount(): ?int
    {
        return $this->ticketCurrentCount;
    }

    /**
     * @brief Возвращает путь к изображению события.
     *
     * @return string|null
     */
    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    /**
     * @brief Устанавливает ID события.
     *
     * @param int $id ID события.
     *
     * @return void
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @brief Устанавливает название события.
     *
     * @param string $name Название.
     *
     * @return void
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * @brief Устанавливает описание события.
     *
     * @param string|null $description Описание.
     *
     * @return void
     */
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * @brief Устанавливает возрастной рейтинг.
     *
     * @param int|null $ageRating Возрастной рейтинг
     *
     * @return void
     */
    public function setAgeRating(?int $ageRating): void
    {
        $this->ageRating = $ageRating;
    }

    /**
     * @brief Устанавливает ID категории.
     *
     * @param int|null $categoryId ID категории.
     *
     * @return void
     */
    public function setCategoryId(?int $categoryId): void
    {
        $this->categoryId = $categoryId;
    }

    /**
     * @brief Устанавливает дату события.
     *
     * @param \DateTimeImmutable|null $date Дата
     *
     * @return void
     */
    public function setDate(?\DateTimeImmutable $date): void
    {
        $this->date = $date;
    }

    /**
     * @brief Устанавливает название места проведения.
     *
     * @param string|null $locationName Название места
     *
     * @return void
     */
    public function setLocationName(?string $locationName): void
    {
        $this->locationName = $locationName;
    }

    /**
     * @brief Устанавливает адрес места проведения.
     *
     * @param string|null $locationAddress Адрес.
     *
     * @return void
     */
    public function setLocationAddress(?string $locationAddress): void
    {
        $this->locationAddress = $locationAddress;
    }

    /**
     * @brief Устанавливает цену билета.
     *
     * @param int|null $price Стоимость билета
     *
     * @return void
     */
    public function setPrice(?int $price): void
    {
        $this->price = $price;
    }

    /**
     * @brief Устанавливает исходное количество билетов.
     *
     * @param int|null $ticketInitialCount Исходное количество билетов.
     *
     * @return void
     */
    public function setTicketInitialCount(?int $ticketInitialCount): void
    {
        $this->ticketInitialCount = $ticketInitialCount;
    }

    /**
     * @brief Устанавливает текущее количество доступных билетов.
     *
     * @param int|null $ticketCurrentCount Текущее количество.
     *
     * @return void
     */
    public function setTicketCurrentCount(?int $ticketCurrentCount): void
    {
        $this->ticketCurrentCount = $ticketCurrentCount;
    }

    /**
     * @brief Устанавливает путь к изображению события.
     *
     * @param string|null $imagePath Путь к изображению.
     *
     * @return void
     */
    public function setImagePath(?string $imagePath): void
    {
        $this->imagePath = $imagePath;
    }

    /**
     * @brief Возвращает количество проданных билетов.
     *
     * \f[
     * \text{tickets_sold} = \text{ticket_initial_count} - \text{ticket_current_count}
     * \f]
     *
     * @return int|null Количество проданных билетов.
     */
    public function getTicketsSold(): ?int
    {
        if ($this->ticketInitialCount === null || $this->ticketCurrentCount === null) {
            return null;
        }

        return $this->ticketInitialCount - $this->ticketCurrentCount;
    }

    public function toArray(): array
    {
        return [
            'id'                   => $this->id,
            'name'                 => $this->name,
            'description'          => $this->description,
            'age_rating'           => $this->ageRating,
            'category_id'          => $this->categoryId,
            'date'                 => $this->date?->format('Y-m-d H:i:s'),
            'location_name'        => $this->locationName,
            'location_address'     => $this->locationAddress,
            'price'                => $this->price,
            'ticket_initial_count' => $this->ticketInitialCount,
            'ticket_current_count' => $this->ticketCurrentCount,
            'image_path'           => $this->imagePath,
        ];
    }
}
