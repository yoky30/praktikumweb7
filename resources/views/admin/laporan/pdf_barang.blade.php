<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Barang</title>
    <style>
        @page { margin: 28px 32px; }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #1f2340;
            line-height: 1.45;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header-table td {
            border: 0;
            padding: 0 0 12px;
            vertical-align: bottom;
        }
        .brand {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #2563eb;
            margin-bottom: 4px;
        }
        h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #1f2340;
        }
        .meta {
            text-align: right;
            color: #747994;
            font-size: 10px;
        }
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 18px;
        }
        .summary-box {
            width: 50%;
            background: #f6f7fb;
            border: 1px solid #e9ebf3;
            border-radius: 6px;
            padding: 10px 14px;
        }
        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #747994;
        }
        .summary-value {
            font-size: 15px;
            font-weight: bold;
            color: #1f2340;
            margin-top: 2px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th {
            background: #f4f6fc;
            color: #5a607f;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 9px 10px;
            border-top: 1px solid #dfe2ee;
            border-bottom: 1.5px solid #2563eb;
            text-align: left;
        }
        .data-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e9ebf3;
            vertical-align: middle;
        }
        .data-table tbody tr:nth-child(even) {
            background: #fafbfe;
        }
        .data-table tfoot td {
            background: #f4f6fc;
            font-weight: bold;
            border-top: 1.5px solid #dfe2ee;
            border-bottom: 1px solid #dfe2ee;
            padding: 9px 10px;
        }
        .num { text-align: right; }
        .muted { color: #747994; }
        .empty {
            text-align: center;
            color: #747994;
            padding: 24px 10px;
        }
        .footer {
            margin-top: 22px;
            font-size: 9.5px;
            color: #747994;
            text-align: right;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td>
                <div class="brand">Aplikasi Inventaris</div>
                <h1>Laporan Data Barang</h1>
            </td>
            <td class="meta">
                Dicetak pada {{ now()->format('d/m/Y H:i') }}<br>
                Total: {{ $barang->count() }} item
            </td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td class="summary-box">
                <div class="summary-label">Jumlah Jenis Barang</div>
                <div class="summary-value">{{ number_format($barang->count(), 0, ',', '.') }}</div>
            </td>
            <td class="summary-box">
                <div class="summary-label">Total Stok Keseluruhan</div>
                <div class="summary-value">{{ number_format($total_stok, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 36px;">No</th>
                <th style="width: 110px;">Kode</th>
                <th>Nama Barang</th>
                <th class="num" style="width: 80px;">Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barang as $b)
                <tr>
                    <td class="muted">{{ $loop->iteration }}</td>
                    <td>{{ $b->kode }}</td>
                    <td>{{ $b->nama }}</td>
                    <td class="num">{{ number_format((int) $b->stok, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty">Belum ada data barang.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($barang->isNotEmpty())
            <tfoot>
                <tr>
                    <td colspan="3" class="num">Total Stok</td>
                    <td class="num">{{ number_format($total_stok, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <div class="footer">
        Dicetak otomatis dari Sistem Inventaris
    </div>
</body>
</html>
