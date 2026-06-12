<?php

namespace App\Repositories\Contracts;

use App\DTOs\Restaurant\CreateRestaurantDTO;
use App\DTOs\Restaurant\UpdateRestaurantDTO;
use App\Models\Restaurant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RestaurantRepositoryInterface
{
    public function create(
        CreateRestaurantDTO $dto
    ): Restaurant;

    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Restaurant;

    public function update(int $id, UpdateRestaurantDTO $dto): Restaurant;

    public function delete(int $id): bool;
}
