<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\GiftCard;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GiftCardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $giftcards = Giftcard::query()
            ->with('document')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->partner_id, function ($query, $partnerId) {
                $query->where('partner_id', $partnerId);
            })
            ->when(
                !is_null($request->is_active),
                function ($query) use ($request) {
                    $query->where('is_active', $request->is_active);
                },
                function ($query) {
                    // Valeur par défaut si aucun filtre n'est fourni
                    $query->where('is_active', 1);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $partners = Partner::all();

        return view('admin.giftcards.index', compact('giftcards', 'partners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.giftcards.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'old_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'images' => 'required|array|min:2|max:5',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:20480',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'quantity' => 'required|integer|min:0'
        ]);

        $giftcard = new GiftCard();
        $giftcard->title = $request->title;
        $giftcard->description = $request->description;
        $giftcard->old_price = $request->old_price;
        $giftcard->price = $request->price;
        $giftcard->quantity = $request->quantity;
        $giftcard->expires_at = $request->expires_at;
        $giftcard->is_active = $request->is_active ?? false;
        $giftcard->document_id = $request->document_id;
        $giftcard->save();

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $imagePath = $imageFile->store('giftcards', 's3');
                $giftcard->images()->create(['path' => $imagePath]);
            }
            $giftcard->save();
        }
        return redirect()->route('dashboard.giftcards.index')->with('success', 'Gift Card created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(GiftCard $giftcard)
    {
        return view('admin.giftcards.show', compact('giftcard'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GiftCard $giftcard)
    {
        return view('admin.giftcards.edit', compact('giftcard'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GiftCard $giftcard)
    {
        // Compter les images actuelles
        $currentImagesCount = $giftcard->images()->count();

        // Compter les images à supprimer
        $imagesToDeleteCount = $request->has('delete_images') ? count($request->delete_images) : 0;

        // Compter les nouvelles images à ajouter
        $newImagesCount = $request->hasFile('images') ? count($request->file('images')) : 0;

        // Calculer le nombre final d'images
        $finalImagesCount = $currentImagesCount - $imagesToDeleteCount + $newImagesCount;

        // Validation personnalisée pour s'assurer qu'on ait entre 1 et 5 images au final
        if ($finalImagesCount < 1) {
            return back()->withErrors(['images' => 'Une forfait cadeau doit avoir au moins 1 image.'])->withInput();
        }

        if ($finalImagesCount > 5) {
            return back()->withErrors(['images' => 'Une forfait cadeau ne peut pas avoir plus de 5 images.'])->withInput();
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'old_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
            'delete_images.*' => 'nullable|integer|exists:gift_card_images,id',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'quantity' => 'required|integer|min:0'
        ]);

        $giftcard->title = $request->title;
        $giftcard->description = $request->description;
        $giftcard->old_price = $request->old_price;
        $giftcard->price = $request->price;
        $giftcard->quantity = $request->quantity;
        $giftcard->expires_at = $request->expires_at;
        $giftcard->is_active = $request->is_active ?? false;
        $giftcard->document_id = $request->document_id;
        $giftcard->save();

        // Suppression des images cochées
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = $giftcard->images()->find($imageId);
                if ($image) {
                    // Supprimer le fichier du stockage S3
                    Storage::disk('s3')->delete($image->path);
                    // Supprimer l'enregistrement de la base de données
                    $image->delete();
                }
            }
        }

        // Ajout des nouvelles images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $imagePath = $imageFile->store('giftcards', 's3');
                $giftcard->images()->create(['path' => $imagePath]);
            }
        }
        return redirect()->route('dashboard.giftcards.index')->with('success', 'Gift Card updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GiftCard $giftcard)
    {
        $giftcard->delete();
        return redirect()->route('dashboard.giftcards.index')->with('success', 'Gift Card deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $giftcard = GiftCard::findOrFail($id);
        $giftcard->is_active = $request->status;
        $giftcard->save();

        return redirect()->route('dashboard.giftcards.index')->with('success', 'Gift Card updated successfully.');
    }
}
