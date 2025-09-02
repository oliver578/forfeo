<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Testimony;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonies = Testimony::query()->paginate(10);
        return view('admin.testimonies.index', compact('testimonies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.testimonies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'job' => 'required|string|max:191',
            'star' => 'required',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $testimony = new Testimony();
        $testimony->name = $request->name;
        $testimony->job = $request->job;
        $testimony->star = $request->star;
        $testimony->content = $request->content;
        $testimony->save();
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('testimonies', 's3');
            $testimony->image = $imagePath;
            $testimony->save();
        }

        return redirect()->route('dashboard.testimonies.index')->with('success', 'Testimony created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Testimony $testimony)
    {
        return view('admin.testimonies.show', compact('testimony'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimony $testimony)
    {
        return view('admin.testimonies.edit', compact('testimony'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Testimony $testimony)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'job' => 'required|string|max:191',
            'star' => 'required',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);
        $testimony->name = $request->name;
        $testimony->job = $request->job;
        $testimony->star = $request->star;
        $testimony->content = $request->content;
        $testimony->save();

        if ($request->hasFile('image')) {
            if ($testimony->image) {
                Storage::disk('s3')->delete($testimony->image);
            }
            $imagePath = $request->file('image')->store('testimonies', 's3');
            $testimony->image = $imagePath;
            $testimony->save();
        }
        return redirect()->route('dashboard.testimonies.index')->with('success', 'Testimony updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Testimony $testimony)
    {
         $testimony->delete();

        return redirect()->route('dashboard.testimonies.index')->with('success', 'Testimony deleted successfully.');
   }
}
