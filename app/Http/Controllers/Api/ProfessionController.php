<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProfessionRequest;
use App\Models\Profession;
use Illuminate\Http\JsonResponse;

class ProfessionController extends Controller
{
    public function index(): JsonResponse
    {
        $professions = Profession::with('department')->paginate(15);

        return response()->json($professions);
    }

    public function store(StoreProfessionRequest $request): JsonResponse
    {
        $profession = Profession::create($request->validated());

        return response()->json($profession->load('department'), 201);
    }

    public function show(Profession $profession): JsonResponse
    {
        return response()->json($profession->load('department'));
    }

    public function update(StoreProfessionRequest $request, Profession $profession): JsonResponse
    {
        $profession->update($request->validated());

        return response()->json($profession->load('department'));
    }

    public function destroy(Profession $profession): JsonResponse
    {
        $profession->delete();

        return response()->json(status: 204);
    }
}
