<?php

namespace App\Http\Controllers;

use App\Models\testing;
use Illuminate\Http\Request;

class TestingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $artikels = testing::all();
        return view('artikel.index' , compact('artikels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('artikel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string',
            'penulis' => 'required|string',
            'ketegori' => 'string',
            'konten' => 'required|string'
        ]);

        testing::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'kategori' => $request->kategori,
            'konten' => $request->konten
        ]);

        return redirect()->route('artikel.index')->with('success', 'berhasil membuat artikel');

    }

    /**
     * Display the specified resource.
     */
    public function show(testing $testing)
    {
        return view('artikel.edit', compact('artikels'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(testing $testing)
    {
        $artikels = testing::find($testing)->first();    
         return view('artikel.edit', compact('artikels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, testing $testing)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'kategori' => 'required',
            'konten' => 'required'
        ]);

        $testing->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'kategori' => $request->kategori,
            'konten' => $request->konten

        ]);

        return redirect()->route('artikel.index')->with('success', 'artikel berhasil di edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(testing $testing)
    {
        $testing->delete();
        return redirect()->route('artikel.index')->with('success', 'yahh, artikelnya di hapus :/');
    }
}
