<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisMotor;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    public function index()
    {
        $items = Motor::with('jenis')->latest()->paginate(10);
        return view('admin.motor.index', compact('items'));
    }

    public function create()
    {
        $jenisMotors = JenisMotor::orderBy('merk')->orderBy('jenis')->get();
        return view('admin.motor.create', compact('jenisMotors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_motor' => ['required','string','max:255'],
            'id_jenis' => ['required','exists:jenis_motor,id'],
            'harga_jual' => ['required','integer','min:0'],
            'deskripsi_motor' => ['required','string'],
            'warna' => ['required','string','max:255'],
            'kapasitas_mesin' => ['required','string','max:50'],
            'tahun_produksi' => ['required','string','max:10'],
            'stok' => ['required','integer','min:0'],

            'foto1' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'foto2' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'foto3' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        foreach (['foto1','foto2','foto3'] as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $request->file($field)->store("motor/{$field}", 'public');
            }
        }

        Motor::create($data);

        return redirect()->route('admin.motor.index')->with('success', 'Motor berhasil dibuat.');
    }

    public function show(Motor $motor)
    {
        $motor->load('jenis');
        return view('admin.motor.show', ['item' => $motor]);
    }

    public function edit(Motor $motor)
    {
        $jenisMotors = JenisMotor::orderBy('merk')->orderBy('jenis')->get();
        return view('admin.motor.edit', ['item' => $motor, 'jenisMotors' => $jenisMotors]);
    }

    public function update(Request $request, Motor $motor)
    {
        $data = $request->validate([
            'nama_motor' => ['required','string','max:255'],
            'id_jenis' => ['required','exists:jenis_motor,id'],
            'harga_jual' => ['required','integer','min:0'],
            'deskripsi_motor' => ['required','string'],
            'warna' => ['required','string','max:255'],
            'kapasitas_mesin' => ['required','string','max:50'],
            'tahun_produksi' => ['required','string','max:10'],
            'stok' => ['required','integer','min:0'],

            'foto1' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'foto2' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'foto3' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ]);

        foreach (['foto1','foto2','foto3'] as $field) {
            if ($request->hasFile($field)) {
                if ($motor->{$field}) {
                    Storage::disk('public')->delete($motor->{$field});
                }
                $data[$field] = $request->file($field)->store("motor/{$field}", 'public');
            }
        }

        $motor->update($data);

        return redirect()->route('admin.motor.index')->with('success', 'Motor berhasil diupdate.');
    }

    public function destroy(Motor $motor)
    {
        foreach (['foto1','foto2','foto3'] as $field) {
            if ($motor->{$field}) {
                Storage::disk('public')->delete($motor->{$field});
            }
        }

        $motor->delete();

        return redirect()->route('admin.motor.index')->with('success', 'Motor berhasil dihapus.');
    }
}