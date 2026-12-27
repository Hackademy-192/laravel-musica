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
        ]);

        $path = $request->file('audio')->store('songs', 'public');

        Song::create([
            'title' => $request->title,
            'artist' => $request->artist,
            'audio_path' => $path,
        ]);

        return redirect()->route('songs.index')->with('success', 'Canzone caricata!');
    }
}