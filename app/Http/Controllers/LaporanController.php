<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $barang = Barang::all();

        return view('admin.laporan.index', [
            'jumlah_barang' => $barang->count(),
            'total_stok' => (int) $barang->sum(fn (Barang $b) => (int) $b->stok),
            'stok_menipis' => $barang->filter(fn (Barang $b) => (int) $b->stok <= 5)->count(),
        ]);
    }

    public function cetak_barang()
    {
        $barang = Barang::orderBy('id')->get();
        $total_stok = (int) $barang->sum(fn (Barang $b) => (int) $b->stok);
        $stok_menipis = $barang->filter(fn (Barang $b) => (int) $b->stok <= 5)->count();
        $nomor = 'LAP-INV/'.now()->format('Y/m').'/'.str_pad((string) $barang->count(), 3, '0', STR_PAD_LEFT);

        $pdf = Pdf::loadView('admin.laporan.pdf_barang', compact('barang', 'total_stok', 'stok_menipis', 'nomor'))
            ->setPaper('a4', 'portrait');

        $pdf->render();

        $dompdf = $pdf->getDomPDF();
        $canvas = $dompdf->getCanvas();
        $font = $dompdf->getFontMetrics()->getFont('Helvetica', 'normal');
        $canvas->page_text(458, 818, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 8, [0.36, 0.42, 0.39]);

        return $pdf->stream('laporan-data-barang-'.now()->format('Y-m-d').'.pdf');
    }
}
