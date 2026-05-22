<?php

namespace App\Http\Controllers;

use App\Models\CostCenter;
use Illuminate\Http\Request;

class CostCenterController extends Controller
{
    public function index()
    {
        $costCenters = CostCenter::all();
        return view('cost_centers.index', compact('costCenters'));
    }

    public function create()
    {
        return view('cost_centers.create');
    }

    public function store(Request $request)
    {
        CostCenter::create($request->all());
        return redirect()->route('cost_centers.index');
    }

    public function show(CostCenter $costCenter)
    {
        return view('cost_centers.show', compact('costCenter'));
    }

    public function edit(CostCenter $costCenter)
    {
        return view('cost_centers.edit', compact('costCenter'));
    }

    public function update(Request $request, CostCenter $costCenter)
    {
        $costCenter->update($request->all());
        return redirect()->route('cost_centers.index');
    }

    public function destroy(CostCenter $costCenter)
    {
        $costCenter->delete();
        return redirect()->route('cost_centers.index');
    }
}
