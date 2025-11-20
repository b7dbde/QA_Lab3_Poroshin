<?php

namespace App\Entity;

/**
 * @brief Сущность категории событий.
 */
class Category
{
    /**
     * @brief Создаёт объект категории.
     *
     * @param int|null $id ID категории в БД или null.
     * @param string $name Имя категории.
     */
    public function __construct(
        private ?int $id,
        private string $name,
    ) {}

    private function nameLocalizationMap($originalName)
    {
        return match($originalName) {
            'Concert' => 'Концерт',
            'Theater' => 'Театр',
            'Exhibition' => 'Выставка',
            'Sports' => 'Спорт',
            'Conference' => 'Конференция',
        };
    }

    /**
     * @brief Возвращает ID категории.
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @brief Возвращает название категории.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @brief Возвращает локализованное название категории.
     *
     * @return string
     */
    public function getLocalizedName(): string
    {
        return $this->nameLocalizationMap($this->name);
    }
}
