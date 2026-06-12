<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\JsonResponse;

class TypeController extends Controller
{
    public function index(): JsonResponse
    {
        $types = Type::query()->select(['id', 'name'])->get();

        return response()->json([
            'success' => true,
            'message' => 'Types retrieved successfully.',
            'data' => $types,
        ]);
    }
}
