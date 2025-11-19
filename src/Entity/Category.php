<?php

namespace App\Entity;

class Category
{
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

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLocalizedName(): string
    {
        return $this->nameLocalizationMap($this->name);
    }
}
