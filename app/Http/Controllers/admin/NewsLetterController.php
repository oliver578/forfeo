<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsLetter;
use Illuminate\Http\Request;

class NewsLetterController extends Controller
{
    public function index()
    {
        $newsLetters = NewsLetter::query()->orderBy('email')->paginate(10);
        return view('admin.newsLetters.index', compact('newsLetters'));
    }

    public function create()
    {
        return view('admin.newsLetters.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255'
        ]);
        $newsLetter = new NewsLetter();
        $newsLetter->email = $request->input('email');
        $newsLetter->save();
        return redirect()->route('dashboard.newsLetters.index')->with('success', 'NewsLetter created successfully.');
    }

    public function show(NewsLetter $newsLetter)
    {
        return view('admin.newsLetters.show', compact('newsLetter'));
    }

    public function edit(NewsLetter $newsLetter)
    {
        return view('admin.newsLetters.edit', compact('newsLetter'));
    }

    public function update(Request $request, NewsLetter $newsLetter)
    {
        $request->validate([
            'email' => 'required|email|max:255'
        ]);
        $newsLetter->email = $request->input('email');
        $newsLetter->save();
        return redirect()->route('dashboard.newsLetters.index')->with('success', 'NewsLetter updated successfully.');
    }

    public function destroy(NewsLetter $newsLetter)
    {
        $newsLetter->delete();
        return redirect()->route('dashboard.newsLetters.index')->with('success', 'NewsLetter deleted successfully.');
    }
}
