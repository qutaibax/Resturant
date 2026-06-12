<?php

namespace App\Services\Restaurant;

use App\DTOs\Restaurant\CreateRestaurantDTO;
use App\Models\Restaurant;
use App\Repositories\Contracts\RestaurantRepositoryInterface;

class CreateRestaurantService
{
    public function __construct(
        private readonly RestaurantRepositoryInterface $restaurantRepository
    ) {}

    public function handle(CreateRestaurantDTO $dto): Restaurant
    {
        return $this->restaurantRepository->create($dto);
    }
}
