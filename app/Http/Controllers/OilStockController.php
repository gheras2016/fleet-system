<?php

namespace App\Http\Controllers;

use App\Models\OilStock;
use Illuminate\Http\Request;

class OilStockController extends Controller
{
    /**
     * تخزين عملية إضافة مخزون جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'oil_type_id'      => 'required|exists:oil_types,id',
            'quantity_liters'  => 'required|numeric|min:1',
            'purchase_cost'    => 'nullable|numeric|min:0',
            'source'           => 'nullable|string|max:255',
            'notes'            => 'nullable|string|max:500',
        ]);

        OilStock::create([
            'oil_type_id'     => $request->oil_type_id,
            'quantity_liters' => $request->quantity_liters,
            'purchase_cost'   => $request->purchase_cost,
            'total_cost'      => $request->purchase_cost, // ← أهم تعديل
            'source'          => $request->source,
            'notes'           => $request->notes,
        ]);

        return back()->with('success', 'تمت إضافة المخزون بنجاح');
    }

    /**
     * تحديث بيانات المخزون
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'oil_type_id'      => 'required|exists:oil_types,id',
            'quantity_liters'  => 'required|numeric|min:0',
            'purchase_cost'    => 'nullable|numeric|min:0',
            'source'           => 'nullable|string|max:255',
            'notes'            => 'nullable|string|max:500',
        ]);

        $stock = OilStock::findOrFail($id);

        $stock->update([
            'oil_type_id'     => $request->oil_type_id,
            'quantity_liters' => $request->quantity_liters,
            'purchase_cost'   => $request->purchase_cost,
            'total_cost'      => $request->purchase_cost, // ← نفس التعديل
            'source'          => $request->source,
            'notes'           => $request->notes,
        ]);

        return back()->with('success', 'تم تحديث المخزون بنجاح');
    }

    /**
     * حذف سجل مخزون
     */
    public function destroy($id)
    {
        OilStock::findOrFail($id)->delete();

        return back()->with('success', 'تم حذف السجل بنجاح');
    }
}
