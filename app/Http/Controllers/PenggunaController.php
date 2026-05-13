<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = User::latest()->get();

        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password)
        ]);

        return redirect()->route('pengguna.index');
    }

    public function edit($id)
    {
        $pengguna = User::findOrFail($id);

        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, $id)
    {
        $pengguna = User::findOrFail($id);

        $pengguna->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        return redirect()->route('pengguna.index');
    }

    public function destroy($id)
    {
        User::destroy($id);

        return redirect()->route('pengguna.index');
    }
}