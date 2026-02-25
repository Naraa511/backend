<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Models\Department;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    public function index(): JsonResponse
    {
        $departments = Department::with('school')->paginate(15);

        return response()->json($departments);
    }

    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        $department = Department::create($request->validated());

        return response()->json($department->load('school'), 201);
    }

    public function show(Department $department): JsonResponse
    {
        return response()->json($department->load(['school', 'professions']));
    }

    public function update(StoreDepartmentRequest $request, Department $department): JsonResponse
    {
        $department->update($request->validated());

        return response()->json($department->load('school'));
    }

    public function destroy(Department $department): JsonResponse
    {
        $department->delete();

        return response()->json(status: 204);
    }
}
