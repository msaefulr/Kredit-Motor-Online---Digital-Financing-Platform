<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\Pelanggan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function generate(Request $request, Angsuran $angsuran)
    {
        $email = $request->user()->email;
        $pelanggan = Pelanggan::where('email', $email)->firstOrFail();

        $angsuran->load('kredit.pengajuanKredit.motor.jenis');

        if (
            !$angsuran->kredit ||
            !$angsuran->kredit->pengajuanKredit ||
            $angsuran->kredit->pengajuanKredit->id_pelanggan !== $pelanggan->id
        ) {
            abort(403);
        }

        $invoiceNumber = 'INV-' . str_pad($angsuran->id, 6, '0', STR_PAD_LEFT);

        $pdf = Pdf::loadView('invoice.angsuran', [
            'angsuran' => $angsuran,
            'invoiceNumber' => $invoiceNumber,
        ]);

        return $pdf->download($invoiceNumber . '.pdf');
    }
}