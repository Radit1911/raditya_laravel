<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('laporan.title') }}</title>
    <style>
        @page { margin: 28px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; font-size: 10px; }
        h1 { margin: 0 0 6px; font-size: 20px; }
        h2 { margin: 20px 0 8px; font-size: 13px; }
        p { margin: 4px 0; }
        .muted { color: #6b7280; }
        .summary { width: 100%; margin: 16px 0; border-collapse: collapse; }
        .summary td { width: 33.33%; padding: 10px; border: 1px solid #d1d5db; text-align: center; }
        .summary strong { display: block; margin-top: 4px; font-size: 16px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { padding: 6px; border: 1px solid #d1d5db; text-align: left; }
        table.data th { background: #f3f4f6; }
        .number { text-align: right !important; }
        .pdf-header { width: 100%; border-bottom: 2px solid #1f2937; margin-bottom: 12px; padding-bottom: 8px; }
        .pdf-header td { vertical-align: middle; }
        .company-name { font-size: 13px; font-weight: bold; }
        .signature-table { width: 100%; margin-top: 28px; }
        .signature-table td { width: 50%; text-align: center; vertical-align: top; }
        .signature-space { height: 55px; }
        .signature-name { font-weight: bold; border-top: 1px solid #374151; display: inline-block; min-width: 220px; padding-top: 4px; }
    </style>
</head>
<body>
    <table class="pdf-header">
        <tr>
            <td style="width: 180px;">
                @if ($logoBase64)
                    <img src="{{ $logoBase64 }}" alt="PT Surtec Kariya Indonesia" style="height: 38px;">
                @endif
            </td>
            <td style="text-align: right;">
                <div class="company-name">PT SURTEC KARIYA INDONESIA</div>
                <h1>{{ __('laporan.title') }}</h1>
            </td>
        </tr>
    </table>
    <p>
        {{ $mulai->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
        &ndash;
        {{ $selesai->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
    </p>
    <p class="muted">{{ __('laporan.tanggal_dibuat') }}: {{ now()->locale(app()->getLocale())->translatedFormat('d F Y H:i') }}</p>

    @if ($laporan->ringkasan)
        <p><strong>{{ __('laporan.ringkasan') }}:</strong> {{ $laporan->ringkasan }}</p>
    @endif

    <table class="summary">
        <tr>
            <td>{{ __('laporan.total_masuk') }}<strong>{{ number_format($totalMasuk) }}</strong></td>
            <td>{{ __('laporan.total_keluar') }}<strong>{{ number_format($totalKeluar) }}</strong></td>
            <td>{{ __('laporan.total_ng') }}<strong>{{ number_format($totalNg) }}</strong></td>
        </tr>
    </table>

    @foreach ([
        ['title' => __('laporan.rekap_masuk'), 'rows' => $masukPerMaterial],
        ['title' => __('laporan.rekap_keluar'), 'rows' => $keluarPerMaterial],
    ] as $rekap)
        <h2>{{ $rekap['title'] }}</h2>
        @if ($rekap['rows']->isEmpty())
            <p class="muted">{{ __('laporan.belum_ada_transaksi') }}</p>
        @else
            <table class="data">
                <thead>
                    <tr>
                        <th>{{ __('material.kode') }}</th>
                        <th>{{ __('material.nama') }}</th>
                        <th class="number">{{ __('laporan.jumlah') }}</th>
                        <th class="number">{{ __('laporan.total_ng') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekap['rows'] as $baris)
                        <tr>
                            <td>{{ $baris['material']->kode }}</td>
                            <td>{{ $baris['material']->nama }}</td>
                            <td class="number">{{ number_format($baris['jumlah']) }} {{ $baris['material']->satuan }}</td>
                            <td class="number">{{ number_format($baris['jumlah_ng']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach

    <h2>{{ __('laporan.rekap_stok') }}</h2>
    <p class="muted">{{ __('laporan.stok_saat_ini') }}</p>
    @if ($stokMaterial->isEmpty())
        <p class="muted">{{ __('laporan.belum_ada_material') }}</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>{{ __('material.kode') }}</th>
                    <th>{{ __('material.nama') }}</th>
                    <th class="number">{{ __('material.stok') }}</th>
                    <th class="number">{{ __('material.stok_minimum') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stokMaterial as $material)
                    <tr>
                        <td>{{ $material->kode }}</td>
                        <td>{{ $material->nama }}</td>
                        <td class="number">{{ number_format($material->stok) }} {{ $material->satuan }}</td>
                        <td class="number">{{ number_format($material->stok_minimum) }} {{ $material->satuan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>{{ __('laporan.barang_masuk') }}</h2>
    @if ($masuk->isEmpty())
        <p class="muted">{{ __('laporan.belum_ada_transaksi') }}</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>{{ __('laporan.tanggal') }}</th>
                    <th>{{ __('masuk.nomor') }}</th>
                    <th>{{ __('material.nama') }}</th>
                    <th>{{ __('masuk.panacipta') }}</th>
                    <th class="number">{{ __('masuk.jumlah') }}</th>
                    <th class="number">{{ __('masuk.jumlah_ng') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($masuk as $transaksi)
                    <tr>
                        <td>{{ $transaksi->tanggal->locale(app()->getLocale())->translatedFormat('d F Y') }}</td>
                        <td>{{ $transaksi->nomor }}</td>
                        <td>{{ $transaksi->material->nama }}</td>
                        <td>{{ $transaksi->panacipta->nama }}</td>
                        <td class="number">{{ number_format($transaksi->jumlah) }}</td>
                        <td class="number">{{ number_format($transaksi->jumlah_ng) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>{{ __('laporan.barang_keluar') }}</h2>
    @if ($keluar->isEmpty())
        <p class="muted">{{ __('laporan.belum_ada_transaksi') }}</p>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>{{ __('laporan.tanggal') }}</th>
                    <th>{{ __('keluar.nomor') }}</th>
                    <th>{{ __('material.nama') }}</th>
                    <th>{{ __('keluar.tujuan') }}</th>
                    <th class="number">{{ __('keluar.jumlah') }}</th>
                    <th class="number">{{ __('keluar.jumlah_ng') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($keluar as $transaksi)
                    <tr>
                        <td>{{ $transaksi->tanggal->locale(app()->getLocale())->translatedFormat('d F Y') }}</td>
                        <td>{{ $transaksi->nomor }}</td>
                        <td>{{ $transaksi->material->nama }}</td>
                        <td>{{ $transaksi->tujuan ?: $transaksi->penerima ?: '—' }}</td>
                        <td class="number">{{ number_format($transaksi->jumlah) }}</td>
                        <td class="number">{{ number_format($transaksi->jumlah_ng) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
    <table class="signature-table">
        <tr>
            <td>
                Dibuat oleh
                <div class="signature-space"></div>
                <span class="signature-name">{{ $laporan->author?->name ?: '____________________' }}</span>
            </td>
            <td>
                Penanggung Jawab
                <div class="signature-space"></div>
                <span class="signature-name">Abdul Fatah</span>
            </td>
        </tr>
    </table>
</body>
</html>
