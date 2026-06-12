<?php

namespace App\DTOs\Restaurant;

final readonly class CreateRestaurantDTO
{
    public function __construct(
        public string $name,
        public int $typeId,
        public string $cityName,
        public string $location,
        public string $phoneNumber,
        public float $initialRating,
        public string $openTime,
        public string $closeTime,
        public ?string $description,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['name'],
            (int)$data['type_id'],
            $data['city_name'],
            $data['location'],
            $data['phone_number'],
            (float)$data['initial_rating'],
            $data['open_time'],
            $data['close_time'],
            $data['description'] ?? null,
        );
    }
}
