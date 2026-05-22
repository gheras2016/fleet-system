<?php

namespace App\Http\Controllers;

use App\Models\Supervisor;
use App\Models\Branch;
use App\Models\Vehicle;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupervisorController extends Controller
{
    /**
     * عرض المشرفين مع الفلترة
     */
    public function index(Request $request)
    {
        $query = Supervisor::with([
            'branch',
            'vehicle',
            'documents' => function($q) {
                $q->where('related_type', 'supervisor')
                  ->orderBy('id', 'desc');
            }
        ]);

        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->vehicle_id) {
            $query->where('vehicle_id', $request->vehicle_id);
        }

        if ($request->name) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
        }

        $supervisors = $query->orderBy('branch_id')
                             ->orderBy('name')
                             ->get();

        $branches = Branch::all();
        $vehicles = Vehicle::all();

        return view('supervisors.index', compact('supervisors', 'branches', 'vehicles'));
    }

    /**
     * صفحة إنشاء مشرف
     */
    public function create()
    {
        $branches = Branch::all();
        $vehicles = Vehicle::all();

        return view('supervisors.create', compact('branches', 'vehicles'));
    }

    /**
     * حفظ مشرف جديد + مرفقات
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'            => 'required|string',
            'identity_number' => 'required|string|unique:supervisors',
            'phone'           => 'nullable|string',
            'branch_id'       => 'required|exists:branches,id',
            'vehicle_id'      => 'nullable|exists:vehicles,id',
            'attachments.*'   => 'nullable|file|max:10240',
        ]);

        $supervisor = Supervisor::create($request->only([
            'name', 'identity_number', 'phone', 'branch_id', 'vehicle_id'
        ]));

        // حفظ المرفقات
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {

                $path = $file->store('documents', 'public');

                Document::create([
                    'title'        => 'مرفق مشرف',
                    'type'         => 'supervisor_attachment',
                    'related_id'   => $supervisor->id,
                    'related_type' => 'supervisor',
                    'file_path'    => $path,
                    'created_by'   => Auth::id(),
                ]);
            }
        }

        return redirect()->route('supervisors.index')->with('success', 'تم إضافة المشرف بنجاح');
    }

    /**
     * صفحة تعديل مشرف
     */
    public function edit(Supervisor $supervisor)
    {
        $branches = Branch::all();
        $vehicles = Vehicle::all();
        $documents = $supervisor->documents;

        return view('supervisors.edit', compact('supervisor', 'branches', 'vehicles', 'documents'));
    }

    /**
     * تحديث مشرف + مرفقات جديدة
     */
    public function update(Request $request, Supervisor $supervisor)
    {
        $request->validate([
            'name'            => 'required|string',
            'identity_number' => 'required|string|unique:supervisors,identity_number,' . $supervisor->id,
            'phone'           => 'nullable|string',
            'branch_id'       => 'required|exists:branches,id',
            'vehicle_id'      => 'nullable|exists:vehicles,id',
            'attachments.*'   => 'nullable|file|max:10240',
        ]);

        $supervisor->update($request->only([
            'name', 'identity_number', 'phone', 'branch_id', 'vehicle_id'
        ]));

        // إضافة مرفقات جديدة
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {

                $path = $file->store('documents', 'public');

                Document::create([
                    'title'        => 'مرفق مشرف',
                    'type'         => 'supervisor_attachment',
                    'related_id'   => $supervisor->id,
                    'related_type' => 'supervisor',
                    'file_path'    => $path,
                    'created_by'   => Auth::id(),
                ]);
            }
        }

        return redirect()->route('supervisors.index')->with('success', 'تم تحديث بيانات المشرف بنجاح');
    }

    /**
     * عرض مشرف واحد
     */
    public function show(Supervisor $supervisor)
    {
        $documents = $supervisor->documents;

        return view('supervisors.show', compact('supervisor', 'documents'));
    }

    /**
     * حذف مرفق واحد
     */
    public function deleteDocument($id)
    {
        $doc = Document::findOrFail($id);

        $fullPath = storage_path('app/public/' . $doc->file_path);

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }

        $doc->delete();

        return back()->with('success', 'تم حذف المرفق بنجاح');
    }

    /**
     * حذف مشرف + حذف مرفقاته
     */
    public function destroy(Supervisor $supervisor)
    {
        foreach ($supervisor->documents as $doc) {

            $fullPath = storage_path('app/public/' . $doc->file_path);

            if (file_exists($fullPath)) {
                unlink($fullPath);
            }

            $doc->delete();
        }

        $supervisor->delete();

        return redirect()->route('supervisors.index')->with('success', 'تم حذف المشرف بنجاح');
    }
}
