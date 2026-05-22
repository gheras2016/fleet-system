<?php

namespace App\Http\Controllers;

use App\Models\SparePartCategory;
use Illuminate\Http\Request;

class SparePartCategoryController extends Controller
{
    public function index()
    {
        $categories = SparePartCategory::orderBy('id')->get();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:spare_part_categories,name'
        ]);

        SparePartCategory::create([
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'تم إضافة التصنيف بنجاح');
    }

    public function update(Request $request, SparePartCategory $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:spare_part_categories,name,' . $category->id
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()->route('categories.index')->with('success', 'تم تعديل التصنيف بنجاح');
    }

    public function destroy(SparePartCategory $category)
    {
        $category->delete();

        return redirect()->back()->with('success', 'تم حذف التصنيف بنجاح');
    }
}
