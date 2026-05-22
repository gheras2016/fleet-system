<?php

namespace App\Http\Controllers;

use App\Models\MaintenanceAttachment;
use Illuminate\Http\Request;

class MaintenanceAttachmentController extends Controller
{
    public function store(Request $request)
    {
        MaintenanceAttachment::create($request->all());
        return back();
    }

    public function destroy(MaintenanceAttachment $maintenanceAttachment)
    {
        $maintenanceAttachment->delete();
        return back();
    }
}
