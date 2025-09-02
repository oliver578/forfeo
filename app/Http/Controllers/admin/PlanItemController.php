<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PlanItem;
use Illuminate\Http\Request;

class PlanItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $planitems = PlanItem::with(['plan'])->paginate(10);
        return view('admin.planitems.index', compact('planitems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $plans = Plan::all();
        return view('admin.planitems.create', compact('plans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'plan_id' => 'exists:plans,id',
        ]);

        $planitem = new PlanItem();
        $planitem->name = $request->name;
        $planitem->plan_id = $request->plan_id;
        $planitem->save();

        return redirect()->route('dashboard.planitems.index')->with('success', 'PlanItem created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PlanItem $planitem)
    {
        return view('admin.planitems.show', compact('planitem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PlanItem $planitem)
    {   $planitem = PlanItem::with(['plan'])->findOrFail($planitem->id);
        $plans = Plan::all();
        return view('admin.planitems.edit', compact('planitem', 'plans'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PlanItem $planitem)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'plan_id' => 'exists:plans,id',
        ]);
        
        $planitem->name = $request->name;
        $planitem->plan_id = $request->plan_id;
        $planitem->save();

        return redirect()->route('dashboard.planitems.index')->with('success', 'PlanItem updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PlanItem $planitem)
    {
        $planitem->delete();

        return redirect()->route('dashboard.planitems.index')->with('success', 'Post deleted successfully.');
    }
}
