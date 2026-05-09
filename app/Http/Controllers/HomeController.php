<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
{
    $documents = Document::latest()->get();
    return view('welcome', compact('documents'));
}

public function show($id)
{
    $document = Document::findOrFail($id);
    return view('document-details', compact('document'));
}
}
