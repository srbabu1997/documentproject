<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
    {
        $documents = Document::latest()->paginate(10);
        return view('admin.documents.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.documents.create');
    }

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'file' => 'required|file',
    ]);

    $filePath = $request->file('file')->store('documents', 'public');

    Document::create([
        'title' => $request->title,
        'description' => $request->description,
        'file_path' => $filePath,
        'price' => $request->price ?? 0,
        'is_paid' => $request->is_paid ? 1 : 0,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Document created successfully!'
    ]);
}

    public function edit(Document $document)
    {
        return view('admin.documents.edit', compact('document'));
    }

  public function update(Request $request, Document $document)
{
    // dd($request->all());
    $data = $request->validate([
        'title' => 'required',
    ]);

    if ($request->hasFile('file')) {
        $data['file_path'] = $request->file('file')
            ->store('documents', 'public');
    }

    $data['description'] = $request->description;
    $data['price'] = $request->price ?? 0;
    $data['is_paid'] = $request->is_paid ? 1 : 0;

    $document->update($data);

    return response()->json([
        'status' => true,
        'message' => 'Document updated successfully'
    ]);
}


    public function destroy(Document $document)
    {
        $document->delete();
        return back()->with('success','Deleted successfully');
    }

}
