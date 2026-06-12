<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DTOs\Restaurant\CreateRestaurantDTO;
use App\DTOs\Restaurant\UpdateRestaurantDTO;
use App\Http\Requests\Restaurant\StoreRestaurantRequest;
use App\Http\Requests\Restaurant\UpdateRestaurantRequest;
use App\Services\Restaurant\CreateRestaurantService;
use App\Services\Restaurant\ReadRestaurantService;
use App\Services\Restaurant\UpdateRestaurantService;
use App\Services\Restaurant\DeleteRestaurantService;
use Illuminate\Http\JsonResponse;

class RestaurantController extends Controller
{
    //
    public function __construct(
        private readonly CreateRestaurantService $createRestaurantService,
        private readonly ReadRestaurantService $readRestaurantService,
        private readonly UpdateRestaurantService $updateRestaurantService,
        private readonly DeleteRestaurantService $deleteRestaurantService
    ) {}

    public function store(StoreRestaurantRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $dto = CreateRestaurantDTO::fromArray($validated);

        $restaurant = $this->createRestaurantService->handle($dto);

        return response()->json([
            'success' => true,
            'message' => 'Restaurant created successfully.',
            'data' => $restaurant,
        ], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['type_id', 'city_name']);
        $perPage = (int) $request->query('per_page', 15);

        $paginator = $this->readRestaurantService->list($filters, $perPage);

        return response()->json([
            'success' => true,
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $restaurant = $this->readRestaurantService->show($id);

        if ($restaurant === null) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurant not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $restaurant,
        ]);
    }

    public function update(UpdateRestaurantRequest $request, int $id): JsonResponse
    {
        $validated = $request->validated();

        $dto = UpdateRestaurantDTO::fromArray($validated);

        $restaurant = $this->updateRestaurantService->handle($id, $dto);

        return response()->json([
            'success' => true,
            'message' => 'Restaurant updated successfully.',
            'data' => $restaurant,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->deleteRestaurantService->handle($id);

        if (! $deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete restaurant.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Restaurant deleted successfully.',
        ]);
    }
}
