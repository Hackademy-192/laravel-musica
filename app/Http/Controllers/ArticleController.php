<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->get();

        return view('articles.index', ['articles' => $articles]);
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:30',
            'content' => 'required|min:15',
            'image' => 'nullable|image|max:2048',
        ], [
            'title.required' => 'Il titolo è obbligatorio.',
            'title.min' => 'Il titolo deve contenere almeno 3 caratteri.',
            'title.max' => 'Il titolo può contenere al massimo 30 caratteri.',
            'content.required' => 'Il contenuto è obbligatorio.',
            'content.min' => 'Il contenuto deve contenere almeno 15 caratteri.',
            'image.image' => 'Il file deve essere un\'immagine.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        Article::create([
            'title' => $request->title,
            'content' => $request->content,
            'image_path' => $imagePath,
        ]);

        return redirect()->route('articles.index')->with('success', 'Articolo pubblicato!');
    }
}