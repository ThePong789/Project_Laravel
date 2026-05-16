<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $rows = Role::whereNull('deleted_at')->get();
        return view('roles.index', compact('rows'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        // In RoleController@store
        $validated = $request->validate([
            'name' => [
                'required',
                'min:3',
                'max:100',
                \Illuminate\Validation\Rule::unique('roles')->whereNull('deleted_at'),
            ],
        ]);
        try {
            Role::create([
                'name' => $request->name,
                'description' => $request->description
            ]);
            return redirect()->route('roles.index');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function edit(string $id)
    {
        $row = Role::findOrFail($id);
        return view('roles.edit', compact('row'));
    }

    public function update(Request $request, string $id)
    {
        $row = Role::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|min:3|max:100|unique:roles,name,' . $id,
        ]);

        $row->update([
            'name' => $request->name,
            'description' => $request->description
        ]);

        return redirect()->route('roles.index');
    }

    public function destroy(string $id)
    {
        $row = Role::findOrFail($id);
        $row->delete();

        return redirect()->route('roles.index');
    }
}
