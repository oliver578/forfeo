<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Plan;
use App\Models\PlanItem;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plans = Plan::query()->paginate(10);
        return view('admin.plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.plans.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'monthly_price' => 'required|min:0',
            'yearly_price' => 'required|min:0',
        ]);

        $plan = new Plan();
        $plan->name = $request->name;
        $plan->monthly_price = $request->monthly_price;
        $plan->yearly_price = $request->yearly_price;
        $plan->save();

        return redirect()->route('dashboard.plans.index')->with('success', 'Plan created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Plan $plan)
    {
        return view('admin.plans.show', compact('plan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plan $plan)
    {   
        $plan = Plan::query()->findOrFail($plan->id);
        $planItem = PlanItem::query()->find(request()->planItemId);
        if(!$planItem) $planItem = new PlanItem();
        return view('admin.plans.edit', compact('plan', 'planItem'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plan $plan)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'monthly_price' => 'required|min:0',
            'yearly_price' => 'required|min:0',
        ]);
        
        $plan->name = $request->name;
        $plan->monthly_price = $request->monthly_price;
        $plan->yearly_price = $request->yearly_price;
        $plan->save();

        return redirect()->route('dashboard.plans.index')->with('success', 'Plan updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plan $plan)
    {
         $plan->delete();

        return redirect()->route('dashboard.plans.index')->with('success', 'Plan deleted successfully.');
   }

   public function storeItem(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191'
        ]);

        $planitem = new PlanItem();
        $planitem->name = $request->name;
        $planitem->plan_id = $request->plan_id;
        $planitem->save();

        return redirect()->route('dashboard.plans.edit', $planitem->plan_id)->with('success', 'PlanItem created successfully.');
    }

    public function updateItem(Request $request, $planItemId)
    {
        $planItem = PlanItem::query()->find($planItemId);
        $request->validate([
            'name' => 'required|string|max:191'
        ]);
        
        $planItem->name = $request->name;
        $planItem->save();

        return redirect()->route('dashboard.plans.edit', $planItem->plan_id)->with('success', 'PlanItem updated successfully.');
    }

    public function destroyItem(PlanItem $planitem)
    {
        $planitem->delete();
        return redirect()->route('dashboard.plans.edit', $planitem->plan_id)->with('success', 'Post deleted successfully.');
    }
}
