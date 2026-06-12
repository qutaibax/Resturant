<?php

declare(strict_types=1);

namespace App\Services\Restaurant;

use App\Repositories\Contracts\RestaurantRepositoryInterface;

final class DeleteRestaurantService
{
    public function __construct(
        private readonly RestaurantRepositoryInterface $restaurantRepository
    ) {
    }

    public function handle(int $id): bool
    {
        return $this->restaurantRepository->delete($id);
    }
}
