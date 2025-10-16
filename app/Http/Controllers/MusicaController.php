<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Musica;
use App\Models\Artista;

class MusicaController extends Controller
{
    public function show()
    {
        $artistas = Artista::all();
        return view('musica_form', compact('artistas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'album' => 'nullable|max:255',
            'ano_lancamento' => 'nullable|integer',
            'letra' => 'required',
            'artista_id' => 'required|exists:artistas,id',
        ]);

        Musica::create($request->all());

        return redirect()->back()->with('success', 'Música cadastrada com sucesso!');
    }
}
