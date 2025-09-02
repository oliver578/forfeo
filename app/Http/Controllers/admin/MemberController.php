<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
  
    public function index()
    {
        $members = Member::query()->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $member = new Member();
        $member->name = $request->input('name');
        $member->position = $request->input('position');
        $member->description = $request->input('description');
        $member->email = $request->input('email');
        $member->phone = $request->input('phone');
        $member->linkedin = $request->input('linkedin');
        $member->save();
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $member->image = $imagePath;
            $member->save();
        }   

        return redirect()->route('dashboard.members.index')->with('success', 'Member created successfully.');
    }

    public function show(Member $member)
    {
        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $member->name = $request->input('name');
        $member->position = $request->input('position');
        $member->description = $request->input('description');
        $member->email = $request->input('email');
        $member->phone = $request->input('phone');
        $member->linkedin = $request->input('linkedin');
        $member->save();
        if ($request->hasFile('image')) {
            if ($member->image) {
                Storage::disk('public')->delete($member->image);
            }
            $imagePath = $request->file('image')->store('images', 'public');
            $member->image = $imagePath;
            $member->save();
        }

        return redirect()->route('dashboard.members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('dashboard.members.index')->with('success', 'Member deleted successfully.');
    }
}
