<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    public function index(Request $request)
    {
        $query = Translation::query();

        $locale = $request->locale ?? 'fr';
        // Filtrage par locale
        $query->where('locale', $locale);

        // Recherche sur clé ou valeur
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('key', 'like', "%$search%")
                    ->orWhere('value', 'like', "%$search%");
            });
        }

        $translations = $query->orderBy('key')->paginate(10)->appends($request->query());

        return view('admin.translations.index', compact('translations'));
    }


    public function create()
    {
        return view('admin.translations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|max:255',
            "value" => 'required|string|max:255'
        ]);
        $translation = new Translation();
        $translation->key = $request->input('key');
        $translation->value = $request->input('value');
        $translation->save();

        return redirect()->route('dashboard.translations.index')->with('success', 'Translation created successfully.');
    }

    public function show(Translation $translation)
    {
        return view('admin.translations.show', compact('translation'));
    }

    public function edit(Translation $translation)
    {
        return view('admin.translations.edit', compact('translation'));
    }

    public function update(Request $request, Translation $translation)
    {
        $request->validate([
            'key' => 'required|string|max:255',
            "value" => 'required|string|max:255'
        ]);
        $translation->key = $request->input('key');
        $translation->value = $request->input('value');
        $translation->save();

        return redirect()->route('dashboard.translations.index')->with('success', 'Translation updated successfully.');
    }

    public function destroy(Translation $translation)
    {
        $translation->delete();

        return redirect()->route('dashboard.translations.index')->with('success', 'Translation deleted successfully.');
    }
}
