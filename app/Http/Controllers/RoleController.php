<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::latest()->get();

        return view('role.index', compact('roles'));
    }

    public function create()
    {
        return view('role.create');
    }

    public function store(Request $request)
    {
        Role::create([
            'name' => $request->name
        ]);

        return redirect()->route('role.index');
    }

    public function edit($id)
    {
        $role = Role::findById($id);

        return view('role.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findById($id);

        $role->update([
            'name' => $request->name
        ]);

        return redirect()->route('role.index');
    }

    public function destroy($id)
    {
        Role::findById($id)->delete();

        return redirect()->route('role.index');
    }
}