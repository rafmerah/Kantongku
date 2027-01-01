<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan — KantongKu</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 24px 16px 48px;
            background: #F4F3EF;
            color: #1C1B18;
            font: 400 13px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .sheet {
            max-width: 840px;
            margin: 0 auto;
            padding: 32px;
            background: #FFFFFF;
            border: 1px solid #E5E1D8;
            border-radius: 10px;
        }
        .action-bar {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            max-width: 840px;
            margin: 0 auto 16px;
        }
        .btn {
            height: 36px;
            padding: 0 14px;
            border: 1px solid #D0C9BC;
            border-radius: 6px;
            background: #FFFFFF;
            color: #1C1B18;
            font: 500 13px/1 inherit;
            cursor: pointer;
        }
        .btn-primary {
            border-color: #1F6F5B;
            background: #1F6F5B;
            color: #FFFFFF;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding-bottom: 16px;
            border-bottom: 2px solid #1C1B18;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.01em;
        }
        .header .sub {
            margin-top: 4px;
            color: #6E6A60;
            font-size: 12px;
        }
        .meta-right {
            text-align: right;
            font-size: 12px;
            color: #6E6A60;
        }
        .meta-right strong { color: #1C1B18; }
        .filter-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
        }
        .tag {
            padding: 3px 8px;
            border: 1px solid #E5E1D8;
            border-radius: 4px;
            background: #FAF9F6;
            font-size: 12px;
        }
        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-top: 20px;
        }
        .card {
            padding: 12px 14px;
            border: 1px solid #E5E1D8;
            border-radius: 8px;
            background: #FAF9F6;
        }
        .card-label {
            font-size: 11px;
            color: #6E6A60;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .card-val {
            margin-top: 4px;
            font-size: 16px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }
        .val-in { color: #1F6F5B; }
        .val-out { color: #B33A2E; }
        .split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 24px;
        }
        h2 {
            margin: 0 0 10px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6E6A60;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        th, td {
            padding: 8px 10px;
            border-bottom: 1px solid #E5E1D8;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #FAF9F6;
            font-weight: 600;
            color: #6E6A60;
            font-size: 11.5px;
        }
        .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .cap { text-transform: capitalize; }
        .tx-section { margin-top: 28px; }
        .empty {
            padding: 24px;
            text-align: center;
            color: #6E6A60;
            border: 1px dashed #D0C9BC;
            border-radius: 6px;
        }
        @media (max-width: 680px) {
            .sheet { padding: 20px 16px; }
            .cards { grid-template-columns: 1fr 1fr; }
            .split { grid-template-columns: 1fr; }
            .header { flex-direction: column; }
            .meta-right { text-align: left; }
        }
        @media print {
            body { padding: 0; background: #FFFFFF; }
            .action-bar { display: none !important; }
            .sheet { max-width: 100%; padding: 0; border: 0; border-radius: 0; }
        }
    </style>
</head>
<body>

<div class="action-bar">
    <button type="button" class="btn" onclick="window.close()">Tutup</button>
    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<div class="sheet">
    <div class="header">
        <div>
            <h1>Laporan Keuangan — KantongKu</h1>
            <div class="sub">Pemilik Akun: <strong>{{ $user->name }}</strong> ({{ $user->email }})</div>
        </div>
        <div class="meta-right">
            <div>Periode: <strong>{{ $filters['periode_label'] }}</strong></div>
            <div>Dicetak: {{ $printedAt }} WIB</div>
            <div>Total Data: <strong>{{ $rows->count() }} transaksi</strong></div>
        </div>
    </div>

    @if($filters['kategori'] !== '' || $filters['dompet_nama'] || $filters['q'] !== '')
        <div class="filter-tags">
            @if($filters['kategori'] !== '')
                <span class="tag cap">Kategori: <strong>{{ str_replace('_', ' ', $filters['kategori']) }}</strong></span>
            @endif
            @if($filters['dompet_nama'])
                <span class="tag">Dompet: <strong>{{ $filters['dompet_nama'] }}</strong></span>
            @endif
            @if($filters['q'] !== '')
                <span class="tag">Kata kunci: <strong>"{{ $filters['q'] }}"</strong></span>
            @endif
        </div>
    @endif

    <div class="cards">
        <div class="card">
            <div class="card-label">Total Pengeluaran</div>
            <div class="card-val val-out">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="card-label">Total Pemasukan</div>
            <div class="card-val val-in">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="card-label">Arus Kas Bersih</div>
            @php $net = $totalMasuk - $totalKeluar; @endphp
            <div class="card-val">{{ $net < 0 ? '-Rp ' : 'Rp ' }}{{ number_format(abs($net), 0, ',', '.') }}</div>
        </div>
        <div class="card">
            <div class="card-label">Saldo Semua Dompet</div>
            <div class="card-val">Rp {{ number_format($saldoTotal, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="split">
        <div>
            <h2>Pengeluaran per Kategori</h2>
            @if($perKategori->isEmpty())
                <div class="empty">Tidak ada pengeluaran pada periode ini.</div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Kategori</th>
                            <th class="num">Total</th>
                            <th class="num">Porsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perKategori as $kat => $nom)
                            <tr>
                                <td class="cap">{{ str_replace('_', ' ', $kat) }}</td>
                                <td class="num">Rp {{ number_format($nom, 0, ',', '.') }}</td>
                                <td class="num">{{ $totalKeluar > 0 ? round(($nom / $totalKeluar) * 100) : 0 }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div>
            <h2>Posisi Saldo Dompet</h2>
            <table>
                <thead>
                    <tr>
                        <th>Dompet</th>
                        <th class="num">Saldo Saat Ini</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dompetData as $d)
                        <tr>
                            <td>{{ $d['nama'] }}</td>
                            <td class="num">
                                {{ $d['saldo'] < 0 ? '-Rp ' : 'Rp ' }}{{ number_format(abs((int) $d['saldo']), 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="tx-section">
        <h2>Rincian Transaksi ({{ $rows->count() }})</h2>
        @if($rows->isEmpty())
            <div class="empty">Tidak ada transaksi yang sesuai dengan filter yang dipilih.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th style="width: 96px;">Tanggal</th>
                        <th>Item</th>
                        <th style="width: 120px;">Kategori</th>
                        <th style="width: 150px;">Dompet</th>
                        <th class="num" style="width: 125px;">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        @php
                            $tipe = $row->tipe ?: 'keluar';
                            $kat = $row->kategori instanceof \BackedEnum ? $row->kategori->value : (string) $row->kategori;
                        @endphp
                        <tr>
                            <td>{{ $row->tanggal ? $row->tanggal->format('d/m/Y') : '-' }}</td>
                            <td>{{ $row->item }}</td>
                            <td class="cap">{{ $tipe === 'transfer' ? 'Transfer' : str_replace('_', ' ', $kat) }}</td>
                            <td>
                                @if($tipe === 'transfer' && $row->dompet && $row->dompetTujuan)
                                    {{ $row->dompet->nama }} &rarr; {{ $row->dompetTujuan->nama }}
                                @else
                                    {{ $row->dompet?->nama ?? '-' }}
                                @endif
                            </td>
                            <td class="num">
                                {{ $tipe === 'masuk' ? '+ ' : ($tipe === 'transfer' ? '⇄ ' : '') }}Rp {{ number_format((int) $row->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

</body>
</html>