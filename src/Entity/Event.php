<?php

namespace App\Entity;

class Event
{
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


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getAgeRating(): ?int
    {
        return $this->ageRating;
    }

    public function getCategoryId(): ?int
    {
        return $this->categoryId;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function getLocationName(): ?string
    {
        return $this->locationName;
    }

    public function getLocationAddress(): ?string
    {
        return $this->locationAddress;
    }

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function getTicketInitialCount(): ?int
    {
        return $this->ticketInitialCount;
    }

    public function getTicketCurrentCount(): ?int
    {
        return $this->ticketCurrentCount;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function setAgeRating(?int $ageRating): void
    {
        $this->ageRating = $ageRating;
    }

    public function setCategoryId(?int $categoryId): void
    {
        $this->categoryId = $categoryId;
    }

    public function setDate(?\DateTimeImmutable $date): void
    {
        $this->date = $date;
    }

    public function setLocationName(?string $locationName): void
    {
        $this->locationName = $locationName;
    }

    public function setLocationAddress(?string $locationAddress): void
    {
        $this->locationAddress = $locationAddress;
    }

    public function setPrice(?int $price): void
    {
        $this->price = $price;
    }

    public function setTicketInitialCount(?int $ticketInitialCount): void
    {
        $this->ticketInitialCount = $ticketInitialCount;
    }

    public function setTicketCurrentCount(?int $ticketCurrentCount): void
    {
        $this->ticketCurrentCount = $ticketCurrentCount;
    }

    public function setImagePath(?string $imagePath): void
    {
        $this->imagePath = $imagePath;
    }

    public function isSoldOut(): bool
    {
        return $this->ticketCurrentCount !== null && $this->ticketCurrentCount <= 0;
    }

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