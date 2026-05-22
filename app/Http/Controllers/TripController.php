<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Models\TripVehicle;
use App\Models\TripSupervisor;
use App\Models\TripStudent;

use App\Models\Branch;
use App\Models\Vehicle;
use App\Models\Driver;
use App\Models\Supervisor;
use App\Models\Student;

use Illuminate\Http\Request;

class TripController extends Controller
{
    /**
     * عرض قائمة الرحلات
     */
    public function index(Request $request)
    {
        $query = Trip::with(['branch', 'vehicles.vehicle', 'vehicles.driver', 'vehicles.supervisor']);

        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $trips = $query->orderBy('id', 'desc')->get();
        $branches = Branch::all();

        return view('trips.index', compact('trips', 'branches'));
    }

    /**
     * صفحة إنشاء رحلة جديدة
     */
    public function create()
    {
        return view('trips.create', [
            'branches'    => Branch::all(),
            'vehicles'    => Vehicle::all(),
            'drivers'     => Driver::all(),
            'supervisors' => Supervisor::all(),
            'students'    => Student::all(),
        ]);
    }

    /**
     * حفظ الرحلة + المركبات
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_id'   => 'required|exists:branches,id',
            'type'        => 'required|in:mission,school',
            'gender'      => 'nullable|in:boys,girls',
            'title'       => 'nullable|string',
            'destination' => 'nullable|string',
            'start_time'  => 'nullable|date',
            'end_time'    => 'nullable|date',
            'notes'       => 'nullable|string',
        ]);

        // إنشاء الرحلة
        $trip = Trip::create([
            'branch_id'   => $request->branch_id,
            'type'        => $request->type,
            'gender'      => $request->gender,
            'title'       => $request->title,
            'destination' => $request->destination,
            'start_time'  => $request->start_time,
            'end_time'    => $request->end_time,
            'notes'       => $request->notes,
            'status'      => 'scheduled',
        ]);

        // حفظ المركبات
        if ($request->has('vehicles')) {
            foreach ($request->vehicles as $v) {
                TripVehicle::create([
                    'trip_id'       => $trip->id,
                    'vehicle_id'    => $v['vehicle_id'] ?? null,
                    'driver_id'     => $v['driver_id'] ?? null,
                    'supervisor_id' => $trip->type == 'school' ? ($v['supervisor_id'] ?? null) : null,
                    'students_count'=> $trip->type == 'school' ? ($v['students_count'] ?? null) : null,
                    'stage'         => $trip->type == 'school' ? ($v['stage'] ?? null) : null,
                    'grade'         => $trip->type == 'school' ? ($v['grade'] ?? null) : null,
                    'notes'         => $v['notes'] ?? null,
                ]);
            }
        }

        return redirect()->route('trips.show', $trip->id)
                         ->with('success', 'تم إنشاء الرحلة بنجاح');
    }

    /**
     * صفحة تعديل الرحلة
     */
    public function edit(Trip $trip)
    {
        $trip->load([
            'vehicles.vehicle',
            'vehicles.driver',
            'vehicles.supervisor'
        ]);

        return view('trips.edit', [
            'trip'        => $trip,
            'branches'    => Branch::all(),
            'vehicles'    => Vehicle::all(),
            'drivers'     => Driver::all(),
            'supervisors' => Supervisor::all(),
        ]);
    }

    /**
     * تحديث الرحلة
     */
    public function update(Request $request, Trip $trip)
    {
        $request->validate([
            'branch_id'   => 'required|exists:branches,id',
            'type'        => 'required|in:mission,school',
            'gender'      => 'nullable|in:boys,girls',
            'title'       => 'nullable|string',
            'destination' => 'nullable|string',
            'start_time'  => 'nullable|date',
            'end_time'    => 'nullable|date',
            'notes'       => 'nullable|string',
        ]);

        // تحديث بيانات الرحلة الأساسية + الحقول الناقصة
        $trip->update([
            'branch_id'      => $request->branch_id,
            'type'           => $request->type,
            'gender'         => $request->gender,
            'title'          => $request->title,
            'destination'    => $request->destination,
            'start_time'     => $request->start_time,
            'end_time'       => $request->end_time,
            'notes'          => $request->notes,

            // 🔥 الحقول التي لم تكن تُخزّن
            'stage'          => $request->stage,
            'grade'          => $request->grade,
            'students_count' => $request->students_count,
        ]);

        // حذف المركبات القديمة
        $trip->vehicles()->delete();

        // إعادة إضافة المركبات
        if ($request->has('vehicles')) {
            foreach ($request->vehicles as $v) {
                TripVehicle::create([
                    'trip_id'       => $trip->id,
                    'vehicle_id'    => $v['vehicle_id'] ?? null,
                    'driver_id'     => $v['driver_id'] ?? null,
                    'supervisor_id' => $trip->type == 'school' ? ($v['supervisor_id'] ?? null) : null,
                    'students_count'=> $trip->type == 'school' ? ($v['students_count'] ?? null) : null,
                    'stage'         => $trip->type == 'school' ? ($v['stage'] ?? null) : null,
                    'grade'         => $trip->type == 'school' ? ($v['grade'] ?? null) : null,
                    'notes'         => $v['notes'] ?? null,
                ]);
            }
        }

        return redirect()->route('trips.show', $trip->id)
                         ->with('success', 'تم تحديث الرحلة بنجاح');
    }

    /**
     * عرض تفاصيل الرحلة
     */
    public function show(Trip $trip)
    {
        $trip->load([
            'branch',
            'vehicles.vehicle',
            'vehicles.driver',
            'vehicles.supervisor',
            'supervisors.supervisor',
            'students.student'
        ]);

        return view('trips.show', [
            'trip'        => $trip,
            'vehicles'    => Vehicle::all(),
            'drivers'     => Driver::all(),
            'supervisors' => Supervisor::all(),
            'students'    => Student::all(),
        ]);
    }

    /**
     * إضافة مركبة للرحلة
     */
    public function addVehicle(Request $request, Trip $trip)
    {
        $request->validate([
            'vehicle_id'    => 'required|exists:vehicles,id',
            'driver_id'     => 'nullable|exists:drivers,id',
            'supervisor_id' => 'nullable|exists:supervisors,id',
            'students_count'=> 'nullable|integer',
            'stage'         => 'nullable|string',
            'grade'         => 'nullable|string',
            'notes'         => 'nullable|string',
        ]);

        TripVehicle::create([
            'trip_id'       => $trip->id,
            'vehicle_id'    => $request->vehicle_id,
            'driver_id'     => $request->driver_id,
            'supervisor_id' => $request->supervisor_id,
            'students_count'=> $request->students_count,
            'stage'         => $request->stage,
            'grade'         => $request->grade,
            'notes'         => $request->notes,
        ]);

        return back()->with('success', 'تم إضافة المركبة للرحلة');
    }

    /**
     * إضافة مشرف إضافي للرحلة
     */
    public function addSupervisor(Request $request, Trip $trip)
    {
        $request->validate([
            'supervisor_id' => 'required|exists:supervisors,id',
            'role'          => 'nullable|string',
        ]);

        TripSupervisor::create([
            'trip_id'       => $trip->id,
            'supervisor_id' => $request->supervisor_id,
            'role'          => $request->role,
        ]);

        return back()->with('success', 'تم إضافة المشرف للرحلة');
    }

    /**
     * إضافة طالب للرحلة (مع حماية الجنس)
     */
    public function addStudent(Request $request, Trip $trip)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
        ]);

        $student = Student::find($request->student_id);

        if ($trip->gender && $student->gender !== $trip->gender) {
            return back()->with('error', 'لا يمكن إضافة طالب من جنس مختلف عن الرحلة');
        }

        TripStudent::create([
            'trip_id'    => $trip->id,
            'student_id' => $request->student_id,
        ]);

        return back()->with('success', 'تم إضافة الطالب للرحلة');
    }

    /**
     * إنهاء الرحلة
     */
    public function complete(Trip $trip)
    {
        $trip->update([
            'status' => 'completed',
            'end_time' => now(),
        ]);

        return back()->with('success', 'تم إنهاء الرحلة بنجاح');
    }

    /**
     * حذف الرحلة بالكامل
     */
    public function destroy(Trip $trip)
    {
        $trip->delete();

        return redirect()->route('trips.index')
                         ->with('success', 'تم حذف الرحلة بنجاح');
    }
}
