<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artista;

class ArtistaController extends Controller
{
    public function show()
    {
        return view('artista_form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:255',
            'genero' => 'nullable|max:255',
            'pais_origem' => 'nullable|max:255',
        ]);

        Artista::create($request->all());

        return redirect()->back()->with('success', 'Artista cadastrado com sucesso!');
    }
}
