<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\CategoryResource;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::whereHas('articles', function ($query) {
            $query->published();
        })->orderBy('name')->get();

        return CategoryResource::collection($categories);
    }
}