<?php

namespace App\Http\Controllers;

use App\Models\SparePart;
use App\Models\SparePartCategory;
use Illuminate\Http\Request;

class SparePartController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $spareParts = SparePart::when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('part_number', 'like', "%$search%");
            })
            ->orderBy('name')
            ->get();

        // بطاقات الـ Dashboard
        $totalParts      = SparePart::count();
        $lowStock        = SparePart::whereColumn('quantity', '<=', 'min_quantity')->count();
        $totalValue      = SparePart::sum('total_value');
        $categoriesCount = SparePartCategory::count();
        $goodStock       = SparePart::whereColumn('quantity', '>', 'min_quantity')->count();

        return view('spare_parts.index', compact(
            'spareParts',
            'search',
            'totalParts',
            'lowStock',
            'totalValue',
            'categoriesCount',
            'goodStock'
        ));
    }

    public function create()
    {
        $categories = SparePartCategory::orderBy('name')->get();
        return view('spare_parts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'part_number'  => 'nullable|string|max:255|unique:spare_parts,part_number',
            'category_id'  => 'nullable|exists:spare_part_categories,id',
            'quantity'     => 'required|integer|min:0',
            'min_quantity' => 'nullable|integer|min:0',
            'unit_price'   => 'required|numeric|min:0',
            'location'     => 'nullable|string|max:255',
        ]);

        // حساب القيمة الإجمالية
        $validated['total_value'] = $validated['quantity'] * $validated['unit_price'];

        SparePart::create($validated);

        return redirect()
            ->route('spare_parts.index')
            ->with('success', 'تم إضافة قطعة الغيار بنجاح');
    }

    public function show(SparePart $sparePart)
    {
        return view('spare_parts.show', compact('sparePart'));
    }

    public function edit(SparePart $sparePart)
    {
        $categories = SparePartCategory::orderBy('name')->get();
        return view('spare_parts.edit', compact('sparePart', 'categories'));
    }

    public function update(Request $request, SparePart $sparePart)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'part_number'  => 'nullable|string|max:255|unique:spare_parts,part_number,' . $sparePart->id,
            'category_id'  => 'nullable|exists:spare_part_categories,id',
            'quantity'     => 'required|integer|min:0',
            'min_quantity' => 'nullable|integer|min:0',
            'unit_price'   => 'required|numeric|min:0',
            'location'     => 'nullable|string|max:255',
        ]);

        // تحديث القيمة الإجمالية
        $validated['total_value'] = $validated['quantity'] * $validated['unit_price'];

        $sparePart->update($validated);

        return redirect()
            ->route('spare_parts.index')
            ->with('success', 'تم تحديث بيانات قطعة الغيار بنجاح');
    }

    public function destroy(SparePart $sparePart)
    {
        $sparePart->delete();

        return redirect()
            ->route('spare_parts.index')
            ->with('success', 'تم حذف قطعة الغيار بنجاح');
    }
}
