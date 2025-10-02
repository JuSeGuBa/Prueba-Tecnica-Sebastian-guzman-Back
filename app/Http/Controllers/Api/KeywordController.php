<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Keyword;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class KeywordController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Keyword::orderBy('name')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:keywords,name',
        ]);

        $keyword = Keyword::create($data);
        return response()->json($keyword, 201);
    }
}
