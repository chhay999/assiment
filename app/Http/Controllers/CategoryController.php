<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    // List
    public function index()
    {
        $categories = Category::query()->orderBy('name')->get();

        return view('categories.index', [
            'categories' => $categories,
        ]);
    }

    // Show create form
    public function create() {}

    // Save
    public function store() {}

    // Detail
    public function show() {}

    // Show edit form
    public function edit() {}

    // Update info
    public function update() {}

    // Remove
    public function destroy() {}
}
