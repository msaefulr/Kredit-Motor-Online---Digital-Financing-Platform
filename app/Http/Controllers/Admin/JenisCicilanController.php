<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisCicilan;
use Illuminate\Http\Request;

class JenisCicilanController extends Controller
{
    public function index()
    {
        $items = JenisCicilan::latest()->paginate(10);
        return view('admin.jenis-cicilan.index', compact('items'));
    }

    public function create()
    {
        return view('admin.jenis-cicilan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lama_cicilan' => ['required','integer','min:1'],
            'margin_kredit' => ['required','numeric','min:0'],
        ]);

        JenisCicilan::create($data);

        return redirect()->route('admin.jenis-cicilan.index')->with('success', 'Jenis cicilan berhasil dibuat.');
    }

    public function show(JenisCicilan $jenis_cicilan)
    {
        return view('admin.jenis-cicilan.show', ['item' => $jenis_cicilan]);
    }

    public function edit(JenisCicilan $jenis_cicilan)
    {
        return view('admin.jenis-cicilan.edit', ['item' => $jenis_cicilan]);
    }

    public function update(Request $request, JenisCicilan $jenis_cicilan)
    {
        $data = $request->validate([
            'lama_cicilan' => ['required','integer','min:1'],
            'margin_kredit' => ['required','numeric','min:0'],
        ]);

        $jenis_cicilan->update($data);

        return redirect()->route('admin.jenis-cicilan.index')->with('success', 'Jenis cicilan berhasil diupdate.');
    }

    public function destroy(JenisCicilan $jenis_cicilan)
    {
        $jenis_cicilan->delete();

        return redirect()->route('admin.jenis-cicilan.index')->with('success', 'Jenis cicilan berhasil dihapus.');
    }
}