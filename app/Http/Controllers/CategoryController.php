<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;

class CategoryController extends Controller {
 public function index() { return CategoryResource::collection(Category::query()->get()); }
 public function store(Request $request) { $data=$request->validate(['name'=>'required|string|max:255|unique:categories,name','description'=>'nullable|string']);   $category=Category::create($data); return (new CategoryResource($category))->response()->setStatusCode(201); }
 public function show(Category $category) { return new CategoryResource($category); }
 public function update(Request $request, Category $category) { $data=$request->validate(['name'=>'sometimes|required|string|max:255|unique:categories,name,'. $category->id,'description'=>'nullable|string']);   $category->update($data); return new CategoryResource($category->refresh()); }
 public function destroy(Category $category) { $category->delete(); return response()->noContent(); }
}
