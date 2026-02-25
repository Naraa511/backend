<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsType;
use App\Models\Role;
use App\Models\School;
use Illuminate\Http\JsonResponse;

class LookupController extends Controller
{
    public function roles(): JsonResponse
    {
        return response()->json(Role::query()->orderBy('role_name')->get());
    }

    public function schools(): JsonResponse
    {
        return response()->json(School::query()->orderBy('school_name')->get());
    }

    public function newsTypes(): JsonResponse
    {
        return response()->json(NewsType::query()->orderBy('news_type_name')->get());
    }
}
