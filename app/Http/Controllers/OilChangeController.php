<?php

namespace App\Http\Controllers;

use App\Models\OilChange;
use App\Models\Vehicle;
use App\Models\OilType;
use App\Models\OilStock;
use App\Models\SparePart;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OilChangeController extends Controller
{
    /*
|--------------------------------------------------------------------------
| INDEX
|--------------------------------------------------------------------------
*/
public function index(Request $request)
{
    $vehicles = Vehicle::all();

    // جلب السجلات
    $oilChanges = OilChange::with(['vehicle', 'oilType'])->latest()->get();

    // عدادات الحالات الجديدة
    $must_change  = 0; // وجب التغيير
    $soon_change  = 0; // قرب موعد التغيير
    $valid_change = 0; // ساري

    // حساب الحالة لكل سجل
    foreach ($oilChanges as $change) {

        if ($change->expected_change_date) {

            $days = now()->diffInDays(Carbon::parse($change->expected_change_date), false);

            if ($days <= 0) {
                $change->status = 'must';
                $must_change++;
            } elseif ($days <= 7) {
                $change->status = 'soon';
                $soon_change++;
            } else {
                $change->status = 'valid';
                $valid_change++;
            }

        } else {
            $change->status = 'none';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | الفلاتر
    |--------------------------------------------------------------------------
    */

    // فلتر رقم التشغيل
    if ($request->vehicle_id) {
        $oilChanges = $oilChanges->where('vehicle_id', $request->vehicle_id);
    }

    // فلتر حالة الغيار
    if ($request->status) {
        $oilChanges = $oilChanges->filter(function ($item) use ($request) {
            return $item->status == $request->status;
        });
    }

    return view('oil_changes.index', compact(
        'oilChanges',
        'vehicles',
        'must_change',
        'soon_change',
        'valid_change'
    ));
}


/*
|--------------------------------------------------------------------------
| DESTROY  🔥 (تمت إضافتها هنا)
|--------------------------------------------------------------------------
*/
public function destroy($id)
{
    $oilChange = OilChange::findOrFail($id);
    $oilChange->delete();

    return redirect()->route('oil_changes.index')
                     ->with('success', 'تم حذف سجل غيار الزيت بنجاح');
}


/*
|--------------------------------------------------------------------------
| SHOW
|--------------------------------------------------------------------------
*/
public function show(OilChange $oilChange)
{
    $oilChange->load(['vehicle', 'oilType']);
    return view('oil_changes.show', compact('oilChange'));
}


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */
    public function edit(OilChange $oilChange)
    {
        $vehicles  = Vehicle::all();
        $oil_types = OilType::all();

        return view('oil_changes.edit', compact(
            'oilChange',
            'vehicles',
            'oil_types'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $vehicles  = Vehicle::all();
        $oil_types = OilType::all();

        $total_added     = OilStock::where('quantity_liters', '>', 0)->sum('quantity_liters');
        $total_used_raw  = OilStock::where('quantity_liters', '<', 0)->sum('quantity_liters');
        $total_used      = abs($total_used_raw);
        $available_stock = max($total_added - $total_used, 0);
        $low_stock       = $available_stock < 50 ? $available_stock : 0;

        return view('oil_changes.create', compact(
            'vehicles',
            'oil_types',
            'total_added',
            'available_stock',
            'low_stock'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id'           => 'required|exists:vehicles,id',
            'oil_type_id'          => 'required|exists:oil_types,id',
            'mileage_at_change'    => 'required|numeric|min:0',
            'oil_quantity_used'    => 'required|numeric|min:0.1',
            'unit'                 => 'required|in:liter,barrel',
            'date'                 => 'required|date',
            'expected_change_date' => 'nullable|date',
            'cost'                 => 'nullable|numeric|min:0',
        ]);

        $oilType = OilType::find($request->oil_type_id);

        $liters = $request->unit === 'liter'
            ? $request->oil_quantity_used
            : $request->oil_quantity_used * $oilType->liter_per_barrel;

        $total_added     = OilStock::where('quantity_liters', '>', 0)->sum('quantity_liters');
        $total_used_raw  = OilStock::where('quantity_liters', '<', 0)->sum('quantity_liters');
        $total_used      = abs($total_used_raw);
        $available_stock = max($total_added - $total_used, 0);

        if ($liters > $available_stock) {
            return back()->with('error', '⚠ الكمية المطلوبة أكبر من المخزون المتاح')->withInput();
        }

        $oilChange = OilChange::create([
            'vehicle_id'           => $request->vehicle_id,
            'oil_type_id'          => $request->oil_type_id,
            'mileage_at_change'    => $request->mileage_at_change,
            'filter_changed'       => $request->filter_changed,
            'oil_quantity_used'    => $request->oil_quantity_used,
            'unit'                 => $request->unit,
            'oil_quantity_liters'  => $liters,
            'date'                 => $request->date,
            'expected_change_date' => $request->expected_change_date,
            'cost'                 => $request->cost,
            'notes'                => $request->notes,
        ]);

        OilStock::create([
            'oil_type_id'     => $request->oil_type_id,
            'quantity_liters' => -$liters,
            'source'          => 'Oil Change',
            'notes'           => 'خصم تلقائي بسبب عملية غيار زيت رقم ' . $oilChange->id,
        ]);

        if ($request->filter_changed == 1) {

            $filter = SparePart::where('name', 'LIKE', '%filter%')
                               ->orWhere('name', 'LIKE', '%فلتر%')
                               ->first();

            if ($filter && $filter->quantity > 0) {
                $filter->quantity -= 1;
                $filter->save();
            }
        }

        return redirect()->route('oil_changes.index')->with('success', 'تم إضافة غيار الزيت بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, OilChange $oilChange)
    {
        $request->validate([
            'vehicle_id'           => 'required|exists:vehicles,id',
            'oil_type_id'          => 'required|exists:oil_types,id',
            'mileage_at_change'    => 'required|numeric|min:0',
            'oil_quantity_used'    => 'required|numeric|min:0.1',
            'unit'                 => 'required|in:liter,barrel',
            'date'                 => 'required|date',
            'expected_change_date' => 'nullable|date',
            'cost'                 => 'nullable|numeric|min:0',
        ]);

        $oilType = OilType::find($request->oil_type_id);

        $liters = $request->unit === 'liter'
            ? $request->oil_quantity_used
            : $request->oil_quantity_used * $oilType->liter_per_barrel;

        $oilChange->update([
            'vehicle_id'           => $request->vehicle_id,
            'oil_type_id'          => $request->oil_type_id,
            'mileage_at_change'    => $request->mileage_at_change,
            'filter_changed'       => $request->filter_changed,
            'oil_quantity_used'    => $request->oil_quantity_used,
            'unit'                 => $request->unit,
            'oil_quantity_liters'  => $liters,
            'date'                 => $request->date,
            'expected_change_date' => $request->expected_change_date,
            'cost'                 => $request->cost,
            'notes'                => $request->notes,
        ]);

        return redirect()->route('oil_changes.index')->with('success', 'تم تحديث غيار الزيت بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | SETTINGS PAGE
    |--------------------------------------------------------------------------
    */
    public function settings()
    {
        $oil_types = OilType::all();
        $stock     = OilStock::with('oilType')->latest()->get();

        return view('oil_changes.settings', compact('oil_types', 'stock'));
    }

    /*
    |--------------------------------------------------------------------------
    | OIL TYPES CRUD
    |--------------------------------------------------------------------------
    */
    public function oilTypeStore(Request $request)
    {
        OilType::create([
            'name'             => $request->name,
            'liter_per_barrel' => $request->liter_per_barrel,
        ]);

        return redirect()->route('oil_changes.settings')->with('success', 'تم إضافة نوع الزيت');
    }

    public function oilTypeUpdate(Request $request, OilType $oilType)
    {
        $oilType->update([
            'name'             => $request->name,
            'liter_per_barrel' => $request->liter_per_barrel,
        ]);

        return redirect()->route('oil_changes.settings')->with('success', 'تم تحديث نوع الزيت');
    }

    public function oilTypeDestroy(OilType $oilType)
    {
        $oilType->delete();
        return redirect()->route('oil_changes.settings')->with('success', 'تم حذف نوع الزيت');
    }

    /*
    |--------------------------------------------------------------------------
    | OIL STOCK CRUD
    |--------------------------------------------------------------------------
    */
    public function stockStore(Request $request)
    {
        $request->validate([
            'oil_type_id'     => 'required|exists:oil_types,id',
            'quantity_liters' => 'required|numeric|min:1',
            'purchase_cost'   => 'nullable|numeric|min:0',
            'source'          => 'nullable|string|max:255',
            'notes'           => 'nullable|string|max:500',
        ]);

        OilStock::create([
            'oil_type_id'     => $request->oil_type_id,
            'quantity_liters' => $request->quantity_liters,
            'purchase_cost'   => $request->purchase_cost,
            'source'          => $request->source ?? 'Manual Add',
            'notes'           => $request->notes,
        ]);

        return redirect()->route('oil_changes.settings')->with('success', 'تم إضافة المخزون');
    }
}
