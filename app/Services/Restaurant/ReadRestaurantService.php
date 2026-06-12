<?php

declare(strict_types=1);

namespace App\Services\Restaurant;

use App\Models\Restaurant;
use App\Repositories\Contracts\RestaurantRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class ReadRestaurantService
{
    public function __construct(
        private readonly RestaurantRepositoryInterface $restaurantRepository
    ) {
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->restaurantRepository->all($filters, $perPage);
    }

    public function show(int $id): ?Restaurant
    {
        return $this->restaurantRepository->find($id);
    }
}
