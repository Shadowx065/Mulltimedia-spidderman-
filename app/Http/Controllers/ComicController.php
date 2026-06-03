<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comic;
use Illuminate\Http\Request;

class ComicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $comics = Comic::all();

    return view('comics.index', compact('comics'));
}

    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    return view('comics.create');
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'titulo' => 'required'
    ]);

    $datos = $request->only([
        'titulo',
        'descripcion',
        'autor',
        'editorial',
        'numero',
        'anio'
    ]);

    if ($request->hasFile('portada')) {

        $archivo = $request->file('portada');

        $nombre = time() . '.' . $archivo->getClientOriginalExtension();

        $archivo->move(public_path('portadas'), $nombre);

        $datos['portada'] = asset('portadas/' . $nombre);
    }

    Comic::create($datos);

    return redirect()
        ->route('comics.index')
        ->with('success', 'Comic agregado correctamente.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
