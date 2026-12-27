<?php

namespace App\Http\Controllers;

use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    public function index()
    {
        $songs = Song::latest()->get();

        return view('songs.index', ['songs' => $songs]);
    }

    public function create()
    {
        return view('songs.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'audio' => 'required|file|mimes:mp3,wav,ogg|max:20480',
            'cover' => 'nullable|image|max:2048',
        ]);

        $audioPath = $request->file('audio')->store('songs', 'public');

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        Song::create([
            'title' => $request->title,
            'artist' => $request->artist,
            'audio_path' => $audioPath,
            'cover_path' => $coverPath,
        ]);

        return redirect()->route('songs.index')->with('success', 'Canzone caricata!');
    }
}