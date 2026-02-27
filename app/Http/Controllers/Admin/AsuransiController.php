<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asuransi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AsuransiController extends Controller
{
    public function index()
    {
        $items = Asuransi::latest()->paginate(10);
        return view('admin.asuransi.index', compact('items'));
    }

    public function create()
    {
        return view('admin.asuransi.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan_asuransi' => ['required','string','max:255'],
            'nama_asuransi' => ['required','string','max:255'],
            'margin_asuransi' => ['required','numeric','min:0'],
            'no_rekening' => ['required','string','max:255'],
            'url_logo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        if ($request->hasFile('url_logo')) {
            $data['url_logo'] = $request->file('url_logo')->store('asuransi/logo', 'public');
        }

        Asuransi::create($data);

        return redirect()->route('admin.asuransi.index')->with('success', 'Asuransi berhasil dibuat.');
    }

    public function show(Asuransi $asuransi)
    {
        return view('admin.asuransi.show', ['item' => $asuransi]);
    }

    public function edit(Asuransi $asuransi)
    {
        return view('admin.asuransi.edit', ['item' => $asuransi]);
    }

    public function update(Request $request, Asuransi $asuransi)
    {
        $data = $request->validate([
            'nama_perusahaan_asuransi' => ['required','string','max:255'],
            'nama_asuransi' => ['required','string','max:255'],
            'margin_asuransi' => ['required','numeric','min:0'],
            'no_rekening' => ['required','string','max:255'],
            'url_logo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        if ($request->hasFile('url_logo')) {
            if ($asuransi->url_logo) {
                Storage::disk('public')->delete($asuransi->url_logo);
            }
            $data['url_logo'] = $request->file('url_logo')->store('asuransi/logo', 'public');
        }

        $asuransi->update($data);

        return redirect()->route('admin.asuransi.index')->with('success', 'Asuransi berhasil diupdate.');
    }

    public function destroy(Asuransi $asuransi)
    {
        if ($asuransi->url_logo) {
            Storage::disk('public')->delete($asuransi->url_logo);
        }

        $asuransi->delete();

        return redirect()->route('admin.asuransi.index')->with('success', 'Asuransi berhasil dihapus.');
    }
}