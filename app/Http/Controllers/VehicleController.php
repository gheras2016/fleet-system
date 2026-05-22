<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\Branch;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// ⭐ الاستيراد
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\VehiclesImport;

class VehicleController extends Controller
{
    /**
     * ⭐ صفحة استعلام الباصات (التي تستخدمها في عرض السعة والمتبقي)
     */
    public function vehiclesReport(Request $request)
    {
        // ⭐ تحديد نوع الرحلة (افتراضي: ذهاب)
        $tripType = $request->trip_type ?? 'go';

        // ⭐ منطق أنواع الرحلات
        $types = $tripType === 'return'
            ? ['return', 'both']
            : ['go', 'both'];

        // ⭐ جلب الباصات مع عدّ الطلاب النشطين حسب نوع الرحلة
        $vehicles = Vehicle::with(['driver', 'students'])
            ->withCount([
                'students as active_students_count' => function ($q) use ($types) {
                    $q->where('status', 'active')
                      ->whereIn('pivot.type', $types);
                }
            ])
            ->when($request->district, function ($q) use ($request) {
                $q->whereHas('students', function ($s) use ($request) {
                    $s->where('district', $request->district);
                });
            })
            ->when($request->driver_id, function ($q) use ($request) {
                $q->where('driver_id', $request->driver_id);
            })
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->get();

        // ⭐ جلب الفلاتر
        $drivers = Driver::all();
        $districts = Vehicle::with('students')
            ->get()
            ->pluck('students')
            ->flatten()
            ->pluck('district')
            ->filter()
            ->unique()
            ->values();

        return view('students.vehiclesReport', compact(
            'vehicles',
            'drivers',
            'districts',
            'tripType'
        ));
    }

    /**
     * باقي دوال الكنترولر كما هي بدون تغيير
     */

    public function index(Request $request)
    {
        $query = Vehicle::with(['driver', 'branch']);

        if ($request->operational_number) {
            $query->where('operational_number', $request->operational_number);
        }

        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->driver) {
            $query->where('driver_id', $request->driver);
        }

        if ($request->status_scope) {

            $query->where(function ($q) use ($request) {

                $expired = fn($col) => $q->orWhereDate($col, '<=', now());
                $soon    = fn($col) => $q->orWhereBetween($col, [now(), now()->addDays(60)]);
                $valid   = fn($col) => $q->orWhereDate($col, '>', now()->addDays(60));

                if ($request->status_scope == 'expired') {
                    $expired('license_expiry_date');
                    $expired('insurance_expiry');
                    $expired('periodic_inspection');
                    $expired('operation_card_expiry');
                }

                if ($request->status_scope == 'soon') {
                    $soon('license_expiry_date');
                    $soon('insurance_expiry');
                    $soon('periodic_inspection');
                    $soon('operation_card_expiry');
                }

                if ($request->status_scope == 'valid') {
                    $valid('license_expiry_date');
                    $valid('insurance_expiry');
                    $valid('periodic_inspection');
                    $valid('operation_card_expiry');
                }
            });
        }

        $vehicles   = $query->get();
        $drivers    = Driver::all();
        $branches   = Branch::all();
        $operationalNumbers = Vehicle::select('operational_number')->distinct()->pluck('operational_number');

        return view('vehicles.index', compact(
            'vehicles',
            'drivers',
            'branches',
            'operationalNumbers'
        ));
    }

    public function import(Request $request)
    {
        session()->forget(['import_errors', 'import_success', 'import_duplicates']);

        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new VehiclesImport, $request->file('file'));

        $success = session('import_success', 0);
        $duplicates = session('import_duplicates', 0);

        $message = "تم استيراد الملف بنجاح.<br>"
                 . "✔ السجلات المستوردة: <strong>$success</strong><br>"
                 . "✖ السجلات المكررة: <strong>$duplicates</strong>";

        return back()->with('success', $message);
    }

    public function create()
    {
        $drivers = Driver::all();
        $branches = Branch::all();

        return view('vehicles.create', compact('drivers', 'branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plate_number'          => 'nullable|string|max:50|unique:vehicles,plate_number',

            'model'                 => 'required|string|max:100',
            'year'                  => 'nullable|integer',
            'chassis_number'        => 'nullable|string|max:100',
            'license_number'        => 'nullable|string|max:100',
            'license_expiry_date'   => 'nullable|date',
            'current_mileage'       => 'nullable|integer',
            'purchase_date'         => 'nullable|date',
            'status'                => 'required|string',
            'driver_id'             => 'nullable|exists:drivers,id',

            'operational_number'    => 'nullable|string|max:100',
            'periodic_inspection'   => 'nullable|date',
            'insurance_expiry'      => 'nullable|date',
            'operation_card_expiry' => 'nullable|date',

            'branch_id'             => 'required|exists:branches,id',

            'attachments.*'         => 'nullable|file|max:10240',
        ]);

        $vehicle = Vehicle::create($validated);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {

                $path = $file->store('documents', 'public');

                Document::create([
                    'title'      => $file->getClientOriginalName(),
                    'type'       => 'vehicle',
                    'related_id' => $vehicle->id,
                    'file_path'  => $path,
                    'notes'      => null,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        return redirect()->route('vehicles.index')
            ->with('success', 'تم إضافة المركبة بنجاح');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['driver', 'branch', 'documents']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $vehicle->load('documents');

        $drivers = Driver::all();
        $branches = Branch::all();

        return view('vehicles.edit', compact('vehicle', 'drivers', 'branches'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'plate_number'          => 'nullable|string|max:50|unique:vehicles,plate_number,' . $vehicle->id,

            'model'                 => 'required|string|max:100',
            'year'                  => 'nullable|integer',
            'chassis_number'        => 'nullable|string|max:100',
            'license_number'        => 'nullable|string|max:100',
            'license_expiry_date'   => 'nullable|date',
            'current_mileage'       => 'nullable|integer',
            'purchase_date'         => 'nullable|date',
            'status'                => 'required|string',
            'driver_id'             => 'nullable|exists:drivers,id',

            'operational_number'    => 'nullable|string|max:100',
            'periodic_inspection'   => 'nullable|date',
            'insurance_expiry'      => 'nullable|date',
            'operation_card_expiry' => 'nullable|date',

            'branch_id'             => 'required|exists:branches,id',

            'attachments.*'         => 'nullable|file|max:10240',
        ]);

        $vehicle->update($validated);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {

                $path = $file->store('documents', 'public');

                Document::create([
                    'title'      => $file->getClientOriginalName(),
                    'type'       => 'vehicle',
                    'related_id' => $vehicle->id,
                    'file_path'  => $path,
                    'notes'      => null,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        return redirect()->route('vehicles.edit', $vehicle->id)
            ->with('success', 'تم تحديث بيانات المركبة بنجاح');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return redirect()->route('vehicles.index')
            ->with('success', 'تم حذف المركبة بنجاح');
    }
}
