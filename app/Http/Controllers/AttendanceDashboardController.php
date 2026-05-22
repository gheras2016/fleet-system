<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Vehicle;
use App\Models\Branch;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceDashboardController extends Controller
{
    /* ============================================================
       🔥 1) لوحة الغياب الرئيسية
       ============================================================ */
    public function index(Request $request)
    {
        $user = auth()->user();

        $branch_id = $user->role === 'employee'
            ? $user->branch_id
            : ($request->branch_id ?? Branch::first()->id);

       $date = $request->date ?: today()->toDateString();

        $branches = Branch::all();
        $selectedBranch = Branch::find($branch_id);

        // ⭐ إضافة المراحل والصفوف
        $stages = Student::where('branch_id', $branch_id)
            ->select('stage')->distinct()->pluck('stage');

        $grades = Student::where('branch_id', $branch_id)
            ->select('grade')->distinct()->pluck('grade');

        /* ============================================================
           🔥 الموظف
           ============================================================ */
        if ($user->role === 'employee') {

            $allowedStages = $user->assigned_stages ?? [];
            $allowedGrades = $user->assigned_grades ?? [];

            $students = Student::where('branch_id', $branch_id)
                ->where('status', 'active')
                ->whereIn('stage', $allowedStages)
                ->whereIn('grade', $allowedGrades)
                ->when($user->gender_scope !== 'both', fn($q) =>
                    $q->where('gender', $user->gender_scope == 'male' ? 'male' : 'female')
                )
                ->get();

            $totalStudents = $students->count();

            $absentToday = Attendance::where('date', $date)
                ->where('status', 'absent')
                ->whereIn('student_id', $students->pluck('id'))
                ->count();

            $absenceRate = $totalStudents > 0
                ? round(($absentToday / $totalStudents) * 100, 2)
                : 0;

            return view('attendz.attendz', [
                'branches'      => $branches,
                'selectedBranch'=> $selectedBranch,
                'branch_id'     => $branch_id,
                'date'          => $date,
                'totalStudents' => $totalStudents,
                'absentToday'   => $absentToday,
                'absenceRate'   => $absenceRate,

                'stages'        => $stages,
                'grades'        => $grades,
                'stage'         => null,
                'grade'         => null,

                'topBus'        => null,
                'weeklyAbsence' => collect([]),
                'statusCounts'  => collect([]),
                'monthlyHeatmap'=> collect([]),
                'busAbsence'    => collect([]),
                'levelAbsence'  => collect([]),

                'employeeMode'  => true,
            ]);
        }

      /* ============================================================
   🔥 الأدمن والمشرف
   ============================================================ */

$totalStudents = Student::where('branch_id', $branch_id)
    ->where('status', 'active')
    ->count();

$absentToday = Attendance::where('date', $date)
    ->where('status', 'absent')
    ->whereHas('student', fn($q) =>
        $q->where('branch_id', $branch_id)
          ->where('status', 'active')
    )
    ->count();

$absenceRate = $totalStudents > 0
    ? round(($absentToday / $totalStudents) * 100, 2)
    : 0;

/* 🔥 أعلى باص غياب — باستخدام الجدول الوسيط student_vehicle */
$topBus = Vehicle::where('branch_id', $branch_id)
    ->withCount(['students as total' => function($q) use ($date) {
        $q->whereHas('attendances', fn($a) =>
            $a->where('date', $date)->where('status', 'absent')
        );
    }])
    ->orderByDesc('total')
    ->first();

/* 🔥 تحليل الغياب حسب الباص */
$busAbsence = Vehicle::where('branch_id', $branch_id)
    ->withCount(['students as total_students'])
    ->withCount(['students as absent_today' => function($q) use ($date) {
        $q->whereHas('attendances', fn($a) =>
            $a->where('date', $date)->where('status', 'absent')
        );
    }])
    ->get();

/* 🔥 تحليل الغياب حسب المرحلة والصف — النسخة الصحيحة */
$levelAbsence = Student::where('branch_id', $branch_id)
    ->where('status', 'active')
    ->withCount(['attendances as absent_today' => function($q) use ($date) {
        $q->where('date', $date)->where('status', 'absent');
    }])
    ->get()
    ->groupBy(function($item) {
        return $item->stage . '-' . $item->grade;
    })
    ->map(function($group) {
        return (object)[
            'stage'          => $group->first()->stage,
            'grade'          => $group->first()->grade,
            'total_students' => $group->count(),
            'absent_today'   => $group->sum('absent_today'),
        ];
    })
    ->values();

return view('attendz.attendz', [
    'branches'      => $branches,
    'selectedBranch'=> $selectedBranch,
    'branch_id'     => $branch_id,
    'date'          => $date,
    'totalStudents' => $totalStudents,
    'absentToday'   => $absentToday,
    'absenceRate'   => $absenceRate,

    'stages'        => $stages,
    'grades'        => $grades,
    'stage'         => null,
    'grade'         => null,

    'topBus'        => $topBus,
    'weeklyAbsence' => collect([]),
    'statusCounts'  => collect([]),
    'monthlyHeatmap'=> collect([]),
    'busAbsence'    => $busAbsence,
    'levelAbsence'  => $levelAbsence,
]);

    }

    /* ============================================================
       🔥 2) حفظ الغياب
       ============================================================ */
    public function mark(Request $request)
    {
        $records = $request->records;
        $date    = $request->date ?? today()->toDateString();

        foreach ($records as $rec) {

            $student = Student::find($rec['student_id']);

            Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'date'       => $date,
                ],
                [
                    'status'     => $rec['status'],
                    'branch_id'  => $student->branch_id,
                ]
            );
        }

        return response()->json(['success' => true]);
    }

    /* ============================================================
       🔥 3) صفحة تسجيل الغياب
       ============================================================ */
    public function bus(Request $request)
    {
        $user = auth()->user();

        $branch_id = $user->role === 'employee'
            ? $user->branch_id
            : ($request->branch_id ?? Branch::first()->id);

        $stage      = $request->stage ?: null;
        $grade      = $request->grade ?: null;
        $vehicle_id = $request->vehicle_id ?: null;
        $date       = $request->date ?? today()->toDateString();
        $gender     = $request->gender ?: null;

        $branches = Branch::all();

        /* ============================================================
           🔥 الموظف
           ============================================================ */
        if ($user->role === 'employee') {

            $allowedStages = $user->assigned_stages ?? [];
            $allowedGrades = $user->assigned_grades ?? [];

            $students = Student::query()
                ->where('branch_id', $branch_id)
                ->where('status', 'active')

                ->whereIn('stage', $allowedStages)
                ->whereIn('grade', $allowedGrades)
                ->when($user->gender_scope !== 'both', fn($q) =>
                    $q->where('gender', $user->gender_scope == 'male' ? 'male' : 'female')
                )

                ->when($stage, fn($q) => $q->where('stage', $stage))
                ->when($grade, fn($q) => $q->where('grade', $grade))

                ->when($vehicle_id, fn($q) =>
                    $q->whereHas('vehicles', fn($v) => $v->where('vehicles.id', $vehicle_id))
                )

                ->when($gender, fn($q) => $q->where('gender', $gender))

                ->orderBy('name')
                ->get();

            return view('attendz.bus', [
                'branches'     => $branches,
                'branch_id'    => $branch_id,
                'stages'       => $allowedStages,
                'grades'       => $allowedGrades,
                'buses'        => Vehicle::where('branch_id', $branch_id)->get(),
                'stage'        => $stage,
                'grade'        => $grade,
                'vehicle_id'   => $vehicle_id,
                'students'     => $students,
                'date'         => $date,
                'gender'       => $gender,
                'employeeMode' => true,
            ]);
        }

        /* ============================================================
           🔥 الأدمن والمشرف
           ============================================================ */

        $buses = Vehicle::where('branch_id', $branch_id)->get();

        $stages = Student::where('branch_id', $branch_id)
            ->select('stage')->distinct()->pluck('stage');

        $grades = Student::where('branch_id', $branch_id)
            ->when($stage, fn($q) => $q->where('stage', $stage))
            ->select('grade')->distinct()->pluck('grade');

        $students = Student::query()
            ->where('branch_id', $branch_id)
            ->where('status', 'active')
            ->when($stage, fn($q) => $q->where('stage', $stage))
            ->when($grade, fn($q) => $q->where('grade', $grade))
            ->when($vehicle_id, fn($q) =>
                $q->whereHas('vehicles', fn($v) => $v->where('vehicles.id', $vehicle_id))
            )
            ->when($gender, fn($q) => $q->where('gender', $gender))
            ->orderBy('name')
            ->get();

        return view('attendz.bus', compact(
            'branches',
            'branch_id',
            'stages',
            'grades',
            'buses',
            'stage',
            'grade',
            'vehicle_id',
            'students',
            'date'
        ));
    }

    /* ============================================================
       🔥 4) خيارات الطباعة
       ============================================================ */
    public function printOptions()
    {
        return view('attendz.print-options');
    }

    /* ============================================================
       🔥 5) صفحة الطباعة — بعد الدمج والإصلاح الكامل
       ============================================================ */
    public function printView(Request $request)
    {
        $user = auth()->user();

        $branch_id = $user->role === 'employee'
            ? $user->branch_id
            : ($request->branch_id ?: null);

        $gender = $request->gender ?: null;
        $stage  = $request->stage ?: null;
        $grade  = $request->grade ?: null;
        $vehicle_id = $request->vehicle_id ?: null;
        $date = $request->date;

        // ⭐ جلب المراحل والصفوف
        $stages = Student::where('branch_id', $branch_id)
            ->select('stage')->distinct()->pluck('stage');

        $grades = Student::where('branch_id', $branch_id)
            ->select('grade')->distinct()->pluck('grade');

        $allowedStages = $user->assigned_stages ?? [];
        $allowedGrades = $user->assigned_grades ?? [];
        $genderScope   = $user->gender_scope ?? 'both';

        $employeeFilters = function($q) use ($user, $allowedStages, $allowedGrades, $genderScope) {
            if ($user->role === 'employee') {

                $q->where('branch_id', $user->branch_id)
                  ->whereIn('stage', $allowedStages)
                  ->whereIn('grade', $allowedGrades);

                if ($genderScope !== 'both') {
                    $q->where('gender', $genderScope == 'male' ? 'male' : 'female');
                }
            }
        };

        /* ============================================================
           🔥 1) طباعة حسب باص معيّن
           ============================================================ */
        if ($request->order_by == 'bus') {

            $students = Student::where($employeeFilters)
                ->whereHas('vehicles', fn($v) => $v->where('vehicles.id', $vehicle_id))
                ->when($gender, fn($q) => $q->where('gender', $gender))
                ->with(['attendances' => fn($q) => $q->where('date', $date)])
                ->orderBy('name')
                ->get();

            foreach ($students as $s) {
                $status = $s->attendances->first()->status ?? 'present';
                $s->status_text = $status == 'absent' ? 'غائب' :
                                  ($status == 'excused' ? 'استئذان' : 'حاضر');
                $s->status_class = $status;
            }

            return view('attendz.print-view', [
                'date' => $date,
                'students' => $students,
                'order_by' => 'bus',
                'stages' => $stages,
                'grades' => $grades,
            ]);
        }

        /* ============================================================
           🔥 2) طباعة كل الباصات
           ============================================================ */
        if ($request->order_by == 'all_buses') {

            $buses = Vehicle::with(['students' => function($q) use ($date, $employeeFilters, $gender) {
                $q->where($employeeFilters)
                  ->when($gender, fn($q2) => $q2->where('gender', $gender))
                  ->with(['attendances' => fn($a) => $a->where('date', $date)])
                  ->orderBy('name');
            }])->get();

            foreach ($buses as $bus) {
                foreach ($bus->students as $s) {
                    $status = $s->attendances->first()->status ?? 'present';
                    $s->status_text = $status == 'absent' ? 'غائب' :
                                      ($status == 'excused' ? 'استئذان' : 'حاضر');
                    $s->status_class = $status;
                }
            }

            return view('attendz.print-view', [
                'date' => $date,
                'buses' => $buses,
                'order_by' => 'all_buses',
                'stages' => $stages,
                'grades' => $grades,
            ]);
        }

        /* ============================================================
           🔥 3) طباعة حسب مرحلة معيّنة
           ============================================================ */
        if ($request->order_by == 'stage_single') {

            $students = Student::where('stage', $stage)
                ->where($employeeFilters)
                ->when($grade, fn($q) => $q->where('grade', $grade))
                ->when($gender, fn($q) => $q->where('gender', $gender))
                ->with(['attendances' => fn($q) => $q->where('date', $date)])
                ->orderBy('grade')
                ->orderBy('name')
                ->get();

            foreach ($students as $s) {
                $status = $s->attendances->first()->status ?? 'present';
                $s->status_text = $status == 'absent' ? 'غائب' :
                                  ($status == 'excused' ? 'استئذان' : 'حاضر');
                $s->status_class = $status;
            }

            $grouped = $students->groupBy('grade');

            return view('attendz.print-view', [
                'date' => $date,
                'stage' => $stage,
                'grouped' => $grouped,
                'order_by' => 'stage_single',
                'stages' => $stages,
                'grades' => $grades,
            ]);
        }

        /* ============================================================
           🔥 4) طباعة كل المراحل (أدمن فقط)
           ============================================================ */
        if ($request->order_by == 'stage') {

            $students = Student::with(['attendances' => fn($q) => $q->where('date', $date)])
                ->when($branch_id, fn($q) => $q->where('branch_id', $branch_id))
                ->when($gender, fn($q) => $q->where('gender', $gender))
                ->orderBy('stage')
                ->orderBy('grade')
                ->orderBy('name')
                ->get();

            foreach ($students as $s) {
                $status = $s->attendances->first()->status ?? 'present';
                $s->status_text = $status == 'absent' ? 'غائب' :
                                  ($status == 'excused' ? 'استئذان' : 'حاضر');
                $s->status_class = $status;
            }

            $grouped = $students->groupBy(['stage', 'grade']);

            return view('attendz.print-view', [
                'date' => $date,
                'grouped' => $grouped,
                'order_by' => 'stage',
                'stages' => $stages,
                'grades' => $grades,
            ]);
        }

        /* ============================================================
           🔥 5) طباعة كل الصفوف للموظف
           ============================================================ */
        if ($request->order_by == 'grade_all') {

            $students = Student::query()
                ->where($employeeFilters)
                ->when($gender, fn($q) => $q->where('gender', $gender))
                ->with(['attendances' => fn($q) => $q->where('date', $date)])
                ->orderBy('grade')
                ->orderBy('name')
                ->get();

            foreach ($students as $s) {
                $status = $s->attendances->first()->status ?? 'present';
                $s->status_text = $status == 'absent' ? 'غائب' :
                                  ($status == 'excused' ? 'استئذان' : 'حاضر');
                $s->status_class = $status;
            }

            $grouped = $students->groupBy('grade');

            return view('attendz.print-view', [
                'date' => $date,
                'grouped' => $grouped,
                'order_by' => 'grade_all',
                'stages' => $stages,
                'grades' => $grades,
            ]);
        }

                /* ============================================================
           🔥 6) fallback
           ============================================================ */
        return redirect()->back()->with('error', 'خيار الطباعة غير معروف');
    }

    /* ============================================================
       🔥 7) الطباعة الخام
       ============================================================ */
    public function printRaw(Request $request)
    {
        $response = $this->printView($request);
        $data = $response->getData();

        return view('attendz.print-view-raw', (array) $data);
    }

    /* ============================================================
       🔥 8) التصدير إلى Excel
       ============================================================ */
    public function exportExcel(Request $request)
    {
        $date = $request->date;

        return Excel::download(new \App\Exports\AttendanceExport($date), "attendance_$date.xlsx");
    }
}
