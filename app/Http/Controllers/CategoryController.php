<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $categories = $user->categories;
        

        return view('user.category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = validate($request->all(), [
            'name' => ['required', 'string', 'max:100'],
        ]);
        $user = auth()->user();

        //dd($user->id, $validated);
        
        $category = Category::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
        ]);
        //dd($category);
    
        if ($category) {
            alert(__('It is saved!'));
            return redirect()->route('user.category');
        } else {
            alert(__('Failed to save.'));
            return redirect()->back()->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $categoryToEdit)
    {
        $user = auth()->user();
        $categories = $user->categories;
        // dd($categoryToEdit);
        return view('user.category.index', compact('categoryToEdit', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //
    }
}
