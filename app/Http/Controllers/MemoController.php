<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Driver;
use App\Models\Supervisor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemoController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::where('type', 'memo');

        // فلتر الاسم
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // فلتر نوع الجهة
        if ($request->filled('filter_type')) {
            $query->where('related_type', $request->filter_type);
        }

        // فلتر الشخص
        if ($request->filled('employee_id')) {
            $query->where('related_id', $request->employee_id);
        }

        // فلتر تاريخ المحضر
        if ($request->filled('memo_date')) {
            $query->whereDate('memo_date', $request->memo_date);
        }

        // فلتر التاريخ من
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        // فلتر التاريخ إلى
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $memos = $query->latest()->get();

        // 🔥 مهم جداً — تمرير السائقين والمشرفين للفلتر
        $drivers = Driver::all();
        $supervisors = Supervisor::all();

        return view('memos.index', compact('memos', 'drivers', 'supervisors'));
    }

    public function create()
    {
        $drivers = Driver::all();
        $supervisors = Supervisor::all();

        return view('memos.create', compact('drivers', 'supervisors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'memo_date'    => 'required|date',
            'entity_type'  => 'required|string',
            'employee_id'  => 'required|integer',
            'attachments.*'=> 'required|file|max:10240',
            'notes'        => 'nullable|string',
        ]);

        foreach ($request->file('attachments') as $file) {

            $path = $file->store('documents', 'public');

            Document::create([
                'title'        => $request->title,
                'type'         => 'memo',
                'related_id'   => $request->employee_id,
                'related_type' => $request->entity_type,
                'memo_date'    => $request->memo_date,
                'file_path'    => $path,
                'notes'        => $request->notes,
                'created_by'   => Auth::id(),
            ]);
        }

        return redirect()->route('memos.index')
            ->with('success', 'تم حفظ المحضر بنجاح');
    }

    public function show($id)
    {
        $memo = Document::findOrFail($id);
        return view('memos.show', compact('memo'));
    }

    public function edit($id)
    {
        $memo = Document::findOrFail($id);

        $drivers = Driver::all();
        $supervisors = Supervisor::all();

        return view('memos.edit', compact('memo', 'drivers', 'supervisors'));
    }

    public function update(Request $request, $id)
    {
        $memo = Document::findOrFail($id);

        $request->validate([
            'title'        => 'required|string|max:255',
            'memo_date'    => 'required|date',
            'entity_type'  => 'required|string',
            'employee_id'  => 'required|integer',
            'notes'        => 'nullable|string',
        ]);

        $memo->update([
            'title'        => $request->title,
            'related_id'   => $request->employee_id,
            'related_type' => $request->entity_type,
            'memo_date'    => $request->memo_date,
            'notes'        => $request->notes,
        ]);

        return redirect()->route('memos.index')
            ->with('success', 'تم تحديث المحضر بنجاح');
    }

    public function destroy($id)
    {
        $memo = Document::findOrFail($id);

        if ($memo->file_path && file_exists(storage_path('app/public/'.$memo->file_path))) {
            unlink(storage_path('app/public/'.$memo->file_path));
        }

        $memo->delete();

        return redirect()->route('memos.index')
            ->with('success', 'تم حذف المحضر بنجاح');
    }
}
