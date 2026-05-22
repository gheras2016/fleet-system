<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Vehicle;
use App\Models\SparePart;
use App\Models\MaintenanceSparePart;
use App\Models\MaintenanceAttachment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MaintenanceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | عرض جميع سجلات الصيانة + الفلاتر
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = Maintenance::with('vehicle');

        // ============================
        // فلتر الرقم التشغيلي
        // ============================
        if ($request->operational_number) {
            $query->whereHas('vehicle', function ($q) use ($request) {
                $q->where('operational_number', $request->operational_number);
            });
        }

        // ============================
        // فلتر حالة الصيانة
        // ============================
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // ============================
        // فلتر نوع الصيانة
        // ============================
        if ($request->type) {
            $query->where('type', $request->type);
        }

        // ============================
        // جلب النتائج
        // ============================
        $maintenances = $query->latest()->get();

        // ============================
        // الإحصائيات
        // ============================
        $total_count       = $maintenances->count();
        $open_count        = $maintenances->where('status', 'open')->count();
        $in_progress_count = $maintenances->where('status', 'in_progress')->count();
        $closed_count      = $maintenances->where('status', 'closed')->count();
        $internal_count    = $maintenances->where('type', 'internal')->count();
        $external_count    = $maintenances->where('type', 'external')->count();

        // ============================
        // بيانات الفلاتر (Dropdown)
        // ============================
        $operationalNumbers = Vehicle::select('operational_number')->distinct()->pluck('operational_number');

        return view('maintenances.index', compact(
            'maintenances',
            'total_count',
            'open_count',
            'in_progress_count',
            'closed_count',
            'internal_count',
            'external_count',
            'operationalNumbers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة إنشاء صيانة جديدة
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $vehicles   = Vehicle::all();
        $spareParts = SparePart::all();

        return view('maintenances.create', compact('vehicles', 'spareParts'));
    }

    /*
    |--------------------------------------------------------------------------
    | حفظ الصيانة الجديدة
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        if ($request->type === 'Internal') {
            $request['labor_cost'] = 0;
        }

        $maintenance = Maintenance::create($request->except(['spare_parts', 'attachments']));

        $sparePartsCost = 0;

        foreach ($request->input('spare_parts', []) as $part) {

            if (!is_array($part)) continue;

            $qty   = $part['quantity_used'] ?? 0;
            $price = $part['unit_price'] ?? 0;
            $total = $qty * $price;

            $sparePartsCost += $total;

            MaintenanceSparePart::create([
                'maintenance_id' => $maintenance->id,
                'spare_part_id'  => $part['spare_part_id'] ?: null,
                'external_name'  => $part['external_name'] ?: null,
                'quantity_used'  => $qty,
                'unit_price'     => $price,
                'total_price'    => $total,
                'source_type'    => $part['source_type'] ?? 'stock',
            ]);

            if (!empty($part['spare_part_id']) && $part['source_type'] === 'stock') {
                SparePart::where('id', $part['spare_part_id'])
                    ->decrement('quantity', $qty);
            }
        }

        $maintenance->spare_parts_cost = $sparePartsCost;
        $maintenance->total_cost       = $sparePartsCost + ($maintenance->labor_cost ?? 0);
        $maintenance->save();

        $this->uploadAttachments($request, $maintenance->id);

        return redirect()->route('maintenances.index');
    }

    /*
    |--------------------------------------------------------------------------
    | عرض تفاصيل الصيانة
    |--------------------------------------------------------------------------
    */
    public function show(Maintenance $maintenance)
    {
        return view('maintenances.show', compact('maintenance'));
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة تعديل الصيانة
    |--------------------------------------------------------------------------
    */
    public function edit(Maintenance $maintenance)
    {
        $vehicles   = Vehicle::all();
        $spareParts = SparePart::all();

        return view('maintenances.edit', compact('maintenance', 'vehicles', 'spareParts'));
    }

    /*
    |--------------------------------------------------------------------------
    | تحديث الصيانة
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Maintenance $maintenance)
    {
        if ($request->type === 'Internal') {
            $request['labor_cost'] = 0;
        }

        $maintenance->update($request->except(['spare_parts', 'attachments']));

        if ($request->status === 'closed' && !$maintenance->completed_at) {
            $maintenance->completed_at = now();
        }

        // إعادة المخزون القديم
        $oldParts = MaintenanceSparePart::where('maintenance_id', $maintenance->id)->get();

        foreach ($oldParts as $old) {
            if ($old->spare_part_id && $old->source_type === 'stock') {
                SparePart::where('id', $old->spare_part_id)
                    ->increment('quantity', $old->quantity_used);
            }
        }

        MaintenanceSparePart::where('maintenance_id', $maintenance->id)->delete();

        $sparePartsCost = 0;

        foreach ($request->input('spare_parts', []) as $part) {

            if (!is_array($part)) continue;

            $qty   = $part['quantity_used'] ?? 0;
            $price = $part['unit_price'] ?? 0;
            $total = $qty * $price;

            $sparePartsCost += $total;

            MaintenanceSparePart::create([
                'maintenance_id' => $maintenance->id,
                'spare_part_id'  => $part['spare_part_id'] ?: null,
                'external_name'  => $part['external_name'] ?: null,
                'quantity_used'  => $qty,
                'unit_price'     => $price,
                'total_price'    => $total,
                'source_type'    => $part['source_type'] ?? 'stock',
            ]);

            if (!empty($part['spare_part_id']) && $part['source_type'] === 'stock') {
                SparePart::where('id', $part['spare_part_id'])
                    ->decrement('quantity', $qty);
            }
        }

        $maintenance->spare_parts_cost = $sparePartsCost;
        $maintenance->total_cost       = $sparePartsCost + ($maintenance->labor_cost ?? 0);
        $maintenance->save();

        $this->uploadAttachments($request, $maintenance->id);

        return redirect()->route('maintenances.index');
    }

    /*
    |--------------------------------------------------------------------------
    | حذف الصيانة
    |--------------------------------------------------------------------------
    */
    public function destroy(Maintenance $maintenance)
    {
        $maintenance->delete();
        return redirect()->route('maintenances.index');
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة الطباعة
    |--------------------------------------------------------------------------
    */
    public function print(Maintenance $maintenance)
    {
        return view('maintenances.print', compact('maintenance'));
    }

    /*
    |--------------------------------------------------------------------------
    | تصدير PDF
    |--------------------------------------------------------------------------
    */
    public function pdf(Maintenance $maintenance)
    {
        $pdf = Pdf::loadView('maintenances.print', compact('maintenance'))
                  ->setPaper('A4', 'portrait');

        return $pdf->download('maintenance_' . $maintenance->id . '.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | رفع المرفقات
    |--------------------------------------------------------------------------
    */
    private function uploadAttachments(Request $request, $maintenanceId)
    {
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {

                $name = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads'), $name);

                MaintenanceAttachment::create([
                    'maintenance_id' => $maintenanceId,
                    'file_name'      => $name,
                    'file_path'      => 'uploads/' . $name,
                ]);
            }
        }
    }
}
