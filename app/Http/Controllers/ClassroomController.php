<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Branch;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    /**
     * عرض جميع الفصول مع الفلترة
     */
    public function index(Request $request)
    {
        $query = Classroom::with('branch');

        // فلترة حسب الفرع
        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        // فلترة حسب المرحلة
        if ($request->stage) {
            $query->where('stage', $request->stage);
        }

        $classrooms = $query
            ->orderBy('branch_id')
            ->orderBy('stage')
            ->orderBy('grade')
            ->get();

        // جلب الفروع للواجهة
        $branches = Branch::all();

        return view('classrooms.index', compact('classrooms', 'branches'));
    }

    /**
     * إضافة فصل جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'stage'     => 'required|string',
            'grade'     => 'required|string',
            'name'      => 'required|string',
        ]);

        Classroom::create([
            'branch_id' => $request->branch_id,
            'stage'     => $request->stage,
            'grade'     => $request->grade,
            'name'      => $request->name,
        ]);

        return redirect()
            ->back()
            ->with('success', 'تم إضافة الفصل بنجاح');
    }

    /**
     * تحديث فصل
     */
    public function update(Request $request, Classroom $classroom)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'stage'     => 'required|string',
            'grade'     => 'required|string',
            'name'      => 'required|string',
        ]);

        $classroom->update([
            'branch_id' => $request->branch_id,
            'stage'     => $request->stage,
            'grade'     => $request->grade,
            'name'      => $request->name,
        ]);

        return redirect()
            ->back()
            ->with('success', 'تم تحديث بيانات الفصل بنجاح');
    }

    /**
     * حذف فصل
     */
    public function destroy(Classroom $classroom)
    {
        $classroom->delete();

        return redirect()
            ->back()
            ->with('success', 'تم حذف الفصل بنجاح');
    }
}
