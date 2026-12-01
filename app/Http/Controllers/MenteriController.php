<?php

namespace App\Http\Controllers;

use App\Models\Menteri;
use Illuminate\Http\Request;

class MenteriController extends Controller
{
    public function index()
    {
        $menteris = Menteri::all();
        return view('menteri.index', compact('menteris'));
    }

    public function create()
    {
        return view('menteri.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menteri' => 'required',
            'nama_kementerian' => 'required',
            'periode' => 'required',
        ]);

        Menteri::create($request->all());

        return redirect()->route('menteri.index')
            ->with('success', 'Data Menteri berhasil ditambahkan.');
    }

    public function edit(Menteri $menteri)
    {
        return view('menteri.edit', compact('menteri'));
    }

    public function update(Request $request, Menteri $menteri)
    {
        $request->validate([
            'nama_menteri' => 'required',
            'nama_kementerian' => 'required',
            'periode' => 'required',
        ]);

        $menteri->update($request->all());

        return redirect()->route('menteri.index')
            ->with('success', 'Data Menteri berhasil diperbarui.');
    }

    public function destroy(Menteri $menteri)
    {
        $menteri->delete();

        return redirect()->route('menteri.index')
            ->with('success', 'Data Menteri berhasil dihapus.');
    }
}