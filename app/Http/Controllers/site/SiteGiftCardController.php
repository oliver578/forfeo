<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\City;
use App\Models\GiftCard;
use App\Services\UnsplashService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SiteGiftCardController extends Controller
{

     public function index(Request $request)
    {
        $query = GiftCard::available();
        
        // Si c'est une requête AJAX, on retourne les résultats filtrés
        if ($request->ajax()) {
            return $this->getFilteredResults($request);
        }
        
        // Recherche par terme général (titre, description)
        /*
        if ($request->filled('q')) {
            $searchTerm = $request->get('q');
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }
            */
        
        // Recherche par catégorie
        if ($request->filled('category')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('category_id', $request->category);
            });
        }
        
        // Recherche par ville (en supposant que les gift cards sont liées aux partenaires qui ont des villes)
        if ($request->filled('city_id')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('city_id', $request->city_id);
            });
        }
        
        // Recherche par établissement (nom du partenaire)
        if ($request->filled('establishment')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->establishment . '%')
                  ->orWhere('description', 'LIKE', '%' . $request->establishment . '%');
            });
        }
        
        // Affiche toutes les cartes à l'initial ou les résultats filtrés
        $giftCards = $query->with('images')->orderBy('created_at', 'desc')->paginate(12);
        
        // Données pour les filtres
        $categories = Category::withCount(['giftCards' => function($q) {
            $q->available();
        }])->get();
        
        $totalGiftCards = GiftCard::available()->count();
        
        // Paramètres de recherche pour affichage
        $searchParams = [
            'q' => $request->get('q'),
            'category' => $request->get('category'),
            'city_id' => $request->get('city_id'),
            'establishment' => $request->get('establishment'),
        ];
        
        // Obtenir le nom de la catégorie sélectionnée
        $selectedCategory = null;
        if ($request->filled('category')) {
            $selectedCategory = Category::find($request->get('category'));
        }
        
        return view('site.giftcards.index', compact(
            'giftCards', 
            'categories', 
            'totalGiftCards', 
            'searchParams', 
            'selectedCategory'
        ));
    }

    // Méthode pour obtenir les résultats filtrés (AJAX)
    private function getFilteredResults(Request $request)
    {
        $query = GiftCard::available();
        
        // Recherche par terme
        if ($request->filled('q')) {
            $searchTerm = $request->get('q');
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }
        
        // Recherche par ville
        if ($request->filled('city_id')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('city_id', $request->city_id);
            });
        }
        
        // Recherche par établissement
        if ($request->filled('establishment')) {
            $query->whereHas('partner', function($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->establishment . '%')
                  ->orWhere('description', 'LIKE', '%' . $request->establishment . '%');
            });
        }
        
        // Filtrer par prix (existant)
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->get('min_price'));
        }
        
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->get('max_price'));
        }
        
        // Tri
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'name_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }
        
        $giftCards = $query->paginate(12);
        
        // Données pour les filtres
        $categories = Category::query()->get();
        // Si c'est une requête AJAX, on retourne les résultats filtrés
        $html = view('site.giftcards.partials.cards', compact('giftCards'))->render();
        
        return response()->json([
            'html' => $html,
            'total' => $giftCards->total(),
            'pagination' => $giftCards->appends(request()->input())->links()->render()
        ]);
    }

    // Autocomplétion pour les gift cards
    public function searchApi(Request $request)
    {
        $searchTerm = $request->get('q');
        
        if (strlen($searchTerm) < 2) {
            return response()->json([]);
        }
        
        $suggestions = GiftCard::available()
        ->with('images')
        ->where(function($query) use ($searchTerm) {
            $query->where('title', 'like', "%{$searchTerm}%")
                ->orWhere('description', 'like', "%{$searchTerm}%");
        })
        ->limit(8)
        ->get()
        ->map(function($giftCard) {
            $firstImage = $giftCard->images->first();
            return [
                'id' => $giftCard->id,
                'title' => $giftCard->title,
                'price' => number_format($giftCard->price, 2),
                'image' => $firstImage ? bucket($firstImage->path) : asset('assets/img/default-image.jpg'),
                'url' => route('giftcards.show', $giftCard->id)
            ];
        });
        
        return response()->json($suggestions);
    }

    // Recherche de villes pour l'autocomplete
    public function searchCities(Request $request)
    {
        $query = $request->get('q', '');
        
        // Minimum 1 caractère pour déclencher la recherche
        if (strlen($query) < 1) {
            return response()->json([]);
        }
        
        // Recherche des villes qui commencent par la lettre tapée
        $cities = City::where('name', 'LIKE', $query . '%')
                     ->orderBy('name')
                     ->limit(10) // Limiter à 10 résultats
                     ->get(['id', 'name']);
        
        // Retourner les résultats en JSON
       return response()->json($cities);
    }

    public function show($id)
    {   
        $giftCard = GiftCard::with('images')->findOrFail($id);

         $categoryId = $giftCard->partner->category_id ?? null;

    // Construire la requête pour récupérer les giftCards de la même catégorie
    $query = GiftCard::available()->where('id', '!=', $id);

    if ($categoryId) {
        $query->whereHas('partner', function ($q) use ($categoryId) {
            $q->where('category_id', $categoryId);
        });
    }

  
    $giftCards = $query->paginate(6);

        return view('site.giftcards.show', compact('giftCard', 'giftCards'));
    }
    
    // Personnalisation de la forfait cadeau avec des images suggérées Api avec Unsplash
   

    public function customize($id)
{
    
    $giftCard = GiftCard::with(['partner.category'])->findOrFail($id);
    return view('site.giftcards.customize', compact('giftCard'));
}

}
