<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barang = [
            ['kode' => 'ATK-001', 'nama' => 'Kertas HVS A4 80 gsm', 'stok' => 48],
            ['kode' => 'ATK-002', 'nama' => 'Kertas HVS F4 70 gsm', 'stok' => 36],
            ['kode' => 'ATK-003', 'nama' => 'Pulpen Gel Hitam', 'stok' => 32],
            ['kode' => 'ATK-004', 'nama' => 'Spidol Whiteboard', 'stok' => 3],
            ['kode' => 'ATK-005', 'nama' => 'Stapler Medium', 'stok' => 12],
            ['kode' => 'ATK-006', 'nama' => 'Isi Staples No. 10', 'stok' => 64],
            ['kode' => 'ATK-007', 'nama' => 'Map Plastik F4', 'stok' => 25],
            ['kode' => 'ATK-008', 'nama' => 'Buku Agenda Rapat', 'stok' => 4],
            ['kode' => 'ATK-009', 'nama' => 'Stopmap Karton Biru', 'stok' => 22],
            ['kode' => 'ATK-010', 'nama' => 'Lem Kertas Stik', 'stok' => 30],
            ['kode' => 'ATK-011', 'nama' => 'Gunting Kertas', 'stok' => 9],
            ['kode' => 'ATK-012', 'nama' => 'Tinta Printer Hitam', 'stok' => 7],
            ['kode' => 'ATK-013', 'nama' => 'Amplop Coklat A4', 'stok' => 90],
            ['kode' => 'ATK-014', 'nama' => 'Binder Clip No. 200', 'stok' => 18],
            ['kode' => 'ELK-001', 'nama' => 'Mouse Wireless', 'stok' => 11],
            ['kode' => 'ELK-002', 'nama' => 'Keyboard USB', 'stok' => 8],
            ['kode' => 'ELK-003', 'nama' => 'Kabel HDMI 1,5 Meter', 'stok' => 5],
            ['kode' => 'ELK-004', 'nama' => 'Lampu LED 12 Watt', 'stok' => 27],
            ['kode' => 'ELK-005', 'nama' => 'Kabel Roll 5 Meter', 'stok' => 6],
            ['kode' => 'ELK-006', 'nama' => 'Baterai AA Alkaline', 'stok' => 60],
            ['kode' => 'ELK-007', 'nama' => 'Baterai AAA Alkaline', 'stok' => 42],
            ['kode' => 'ELK-008', 'nama' => 'Flashdisk 32 GB', 'stok' => 10],
            ['kode' => 'ELK-009', 'nama' => 'Headset Call Center', 'stok' => 3],
            ['kode' => 'ELK-010', 'nama' => 'Remote AC Universal', 'stok' => 7],
            ['kode' => 'ELK-011', 'nama' => 'Router Wi-Fi', 'stok' => 9],
            ['kode' => 'ELK-012', 'nama' => 'Webcam Full HD', 'stok' => 7],
            ['kode' => 'MBL-001', 'nama' => 'Meja Kerja Kayu 120 cm', 'stok' => 8],
            ['kode' => 'MBL-002', 'nama' => 'Kursi Kerja Ergonomis', 'stok' => 6],
            ['kode' => 'MBL-003', 'nama' => 'Lemari Arsip 4 Pintu', 'stok' => 2],
            ['kode' => 'MBL-004', 'nama' => 'Rak Buku 3 Tingkat', 'stok' => 5],
            ['kode' => 'MBL-005', 'nama' => 'Meja Rapat 8 Orang', 'stok' => 1],
            ['kode' => 'MBL-006', 'nama' => 'Kursi Tunggu Besi 3 in 1', 'stok' => 8],
            ['kode' => 'MBL-007', 'nama' => 'Papan Tulis Kaca 120x80 cm', 'stok' => 2],
            ['kode' => 'MBL-008', 'nama' => 'Filling Cabinet 4 Laci', 'stok' => 3],
            ['kode' => 'MBL-009', 'nama' => 'Meja Komputer 120 cm', 'stok' => 6],
            ['kode' => 'MBL-010', 'nama' => 'Rak Sepatu 4 Tingkat', 'stok' => 10],
            ['kode' => 'BRS-001', 'nama' => 'Sapu Ijuk', 'stok' => 14],
            ['kode' => 'BRS-002', 'nama' => 'Pengki Plastik', 'stok' => 16],
            ['kode' => 'BRS-003', 'nama' => 'Tempat Sampah 12 Liter', 'stok' => 20],
            ['kode' => 'BRS-004', 'nama' => 'Pembersih Lantai 2 Liter', 'stok' => 24],
            ['kode' => 'BRS-005', 'nama' => 'Kain Lap Microfiber', 'stok' => 30],
            ['kode' => 'BRS-006', 'nama' => 'Pewangi Ruangan', 'stok' => 5],
            ['kode' => 'BRS-007', 'nama' => 'Sabun Cuci Tangan 2 Liter', 'stok' => 9],
            ['kode' => 'BRS-008', 'nama' => 'Kantong Sampah Hitam 50 pcs', 'stok' => 15],
            ['kode' => 'PRT-001', 'nama' => 'Jam Dinding', 'stok' => 12],
            ['kode' => 'PRT-002', 'nama' => 'Payung Lipat', 'stok' => 10],
            ['kode' => 'PRT-003', 'nama' => 'Kotak P3K', 'stok' => 7],
            ['kode' => 'PRT-004', 'nama' => 'Gembok Kombinasi', 'stok' => 6],
            ['kode' => 'PRT-005', 'nama' => 'Lampu Darurat', 'stok' => 3],
            ['kode' => 'PRT-006', 'nama' => 'Tangga Lipat 2 Meter', 'stok' => 4],
        ];

        foreach ($barang as $item) {
            Barang::updateOrCreate(['kode' => $item['kode']], $item);
        }
    }
}
