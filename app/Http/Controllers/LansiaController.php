<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use Illuminate\Http\Request;

class LansiaController extends Controller
{
   public function index(Request $request)
{
    $query = Lansia::query();

    if($request->search){

        $query->where('nama', 'like', '%'.$request->search.'%');

    }

    $lansias = $query->latest()->get();

    return view('lansia.index', compact('lansias'));
}

    public function create()
    {
        return view('lansia.create');
    }
     public function store(Request $request)
    {
        Lansia::create($request->all());

        return redirect()->route('lansia.index')
            ->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $lansia = Lansia::findOrFail($id);
        return view('lansia.edit', compact('lansia'));
    }

    public function update(Request $request, $id)
    {
        $lansia = Lansia::findOrFail($id);
        $lansia->update($request->all());

        return redirect()->route('lansia.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Lansia::destroy($id);

        return redirect()->route('lansia.index')
            ->with('success', 'Data berhasil dihapus');
    }
}