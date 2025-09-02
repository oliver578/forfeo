<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\PartnerMail;
use Illuminate\Support\Facades\Log;

class PartnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partners = Partner::latest()->where('sponsor_id', auth('managers')->id())->paginate(10);
        return view('manager.partners.index', compact('partners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('manager.partners.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|url',
            'email' => 'required|email|max:255|unique:partners,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $partner = new Partner();
        $partner->name = $request->name;
        $partner->website = $request->website;
        $partner->email = $request->email;
        $partner->phone = $request->phone;
        $partner->address = $request->address;
        $partner->category_id = $request->category_id;
        $partner->password = bcrypt($request->password);
        $partner->save();

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('partners', 's3');
            $partner->image = $imagePath;
            $partner->save();
        }
        try {

            Mail::to($partner->email)->send(new PartnerMail($partner));
        } catch (\Exception $e) {
            Log::error('Erreur envoi email: ' . $e->getMessage());
        }
        return 'Partner created successfully. An email has been sent to the partner.';
    }


    /**
     * Display the specified resource.
     */
    public function show(Partner $partner)
    {
        return view('manager.partners.show', compact('partner'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partner $partner)
    {

        // Check if the partner exists
        if (!$partner) {
            return redirect()->route('manager.partners.index')->with('error', 'Partner not found.');
        }
        $categories = Category::all();
        return view('manager.partners.edit', compact('partner', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partner $partner)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|url',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $partner->name = $request->name;
        $partner->website = $request->website;
        $partner->email = $request->email;
        $partner->phone = $request->phone;
        $partner->address = $request->address;
        $partner->category_id = $request->category_id;
        $partner->save();

        if ($request->hasFile('image')) {
            if ($partner->image) {
                Storage::disk('s3')->delete($partner->image);
            }
            $imagePath = $request->file('image')->store('partners', 's3');
            $partner->image = $imagePath;
            $partner->save();
        }
        return redirect()->route('manager.partners.index')->with('success', 'Partner updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partner $partner)
    {
        if (!$partner) {
            return redirect()->route('manager.partners.index')->with('error', 'Partner not found.');
        }

        $partner->delete();

        return redirect()->route('manager.partners.index')->with('success', 'Partner deleted successfully.');
    }

    //validate
    public function validate(Partner $partner)
    {
        $partner->validated = true;
        $partner->save();
        return redirect()->route('manager.partners.index')->with('success', 'Partner validated successfully.');
    }
    public function invalidate(Partner $partner)
    {
        $partner->validated = false;
        $partner->save();
        return redirect()->route('manager.partners.index')->with('success', 'Partner validated successfully.');
    }
}
