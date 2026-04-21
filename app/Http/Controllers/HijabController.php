<?php

namespace App\Http\Controllers;

use App\Models\Hijab;
use Illuminate\Http\Request;

class HijabController extends Controller
{
    public function index()
    {
        $hijabs = Hijab::all();
        return view('hijab.index', compact('hijabs'));
    }

    public function create()
    {
        return view('hijab.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        Hijab::create($request->all());
        return redirect('/hijab')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $hijab = Hijab::findOrFail($id);
        return view('hijab.edit', compact('hijab'));
    }

    public function update(Request $request, $id)
    {
        $hijab = Hijab::findOrFail($id);

        $hijab->update($request->all());
        return redirect('/hijab')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $hijab = Hijab::findOrFail($id);
        $hijab->delete();

        return redirect('/hijab')->with('success', 'Data berhasil dihapus');
    }
}
