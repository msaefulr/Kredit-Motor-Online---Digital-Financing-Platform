<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kredit;
use App\Models\MetodeBayar;
use Illuminate\Http\Request;

class KreditAdminController extends Controller
{
    public function updateMetodeBayar(Request $request, Kredit $kredit)
    {
        $data = $request->validate([
            'id_metode_bayar' => ['required','exists:metode_bayar,id']
        ]);

        $kredit->update([
            'id_metode_bayar' => $data['id_metode_bayar']
        ]);

        return back()->with('success', 'Metode bayar berhasil diupdate.');
    }
}