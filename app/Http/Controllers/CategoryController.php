<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index()
    {
        $categories = category::all();
        return view('category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);


    Category::create([
        'name' => $request->name,
        'description' => $request->description,
    ]);

    return redirect()->route('category.index')->with('success', 'Category created successfully');
}

    /**
     * Display the specified resource.
     */
    public function show(category $category)
    {
        return view('category.show',compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        return view('category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category)
    {

          $validated = $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    $category->name = $validated['name'];
    $category->description = $validated['description'];
    // $category->status = $request->has('status') ? 1 : 0;
    $category->save();

    return redirect()->route('category.index')->with('success', 'Category updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Category $category)
{
    $category->delete();
    return redirect()->route('category.index')->with('status', 'Category deleted successfully!');
}

}
