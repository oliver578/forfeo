<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::query()
            ->with('menu')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('admin.pages.index', compact('pages'));
    }
    
    public function create()
    {
        $menus = Menu::all();
        return view('admin.pages.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'menu_id' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);
        
        $page = new Page();
        $page->title = $request->input('title');
        $page->content = $request->input('content');
        $page->menu_id = $request->input('menu_id');
        $page->save();
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('images', 'public');
            $page->image = $imagePath;
            $page->save();
        }

        return redirect()->route('dashboard.pages.index')->with('success', 'Page created successfully.');
    }

    public function show(Page $page)
    {
        return view('admin.pages.show', compact('page'));
    }

    public function edit(Page $page)
    {
        $menus = Menu::all();
        return view('admin.pages.edit', compact('page', 'menus'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'menu_id' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
        ]);

        $page->title = $request->input('title');
        $page->content = $request->input('content');
        $page->menu_id = $request->input('menu_id');
        $page->save();
        if ($request->hasFile('image')) {
            if ($page->image) {
                Storage::disk('public')->delete($page->image);
            }
            $imagePath = $request->file('image')->store('images', 'public');
            $page->image = $imagePath;
            $page->save();
        }

        return redirect()->route('dashboard.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('dashboard.pages.index')->with('success', 'Page deleted successfully.');
    }
}
