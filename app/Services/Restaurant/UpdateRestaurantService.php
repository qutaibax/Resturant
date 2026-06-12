<?php

declare(strict_types=1);

namespace App\Services\Restaurant;

use App\DTOs\Restaurant\UpdateRestaurantDTO;
use App\Models\Restaurant;
use App\Repositories\Contracts\RestaurantRepositoryInterface;

final class UpdateRestaurantService
{
    public function __construct(
        private readonly RestaurantRepositoryInterface $restaurantRepository
    ) {
    }

    public function handle(int $id, UpdateRestaurantDTO $dto): Restaurant
    {
        return $this->restaurantRepository->update($id, $dto);
    }
}
