<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MetodeBayar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MetodeBayarController extends Controller
{
    public function index()
    {
        $items = MetodeBayar::latest()->paginate(10);
        return view('admin.metode-bayar.index', compact('items'));
    }

    public function create()
    {
        return view('admin.metode-bayar.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'metode_pembayaran' => ['required','string','max:255'],
            'tempat_bayar' => ['required','string','max:255'],
            'no_rekening' => ['required','string','max:255'],
            'url_logo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        if ($request->hasFile('url_logo')) {
            $data['url_logo'] = $request->file('url_logo')->store('metode_bayar/logo', 'public');
        }

        MetodeBayar::create($data);

        return redirect()->route('admin.metode-bayar.index')->with('success', 'Metode bayar berhasil dibuat.');
    }

    public function show(MetodeBayar $metode_bayar)
    {
        return view('admin.metode-bayar.show', ['item' => $metode_bayar]);
    }

    public function edit(MetodeBayar $metode_bayar)
    {
        return view('admin.metode-bayar.edit', ['item' => $metode_bayar]);
    }

    public function update(Request $request, MetodeBayar $metode_bayar)
    {
        $data = $request->validate([
            'metode_pembayaran' => ['required','string','max:255'],
            'tempat_bayar' => ['required','string','max:255'],
            'no_rekening' => ['required','string','max:255'],
            'url_logo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        if ($request->hasFile('url_logo')) {
            if ($metode_bayar->url_logo) {
                Storage::disk('public')->delete($metode_bayar->url_logo);
            }
            $data['url_logo'] = $request->file('url_logo')->store('metode_bayar/logo', 'public');
        }

        $metode_bayar->update($data);

        return redirect()->route('admin.metode-bayar.index')->with('success', 'Metode bayar berhasil diupdate.');
    }

    public function destroy(MetodeBayar $metode_bayar)
    {
        if ($metode_bayar->url_logo) {
            Storage::disk('public')->delete($metode_bayar->url_logo);
        }

        $metode_bayar->delete();

        return redirect()->route('admin.metode-bayar.index')->with('success', 'Metode bayar berhasil dihapus.');
    }
}