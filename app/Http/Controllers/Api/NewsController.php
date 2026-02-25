<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsRequest;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $news = News::query()
            ->with(['department', 'profession', 'newsType', 'creator'])
            ->when($request->integer('department_id'), fn ($q, $departmentId) => $q->where('department_id', $departmentId))
            ->when($request->integer('profession_id'), fn ($q, $professionId) => $q->where('profession_id', $professionId))
            ->when($request->integer('news_type_id'), fn ($q, $newsTypeId) => $q->where('news_type_id', $newsTypeId))
            ->latest()
            ->paginate(15);

        return response()->json($news);
    }

    public function store(StoreNewsRequest $request): JsonResponse
    {
        $news = News::create($request->validated());

        return response()->json($news->load(['department', 'profession', 'newsType', 'creator']), 201);
    }

    public function show(News $news): JsonResponse
    {
        return response()->json($news->load(['department', 'profession', 'newsType', 'creator']));
    }

    public function update(StoreNewsRequest $request, News $news): JsonResponse
    {
        $news->update($request->validated());

        return response()->json($news->load(['department', 'profession', 'newsType', 'creator']));
    }

    public function destroy(News $news): JsonResponse
    {
        $news->delete();

        return response()->json(status: 204);
    }
}
