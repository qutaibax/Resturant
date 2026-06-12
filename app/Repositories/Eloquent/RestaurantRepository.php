<?php

namespace App\Repositories\Eloquent;

use App\DTOs\Restaurant\CreateRestaurantDTO;
use App\DTOs\Restaurant\UpdateRestaurantDTO;
use App\Models\Restaurant;
use App\Repositories\Contracts\RestaurantRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RestaurantRepository implements RestaurantRepositoryInterface
{
    public function create(CreateRestaurantDTO $dto): Restaurant {
        return Restaurant::create([
            'name' => $dto->name,
            'type_id' => $dto->typeId,
            'city_name' => $dto->cityName,
            'location' => $dto->location,
            'phone_number' => $dto->phoneNumber,
            'initial_rating' => $dto->initialRating,
            'open_time' => $dto->openTime,
            'close_time' => $dto->closeTime,
            'description' => $dto->description,
        ]);
    }

    public function all(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Restaurant::query();

        if (isset($filters['type_id'])) {
            $query->where('type_id', (int) $filters['type_id']);
        }

        if (isset($filters['city_name'])) {
            $query->where('city_name', $filters['city_name']);
        }

        return $query->paginate($perPage);
    }

    public function find(int $id): ?Restaurant
    {
        return Restaurant::find($id);
    }

    public function update(int $id, UpdateRestaurantDTO $dto): Restaurant
    {
        $restaurant = Restaurant::findOrFail($id);

        $data = $dto->toArray();

        $restaurant->update($data);

        return $restaurant->refresh();
    }

    public function delete(int $id): bool
    {
        $restaurant = Restaurant::findOrFail($id);

        return (bool) $restaurant->delete();
    }
}
