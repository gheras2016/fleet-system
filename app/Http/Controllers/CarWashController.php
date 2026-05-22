<?php

namespace App\Http\Controllers;

use App\Models\CarWash;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class CarWashController extends Controller
{
    public function index()
    {
        $washes = CarWash::with('vehicle')->orderBy('date', 'desc')->get();

        // حساب التذاكر (متأخر – قريب – مكتمل)
        $late_count = 0;
        $soon_count = 0;
        $completed_count = 0;

        foreach ($washes as $wash) {
            $days = now()->diffInDays($wash->date);

            if ($days >= 14) {
                $late_count++;
            } elseif ($days >= 10) {
                $soon_count++;
            } else {
                $completed_count++;
            }
        }

        return view('car_washes.index', compact(
            'washes',
            'late_count',
            'soon_count',
            'completed_count'
        ));
    }

    public function create()
    {
        $vehicles = Vehicle::orderBy('plate_number')->get();
        return view('car_washes.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required',
            'date'       => 'required|date',
            'type'       => 'required',
            'cost'       => 'nullable|numeric|min:0',
            'notes'      => 'nullable|string',
        ]);

        CarWash::create($request->all());

        return redirect()->route('car_washes.index')
            ->with('success', 'تم إضافة عملية الغسيل بنجاح');
    }

    public function show($id)
    {
        $wash = CarWash::with('vehicle')->findOrFail($id);
        return view('car_washes.show', compact('wash'));
    }

    public function edit($id)
    {
        $wash = CarWash::findOrFail($id);
        $vehicles = Vehicle::orderBy('plate_number')->get();

        return view('car_washes.edit', compact('wash', 'vehicles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'vehicle_id' => 'required',
            'date'       => 'required|date',
            'type'       => 'required',
            'cost'       => 'nullable|numeric|min:0',
            'notes'      => 'nullable|string',
        ]);

        $wash = CarWash::findOrFail($id);
        $wash->update($request->all());

        return redirect()->route('car_washes.index')
            ->with('success', 'تم تحديث عملية الغسيل بنجاح');
    }

    public function destroy($id)
    {
        CarWash::findOrFail($id)->delete();

        return redirect()->route('car_washes.index')
            ->with('success', 'تم حذف السجل');
    }

    public function duplicate($id)
    {
        $wash = CarWash::findOrFail($id);
        $new = $wash->replicate();
        $new->save();

        return redirect()->route('car_washes.index')
            ->with('success', 'تم نسخ السجل بنجاح');
    }
}
