<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function admin()
    {
        $barang = Barang::all();
        $totalStok = (int) $barang->sum(fn (Barang $b) => (int) $b->stok);

        $menipis = $barang
            ->filter(fn (Barang $b) => (int) $b->stok <= 5)
            ->sortBy(fn (Barang $b) => (int) $b->stok)
            ->values();

        return view('admin.beranda', [
            'jumlah_barang' => $barang->count(),
            'total_stok' => $totalStok,
            'rata_stok' => $barang->count() > 0 ? (int) round($totalStok / $barang->count()) : 0,
            'stok_menipis' => $menipis->count(),
            'stok_sedang' => $barang->filter(fn (Barang $b) => (int) $b->stok > 5 && (int) $b->stok <= 20)->count(),
            'stok_aman' => $barang->filter(fn (Barang $b) => (int) $b->stok > 20)->count(),
            'jumlah_pengguna' => User::count(),
            'barang_menipis' => $menipis->take(6),
            'barang_terbanyak' => $barang->sortByDesc(fn (Barang $b) => (int) $b->stok)->take(5)->values(),
        ]);
    }

    public function barang(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $barang = Barang::query()
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($query) use ($cari) {
                    $query->where('kode', 'like', '%'.$cari.'%')
                        ->orWhere('nama', 'like', '%'.$cari.'%');
                });
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.barang.index', compact('barang', 'cari'));
    }

    public function tambah_barang()
    {
        return view('admin.barang.tambah');
    }

    public function simpan_barang(Request $request)
    {
        Barang::create($this->validasi($request));
        notify()->success('Barang berhasil disimpan', 'Berhasil');

        return redirect('/admin/barang');
    }

    public function edit_barang($id)
    {
        $barang = Barang::findOrFail($id);

        return view('admin.barang.edit', compact('barang'));
    }

    public function update_barang(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);
        $barang->update($this->validasi($request, $barang));
        notify()->success('Barang berhasil diperbarui', 'Berhasil');

        return redirect('/admin/barang');
    }

    public function delete_barang($id)
    {
        Barang::findOrFail($id)->delete();
        notify()->success('Barang berhasil dihapus', 'Berhasil');

        // Kembali ke halaman pertama agar tidak mendarat di halaman kosong.
        return redirect('/admin/barang');
    }

    private function validasi(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'kode' => ['required', 'string', 'max:255', Rule::unique('barang', 'kode')->ignore($barang?->id)],
            'nama' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
        ], [
            'required' => ':Attribute wajib diisi.',
            'unique' => ':Attribute sudah dipakai.',
            'integer' => ':Attribute harus berupa angka bulat.',
            'min' => ':Attribute tidak boleh kurang dari :min.',
            'max' => ':Attribute maksimal :max karakter.',
        ]);
    }
}
