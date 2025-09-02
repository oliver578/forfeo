<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller

{
    
    public function index()
    {
        $list = Document::all();
        return view('documents.index', ['documents' => $list]);
    }
    public function show($id)
    {
        $document = Document::find($id);
        return view('documents.show', ['document' => $document]);
    }
    public function create() 
    {
        // Logic to show form for creating a new document
        return view('documents.create');
       
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
        ]);

        $document = new Document();
        $document->name = $request->name;
        $document->path = '$request->path';
        $document->content_type = '$request->content_type';
        $document->type = $request->type;
        $document->save();
        return redirect()->route('documents.index')->with('success', 'Document created successfully');
    }

    public function edit($id)
    {
        $document = Document::find($id);
        return view('documents.edit', ['document' => $document]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:50',
        ]);

        $document = Document::find($id);
        if (!$document) {
            return redirect()->route('documents.index')->with('error', 'Document not found');
        }

        $document->name = $request->name;
        $document->type = $request->type;
        $document->save();

        return redirect()->route('documents.index')->with('success', 'Document updated successfully');
    }
    public function destroy($id)
    {
        $document = Document::find($id);
        return redirect()->route('documents.index')->with('success', 'Document deleted successfully');
    }
    
}
