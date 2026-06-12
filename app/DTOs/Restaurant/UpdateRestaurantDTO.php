<?php

declare(strict_types=1);

namespace App\DTOs\Restaurant;

final readonly class UpdateRestaurantDTO
{
    public function __construct(
        public ?string $name = null,
        public ?int $typeId = null,
        public ?string $cityName = null,
        public ?string $location = null,
        public ?string $phoneNumber = null,
        public ?float $initialRating = null,
        public ?string $openTime = null,
        public ?string $closeTime = null,
        public ?string $description = null,
    ) {
    }

    /**
     * Create DTO from validated request data. Fields not present will be null.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'] ?? null,
            isset($data['type_id']) ? (int) $data['type_id'] : null,
            $data['city_name'] ?? null,
            $data['location'] ?? null,
            $data['phone_number'] ?? null,
            isset($data['initial_rating']) ? (float) $data['initial_rating'] : null,
            $data['open_time'] ?? null,
            $data['close_time'] ?? null,
            $data['description'] ?? null,
        );
    }

    /**
     * Convert DTO to array suitable for repository update (only non-null fields).
     */
    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'type_id' => $this->typeId,
            'city_name' => $this->cityName,
            'location' => $this->location,
            'phone_number' => $this->phoneNumber,
            'initial_rating' => $this->initialRating,
            'open_time' => $this->openTime,
            'close_time' => $this->closeTime,
            'description' => $this->description,
        ];

        return array_filter($data, static fn ($value) => $value !== null);
    }
}
