<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class SiteCategoryController extends Controller
{
    public function index()
    {  
    
    $categories = Category::with('giftCards')
        ->whereHas('giftCards', function ($query) {
            $query->active()->notExpired()->inStock();
        })
        ->orderBy('created_at', 'desc')
        ->paginate(12);

    if ($categories->isEmpty()) {
        return redirect()->route('home')->with('error', 'No categories found with active gift cards.');
    }
                        
    return view('site.category.index', compact('categories'));
    }

    public function show($id)
    {
        $category = Category::with(['giftCards' => function ($query) {
                    $query->active()->notExpired()->inStock();
                }])->findOrFail($id);

                // Récupération des forfaits cadeaux de la categorie
                $giftCards = $category->giftCards()
                    ->active()
                    ->partnerValidated()
                    ->notExpired()
                    ->inStock()
                    ->paginate(6);
                    
        return view('site.category.show', compact('category', 'giftCards'));
    }
    
}
