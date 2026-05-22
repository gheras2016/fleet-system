<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | عرض المستندات + الفلترة
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = Document::query()->latest();

        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->related_id) {
            $query->where('related_id', $request->related_id);
        }

        $documents = $query->paginate(20);

        $drivers   = Driver::all();
        $vehicles  = Vehicle::all();
        $employees = User::all();

        return view('documents.index', compact('documents', 'drivers', 'vehicles', 'employees'));
    }

    /*
    |--------------------------------------------------------------------------
    | صفحة إضافة مستند عام
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $drivers   = Driver::all();
        $vehicles  = Vehicle::all();
        $employees = User::all();

        return view('documents.create', compact('drivers', 'vehicles', 'employees'));
    }

    /*
    |--------------------------------------------------------------------------
    | حفظ مستند عام
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'type'       => 'required|in:driver,vehicle,employee,general',
            'related_id' => 'nullable|integer',
            'file'       => 'required|file|max:10240',
            'notes'      => 'nullable|string',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'title'      => $validated['title'],
            'type'       => $validated['type'],
            'related_id' => $validated['type'] === 'general' ? null : $validated['related_id'],
            'file_path'  => $path,
            'notes'      => $validated['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('documents.index')
            ->with('success', 'تم حفظ المستند بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | عرض مستند واحد
    |--------------------------------------------------------------------------
    */
    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    /*
    |--------------------------------------------------------------------------
    | حذف مستند (مع إعادة التوجيه الذكية)
    |--------------------------------------------------------------------------
    */
    public function destroy(Request $request, Document $document)
    {
        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        if ($request->redirect_to === 'vehicle_edit' && $request->vehicle_id) {
            return redirect()
                ->route('vehicles.edit', $request->vehicle_id)
                ->with('success', 'تم حذف المرفق بنجاح');
        }

        if ($request->redirect_to === 'driver_edit' && $request->driver_id) {
            return redirect()
                ->route('drivers.edit', $request->driver_id)
                ->with('success', 'تم حذف المرفق بنجاح');
        }

        return redirect()
            ->route('documents.index')
            ->with('success', 'تم حذف المستند بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | ⭐ حفظ مرفقات المركبة أثناء الإنشاء (من صفحة create)
    |--------------------------------------------------------------------------
    */
    public function storeAttachmentsForNewVehicle(Request $request, $vehicleId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);

        $validated = $request->validate([
            'attachments.*' => 'required|file|max:10240',
        ]);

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

        return redirect()->route('vehicles.show', $vehicle->id)
            ->with('success', 'تم إضافة المرفقات بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | 🔥 إضافة مرفق لمركبة مباشرة
    |--------------------------------------------------------------------------
    */
    public function createForVehicle($vehicleId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);
        return view('documents.create_for_vehicle', compact('vehicle'));
    }

    public function storeForVehicle(Request $request, $vehicleId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'required|file|max:10240',
            'notes' => 'nullable|string',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'title'      => $validated['title'],
            'type'       => 'vehicle',
            'related_id' => $vehicle->id,
            'file_path'  => $path,
            'notes'      => $validated['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('vehicles.show', $vehicle->id)
            ->with('success', 'تم إضافة المرفق للمركبة بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | 🔥 إضافة مرفق لسائق مباشرة
    |--------------------------------------------------------------------------
    */
    public function createForDriver($driverId)
    {
        $driver = Driver::findOrFail($driverId);
        return view('documents.create_for_driver', compact('driver'));
    }

    public function storeForDriver(Request $request, $driverId)
    {
        $driver = Driver::findOrFail($driverId);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'file'  => 'required|file|max:10240',
            'notes' => 'nullable|string',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'title'      => $validated['title'],
            'type'       => 'driver',
            'related_id' => $driver->id,
            'file_path'  => $path,
            'notes'      => $validated['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('drivers.show', $driver->id)
            ->with('success', 'تم إضافة المرفق للسائق بنجاح');
    }

    /*
    |--------------------------------------------------------------------------
    | ⭐⭐ الإضافة الجديدة — دعم المرفقات من الكنترولرات الأساسية ⭐⭐
    |--------------------------------------------------------------------------
    */

    public function storeDriverAttachments(Request $request, $driverId)
    {
        $driver = Driver::findOrFail($driverId);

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
    }

    public function storeVehicleAttachments(Request $request, $vehicleId)
    {
        $vehicle = Vehicle::findOrFail($vehicleId);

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
    }
}
