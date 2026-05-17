<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beasiswa;

class BeasiswaController extends Controller
{
    public function index()
    {
        $beasiswas = Beasiswa::all();

        return view('beasiswa.index', compact('beasiswas'));
    }

    public function create()
    {
        return view('beasiswa.create');
    }

    public function store(Request $request)
    {
        Beasiswa::create([
            'nama_beasiswa' => $request->nama_beasiswa,
            'penyelenggara' => $request->penyelenggara,
            'jenjang' => $request->jenjang,
            'deadline' => $request->deadline,
            'link' => $request->link,
        ]);

        return redirect('/beasiswa');
    }

    public function edit($id)
    {
        $beasiswa = Beasiswa::findOrFail($id);
        return view('beasiswa.edit', compact('beasiswa'));
    }

    public function update(Request $request, $id)
    {
        $beasiswa = Beasiswa::findOrFail($id);

        $beasiswa->update([
            'nama_beasiswa' => $request->nama_beasiswa,
            'penyelenggara' => $request->penyelenggara,
            'jenjang' => $request->jenjang,
            'deadline' => $request->deadline,
            'link' => $request->link,
        ]);

        return redirect('/beasiswa');
    }

    public function destroy($id)
    {
        $beasiswa = Beasiswa::findOrFail($id);
        $beasiswa->delete();

        return redirect('/beasiswa');
    }
}
