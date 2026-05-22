<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Document;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

// ⭐ إضافات الاستيراد
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DriversImport;

class DriverController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | حماية الكنترولر
    |--------------------------------------------------------------------------
    */
    public function __construct()
    {
        $this->middleware('role:admin,supervisor,employee')->only(['index', 'show']);
        $this->middleware('role:admin,supervisor')->only(['create', 'store', 'edit', 'update', 'import']);
        $this->middleware('role:admin')->only(['destroy']);
    }

    /**
     * ⭐ استيراد بيانات السائقين من Excel
     */
    public function import(Request $request)
    {
        // تصفير العدادات قبل الاستيراد
        session()->forget(['import_errors', 'import_success', 'import_duplicates']);

        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new DriversImport, $request->file('file'));

        // تجهيز رسالة للمستخدم
        $success = session('import_success', 0);
        $duplicates = session('import_duplicates', 0);

        $message = "تم استيراد الملف بنجاح.<br>"
                 . "✔ السجلات المستوردة: <strong>$success</strong><br>"
                 . "✖ السجلات المكررة: <strong>$duplicates</strong>";

        return back()->with('success', $message);
    }

    /**
     * عرض قائمة السائقين
     */
    public function index(Request $request)
    {
        $query = Driver::query();

        if ($request->name) {
            $query->where('name', $request->name);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->from) {
            $query->whereDate('join_date', '>=', $request->from);
        }

        if ($request->to) {
            $query->whereDate('join_date', '<=', $request->to);
        }

        $drivers = $query->get();

        $allNames = Driver::pluck('name')->unique();

        // ============================
        // حساب الحالات اللونية
        // ============================
        $drivers = $drivers->map(function ($driver) {

            // حالة الرخصة
            if ($driver->license_expiry_date) {
                $licenseDays = now()->diffInDays(Carbon::parse($driver->license_expiry_date), false);

                if ($licenseDays <= 0) {
                    $driver->licenseColor  = '#dc3545';
                    $driver->licenseStatus = 'منتهية';
                } elseif ($licenseDays <= 30) {
                    $driver->licenseColor  = '#fd7e14';
                    $driver->licenseStatus = 'أوشكت ';
                } else {
                    $driver->licenseColor  = '#198754';
                    $driver->licenseStatus = 'سارية';
                }
            } else {
                $driver->licenseColor  = '#6c757d';
                $driver->licenseStatus = 'غير محددة';
            }

            // حالة الهوية
            if ($driver->id_expiry_date) {
                $idDays = now()->diffInDays(Carbon::parse($driver->id_expiry_date), false);

                if ($idDays <= 0) {
                    $driver->idColor  = '#dc3545';
                    $driver->idStatus = 'منتهية';
                } elseif ($idDays <= 60) {
                    $driver->idColor  = '#fd7e14';
                    $driver->idStatus = 'أوشكت ';
                } else {
                    $driver->idColor  = '#198754';
                    $driver->idStatus = 'سارية';
                }
            } else {
                $driver->idColor  = '#6c757d';
                $driver->idStatus = 'غير محددة';
            }

            // بطاقة التشغيل
            if ($driver->operation_card_expiry) {
                $opDays = now()->diffInDays(Carbon::parse($driver->operation_card_expiry), false);

                if ($opDays <= 0) {
                    $driver->operationColor  = '#dc3545';
                    $driver->operationStatus = 'منتهية';
                } elseif ($opDays <= 60) {
                    $driver->operationColor  = '#fd7e14';
                    $driver->operationStatus = 'أوشكت ';
                } else {
                    $driver->operationColor  = '#198754';
                    $driver->operationStatus = 'سارية';
                }
            } else {
                $driver->operationColor  = '#6c757d';
                $driver->operationStatus = 'غير محددة';
            }

            // حالة الوثائق العامة
            if ($driver->idStatus == 'منتهية' || $driver->operationStatus == 'منتهية') {
                $driver->docStatus = 'منتهية';
            } elseif ($driver->idStatus == 'أوشكت ' || $driver->operationStatus == 'أوشكت ') {
                $driver->docStatus = 'أوشكت';
            } else {
                $driver->docStatus = 'سارية';
            }

            return $driver;
        });

        if ($request->doc_status) {
            $drivers = $drivers->filter(function ($driver) use ($request) {
                return $driver->docStatus == $request->doc_status;
            });
        }

        $expired_count = $drivers->where('licenseStatus', 'منتهية')->count();
        $soon_count    = $drivers->where('licenseStatus', 'أوشكت ')->count();
        $valid_count   = $drivers->where('licenseStatus', 'سارية')->count();

        $expired_id = $drivers->where('idStatus', 'منتهية')->count();
        $soon_id    = $drivers->where('idStatus', 'أوشكت ى الانتهاء')->count();
        $valid_id   = $drivers->where('idStatus', 'سارية')->count();

        return view('drivers.index', compact(
            'drivers',
            'expired_count',
            'soon_count',
            'valid_count',
            'expired_id',
            'soon_id',
            'valid_id',
            'allNames'
        ));
    }

    /**
     * صفحة إنشاء سائق جديد
     */
    public function create()
    {
        return view('drivers.create');
    }

    /**
     * حفظ بيانات السائق الجديد + حفظ المرفقات
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => 'required',
            'phone'                 => 'nullable',
            'id_number'             => 'required|unique:drivers',
            'id_expiry_date'        => 'nullable|date',
            'license_number'        => 'nullable',
            'license_expiry_date'   => 'nullable|date',
            'operation_card_expiry' => 'nullable|date',
            'driver_image'          => 'nullable|image',
            'nationality'           => 'nullable',
            'birth_date'            => 'nullable|date',
            'join_date'             => 'nullable|date',
            'status'                => 'required',
            'notes'                 => 'nullable',

            'attachments.*'         => 'nullable|file|max:10240',
        ]);

        if ($request->hasFile('driver_image')) {
            $imageName = time() . '.' . $request->driver_image->extension();
            $request->driver_image->move(public_path(), $imageName);
            $data['driver_image'] = $imageName;
        }

        $driver = Driver::create($data);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {

                $path = $file->store('documents', 'public');

                Document::create([
                    'title'      => $file->getClientOriginalName(),
                    'type'       => 'driver',
                    'related_id' => $driver->id,
                    'file_path'  => $path,
                    'notes'      => null,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        return redirect()->route('drivers.index')->with('success', 'تم إضافة السائق بنجاح');
    }

    /**
     * عرض تفاصيل السائق
     */
    public function show(Driver $driver)
    {
        $driver->load('documents');
        return view('drivers.show', compact('driver'));
    }

    /**
     * صفحة تعديل بيانات السائق
     */
    public function edit(Driver $driver)
    {
        $driver->load('documents');
        return view('drivers.edit', compact('driver'));
    }

    /**
     * تحديث بيانات السائق + حفظ مرفقات جديدة
     */
    public function update(Request $request, Driver $driver)
    {
        $data = $request->validate([
            'name'                  => 'required',
            'phone'                 => 'nullable',
            'id_number'             => 'required|unique:drivers,id_number,' . $driver->id,
            'id_expiry_date'        => 'nullable|date',
            'license_number'        => 'nullable',
            'license_expiry_date'   => 'nullable|date',
            'operation_card_expiry' => 'nullable|date',
            'driver_image'          => 'nullable|image',
            'nationality'           => 'nullable',
            'birth_date'            => 'nullable|date',
            'join_date'             => 'nullable|date',
            'status'                => 'required',
            'notes'                 => 'nullable',

            'attachments.*'         => 'nullable|file|max:10240',
        ]);

        if ($request->hasFile('driver_image')) {

            if ($driver->driver_image && file_exists(public_path($driver->driver_image))) {
                unlink(public_path($driver->driver_image));
            }

            $imageName = time() . '.' . $request->driver_image->extension();
            $request->driver_image->move(public_path(), $imageName);
            $data['driver_image'] = $imageName;
        }

        $driver->update($data);

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {

                $path = $file->store('documents', 'public');

                Document::create([
                    'title'      => $file->getClientOriginalName(),
                    'type'       => 'driver',
                    'related_id' => $driver->id,
                    'file_path'  => $path,
                    'notes'      => null,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        return redirect()->route('drivers.index')->with('success', 'تم تحديث بيانات السائق');
    }

    /**
     * حذف السائق
     */
    public function destroy(Driver $driver)
    {
        if ($driver->driver_image && file_exists(public_path($driver->driver_image))) {
            unlink(public_path($driver->driver_image));
        }

        $driver->delete();

        return redirect()->route('drivers.index')->with('success', 'تم حذف السائق');
    }
}
