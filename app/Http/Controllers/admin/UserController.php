<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\Mail;
use App\Mail\UserMail;

class UserController extends Controller
{
  
    public function index()
    {
        $users = User::query()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $user = new User();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->role_id = $request->input('role_id');
        $user->password = bcrypt($request->input('password'));
        $user->email_verified_at = now();
        $user->save();
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('users', 's3');
            $user->image = $imagePath;
            $user->save();
        }   
           Mail::to($user->email)->send(new UserMail($user));

        return redirect()->route('dashboard.users.index')->with('success', 'user created successfully and the mail has been sent.');
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->role_id = $request->input('role_id');
        $user->save();
        if ($request->hasFile('image')) {
            if ($user->image) {
                Storage::disk('s3')->delete($user->image);
            }
            $imagePath = $request->file('image')->store('users', 's3');
            $user->image = $imagePath;
            $user->save();
        }

        return redirect()->route('dashboard.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('dashboard.users.index')->with('success', 'User deleted successfully.');
    }
}
