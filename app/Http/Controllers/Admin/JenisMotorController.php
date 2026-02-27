<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisMotor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisMotorController extends Controller
{
    public function index()
    {
        $items = JenisMotor::latest()->paginate(10);
        return view('admin.jenis-motor.index', compact('items'));
    }

    public function create()
    {
        $jenisOptions = [
            'Bebek','Skuter','Dual Sport','Naked Sport','Sport Bike','Retro','Cruiser',
            'Sport Touring','Dirt Bike','Motocross','Scrambler','ATV','Motor Adventure','Lainnya'
        ];

        return view('admin.jenis-motor.create', compact('jenisOptions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'merk' => ['required','string','max:255'],
            'jenis' => ['required','in:Bebek,Skuter,Dual Sport,Naked Sport,Sport Bike,Retro,Cruiser,Sport Touring,Dirt Bike,Motocross,Scrambler,ATV,Motor Adventure,Lainnya'],
            'deskripsi_jenis' => ['required','string','max:255'],
            'image_url' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        if ($request->hasFile('image_url')) {
            $data['image_url'] = $request->file('image_url')->store('jenis_motor', 'public');
        }

        JenisMotor::create($data);

        return redirect()->route('admin.jenis-motor.index')->with('success', 'Jenis Motor berhasil dibuat.');
    }

    public function show(JenisMotor $jenis_motor)
    {
        return view('admin.jenis-motor.show', ['item' => $jenis_motor]);
    }

    public function edit(JenisMotor $jenis_motor)
    {
        $jenisOptions = [
            'Bebek','Skuter','Dual Sport','Naked Sport','Sport Bike','Retro','Cruiser',
            'Sport Touring','Dirt Bike','Motocross','Scrambler','ATV','Motor Adventure','Lainnya'
        ];

        return view('admin.jenis-motor.edit', ['item' => $jenis_motor, 'jenisOptions' => $jenisOptions]);
    }

    public function update(Request $request, JenisMotor $jenis_motor)
    {
        $data = $request->validate([
            'merk' => ['required','string','max:255'],
            'jenis' => ['required','in:Bebek,Skuter,Dual Sport,Naked Sport,Sport Bike,Retro,Cruiser,Sport Touring,Dirt Bike,Motocross,Scrambler,ATV,Motor Adventure,Lainnya'],
            'deskripsi_jenis' => ['required','string','max:255'],
            'image_url' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        if ($request->hasFile('image_url')) {
            if ($jenis_motor->image_url) {
                Storage::disk('public')->delete($jenis_motor->image_url);
            }
            $data['image_url'] = $request->file('image_url')->store('jenis_motor', 'public');
        }

        $jenis_motor->update($data);

        return redirect()->route('admin.jenis-motor.index')->with('success', 'Jenis Motor berhasil diupdate.');
    }

    public function destroy(JenisMotor $jenis_motor)
    {
        if ($jenis_motor->image_url) {
            Storage::disk('public')->delete($jenis_motor->image_url);
        }

        $jenis_motor->delete();

        return redirect()->route('admin.jenis-motor.index')->with('success', 'Jenis Motor berhasil dihapus.');
    }
}