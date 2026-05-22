<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Vehicle;
use App\Models\Branch;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | عرض الطلاب + الفلترة
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = Student::with(['vehicles', 'branch']);

        if ($request->name) {
            $query->where('name', $request->name);
        }

        if ($request->stage) {
            $query->where('stage', $request->stage);
        }

        if ($request->grade) {
            $query->where('grade', $request->grade);
        }

        if ($request->district) {
            $query->where('district', $request->district);
        }

        if ($request->vehicle_id) {
            $query->whereHas('vehicles', function($q) use ($request) {
                $q->where('vehicle_id', $request->vehicle_id);
            });
        }

        if ($request->subscription_type) {
            $query->where('subscription_type', $request->subscription_type);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        $students = $query->latest()->get();

        $allNames     = Student::select('name')->distinct()->pluck('name');
        $allStages    = Student::select('stage')->distinct()->pluck('stage');
        $allGrades    = Student::select('grade')->distinct()->pluck('grade');
        $allDistricts = Student::select('district')->distinct()->pluck('district');
        $allVehicles  = Vehicle::all();
        $branches     = Branch::all();

        return view('students.index', compact(
            'students',
            'allNames',
            'allStages',
            'allGrades',
            'allDistricts',
            'allVehicles',
            'branches'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة إنشاء طالب
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $vehicles = Vehicle::withCount([
            'students as active_students_count' => function($q) {
                $q->where('status', 'active');
            }
        ])->get();

        $branches = Branch::all();

        return view('students.create', compact('vehicles', 'branches'));
    }

    /*
    |--------------------------------------------------------------------------
    | حفظ الطالب + حفظ المرفقات
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'id_number'         => 'required|string|unique:students,id_number',
            'gender'            => 'required|string',
            'branch_id'         => 'required|exists:branches,id',
            'stage'             => 'required|string',
            'grade'             => 'required|string',
            'district'          => 'nullable|string|max:255',
            'location_url'      => 'nullable|string|max:500',
            'join_date'         => 'required|date',
            'status'            => 'required|in:active,withdrawn',

            'trip_type'         => 'required|in:normal,special',
            'vehicle_single_id' => 'nullable|exists:vehicles,id',
            'vehicle_go_id'     => 'nullable|exists:vehicles,id',
            'vehicle_return_id' => 'nullable|exists:vehicles,id',

            'guardian_name'     => 'nullable|string|max:255',
            'relation'          => 'nullable|string|max:255',
            'father_phone'      => 'nullable|string|max:50',
            'mother_phone'      => 'nullable|string|max:50',
            'extra_phone'       => 'nullable|string|max:50',
            'notes'             => 'nullable|string',
            'attachments.*'     => 'nullable|file|max:10240',
        ]);

        $student = Student::create($validated);

        // منطق الباصات
        $student->vehicles()->detach();

        if ($request->trip_type === 'normal') {

            if ($request->vehicle_single_id) {
                $student->vehicles()->attach($request->vehicle_single_id, ['type' => 'both']);
            }

        } else {

            $go  = $request->vehicle_go_id;
            $ret = $request->vehicle_return_id;

            if ($go && $ret && $go == $ret) {
                $student->vehicles()->attach($go, ['type' => 'both']);
            } else {

                if ($go) {
                    $student->vehicles()->attach($go, ['type' => 'go']);
                }

                if ($ret) {
                    $student->vehicles()->attach($ret, ['type' => 'return']);
                }
            }
        }

        // حفظ المرفقات
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('documents', 'public');

                Document::create([
                    'title'        => 'مرفق طالب',
                    'type'         => 'student_attachment',
                    'related_id'   => $student->id,
                    'related_type' => 'student',
                    'file_path'    => $path,
                    'created_by'   => Auth::id(),
                ]);
            }
        }

        return redirect()->route('students.index')
            ->with('success', 'تم إضافة الطالب بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة عرض طالب واحد
    |--------------------------------------------------------------------------
    */
    public function show(Student $student)
    {
        $student->load(['vehicles', 'branch', 'documents']);
        return view('students.show', compact('student'));
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة تعديل الطالب
    |--------------------------------------------------------------------------
    */
    public function edit(Student $student)
    {
        $vehicles = Vehicle::withCount([
            'students as active_students_count' => function($q) {
                $q->where('status', 'active');
            }
        ])->get();

        $branches = Branch::all();

        $student->load('vehicles');

        return view('students.edit', compact('student', 'vehicles', 'branches'));
    }

    /*
    |--------------------------------------------------------------------------
    | تحديث بيانات الطالب + إضافة مرفقات جديدة
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'id_number'         => 'required|string|unique:students,id_number,' . $student->id,
            'gender'            => 'required|string',
            'branch_id'         => 'required|exists:branches,id',
            'stage'             => 'required|string',
            'grade'             => 'required|string',
            'district'          => 'nullable|string|max:255',
            'location_url'      => 'nullable|string|max:500',
            'join_date'         => 'required|date',
            'status'            => 'required|in:active,withdrawn',

            'trip_type'         => 'required|in:normal,special',
            'vehicle_single_id' => 'nullable|exists:vehicles,id',
            'vehicle_go_id'     => 'nullable|exists:vehicles,id',
            'vehicle_return_id' => 'nullable|exists:vehicles,id',

            'guardian_name'     => 'nullable|string|max:255',
            'relation'          => 'nullable|string|max:255',
            'father_phone'      => 'nullable|string|max:50',
            'mother_phone'      => 'nullable|string|max:50',
            'extra_phone'       => 'nullable|string|max:50',
            'notes'             => 'nullable|string',
            'attachments.*'     => 'nullable|file|max:10240',
        ]);

        $student->update($validated);

        // تحديث الباصات
        $student->vehicles()->detach();

        if ($request->trip_type === 'normal') {

            if ($request->vehicle_single_id) {
                $student->vehicles()->attach($request->vehicle_single_id, ['type' => 'both']);
            }

        } else {

            $go  = $request->vehicle_go_id;
            $ret = $request->vehicle_return_id;

            if ($go && $ret && $go == $ret) {
                $student->vehicles()->attach($go, ['type' => 'both']);
            } else {

                if ($go) {
                    $student->vehicles()->attach($go, ['type' => 'go']);
                }

                if ($ret) {
                    $student->vehicles()->attach($ret, ['type' => 'return']);
                }
            }
        }

        // إضافة مرفقات جديدة
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('documents', 'public');

                Document::create([
                    'title'        => 'مرفق طالب',
                    'type'         => 'student_attachment',
                    'related_id'   => $student->id,
                    'related_type' => 'student',
                    'file_path'    => $path,
                    'created_by'   => Auth::id(),
                ]);
            }
        }

        return redirect()->route('students.index')
            ->with('success', 'تم تحديث بيانات الطالب');
    }

    /*
    |--------------------------------------------------------------------------
    | حذف الطالب + حذف مرفقاته
    |--------------------------------------------------------------------------
    */
    public function destroy(Student $student)
    {
        foreach ($student->documents as $doc) {
            if (file_exists(storage_path('app/public/'.$doc->file_path))) {
                unlink(storage_path('app/public/'.$doc->file_path));
            }
            $doc->delete();
        }

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'تم حذف الطالب بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | ⭐ طباعة الطلاب (مع الفلاتر + رجوع تلقائي)
    |--------------------------------------------------------------------------
    */
    public function print(Request $request)
    {
        $students = Student::with(['vehicles', 'branch'])
            ->when($request->name, fn($q) => $q->where('name', $request->name))
            ->when($request->stage, fn($q) => $q->where('stage', $request->stage))
            ->when($request->grade, fn($q) => $q->where('grade', $request->grade))
            ->when($request->district, fn($q) => $q->where('district', $request->district))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->vehicle_id, function ($q) use ($request) {
                $q->whereHas('vehicles', fn($v) => $v->where('vehicles.id', $request->vehicle_id));
            })
            ->when($request->subscription_type, function ($q) use ($request) {
                if ($request->subscription_type == 'both') {
                    $q->whereHas('vehicles', fn($v) => $v->where('pivot.type', 'both'));
                } elseif ($request->subscription_type == 'go') {
                    $q->whereHas('vehicles', fn($v) => $v->where('pivot.type', 'go'));
                } elseif ($request->subscription_type == 'return') {
                    $q->whereHas('vehicles', fn($v) => $v->where('pivot.type', 'return'));
                }
            })
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->get();

        return view('students.print', compact('students'));
    }

    /*
    |--------------------------------------------------------------------------
    | ⭐ استيراد الطلاب من Excel (بعد الدمج)
    |--------------------------------------------------------------------------
    */
    public function import(Request $request)
    {
        session()->forget(['import_errors', 'import_success', 'import_duplicates']);

        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        \Maatwebsite\Excel\Facades\Excel::import(
            new \App\Imports\StudentsImport,
            $request->file('file')
        );

        $success    = session('import_success', 0);
        $duplicates = session('import_duplicates', 0);

        $message = "تم استيراد الملف بنجاح.<br>"
                 . "✔ السجلات المستوردة: <strong>$success</strong><br>"
                 . "✖ السجلات المكررة: <strong>$duplicates</strong>";

        return back()->with('success', $message);
    }

    /*
    |--------------------------------------------------------------------------
    | تقرير الباصات
    |--------------------------------------------------------------------------
    */
    public function vehiclesReport(Request $request)
    {
        $query = Vehicle::with([
            'driver',
            'students' => function($q) {
                $q->where('status', 'active');
            }
        ])
        ->withCount([
            'students as active_students_count' => function($q) {
                $q->where('status', 'active');
            }
        ]);

        if ($request->driver_id) {
            $query->where('driver_id', $request->driver_id);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->district) {
            $query->whereHas('students', function($q) use ($request) {
                $q->where('district', $request->district)
                  ->where('status', 'active');
            });
        }

        $vehicles = $query->get();

        $districts = Student::select('district')->distinct()->pluck('district');
        $drivers   = \App\Models\Driver::all();

        return view('students.vehicles_report', compact('vehicles', 'districts', 'drivers'));
    }
}
