@php
    use App\Support\Number;

    $title = $data['title'] ?? 'Laporan Jejak Karbon Produk';
    $meta = $data['meta'] ?? [];
    $schemeTotals = $data['scheme_totals'] ?? collect();
    $boundaries = $data['boundaries'] ?? collect();
    $sources = $data['sources'] ?? collect();
    $hotspotByScheme = $data['hotspot_by_scheme'] ?? null;
    $totalEmission = $data['total_emission'] ?? 0;
    $isCustom = $data['is_custom'] ?? false;

    $schemeTotals = $schemeTotals instanceof \Illuminate\Support\Collection ? $schemeTotals : collect($schemeTotals);
    $boundaries = $boundaries instanceof \Illuminate\Support\Collection ? $boundaries : collect($boundaries);
    $sources = $sources instanceof \Illuminate\Support\Collection ? $sources : collect($sources);

    $logoBase64 = null;
    $logoPath = public_path('images/landing/nav-logo.png');
    if (file_exists($logoPath)) {
        try {
            $logoBase64 = 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath));
        } catch (\Throwable $e) {
            $logoBase64 = null;
        }
    }

    $generatedAt = $meta['generated_at_wib'] ?? $meta['date'] ?? now()->translatedFormat('j F Y');
    $schemeSummary = $meta['scheme_summary'] ?? '';
    $scopeCount = $meta['scope_count'] ?? $boundaries->count();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>{{ $title }}</title>
<style>
    @page {
        size: A4 portrait;
        margin: 20mm 18mm 20mm 18mm;
    }
    * { box-sizing: border-box; }
    body {
        font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
        font-size: 10pt;
        color: #0F172A;
        line-height: 1.5;
        margin: 0;
        padding: 0;
    }
    .small { font-size: 8.5pt; }
    .muted { color: #5D6D62; }
    .pine { color: #003524; }
    .line-top { border-top: 2px solid #003524; }
    .hairline { border-collapse: collapse; }
    .hairline th, .hairline td { border: 1px solid #DFE7E0; padding: 6px 8px; text-align: left; vertical-align: top; }
    .hairline th { background: #F4F7F4; font-size: 8pt; color: #5D6D62; text-transform: uppercase; letter-spacing: 0.03em; font-weight: 700; }
    .no-border th, .no-border td { border: none; }
    .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .total-row { background: #003524; color: #FFFFFF; }
    .total-row td { border-color: #003524; color: #FFFFFF; font-weight: 700; }
    .subtotal-bar { background: #003524; color: #FFFFFF; padding: 8px 12px; font-size: 10pt; }
    .subtotal-bar .label { font-size: 8.5pt; font-weight: 600; text-transform: uppercase; letter-spacing: 0.04em; opacity: 0.9; }
    .subtotal-bar .value { font-size: 13pt; font-weight: 800; }
    h1 { font-size: 18pt; margin: 0 0 4px 0; color: #003524; letter-spacing: -0.02em; }
    h2 { font-size: 12pt; margin: 18px 0 6px 0; color: #003524; }
    h3 { font-size: 10pt; margin: 10px 0 4px 0; color: #0F172A; }
    .meta-table td { padding: 2px 0; font-size: 9pt; }
    .meta-table .k { color: #5D6D62; width: 130px; }
    .break-inside-avoid { page-break-inside: avoid; }
    .page-break-after { page-break-after: always; }
    .wrap { word-wrap: break-word; word-break: break-word; overflow-wrap: break-word; }
    .badge { display: inline-block; padding: 1px 6px; border: 1px solid #DFE7E0; border-radius: 4px; font-size: 7.5pt; color: #5D6D62; background: #F4F7F4; }
    .footer-note { font-size: 7.5pt; color: #5D6D62; margin-top: 24px; border-top: 1px solid #DFE7E0; padding-top: 8px; }
    .source-url { font-size: 7pt; color: #5D6D62; word-break: break-all; overflow-wrap: anywhere; }
</style>
</head>
<body>

@php
    // Page number script — works with enable_php true or dompdf callback
@endphp
<script type="text/php">
if (isset($pdf)) {
    $font = $fontMetrics->get_font('DejaVu Sans, Helvetica, sans-serif', 'normal');
    $pdf->page_text(18, $pdf->get_height() - 24, "Sekar Kawung — PCF  ·  Halaman {PAGE_NUM} / {PAGE_COUNT}  ·  {{ $generatedAt }}", $font, 7, [0.36, 0.42, 0.38]);
}
</script>

{{-- HEADER --}}
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 8px;">
    <tr>
        <td width="60%" valign="middle">
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" style="height: 28px; width: auto;" alt="Sekar Kawung">
            @else
                <span style="font-weight: 800; font-size: 14pt; color: #003524;">Sekar Kawung</span>
            @endif
        </td>
        <td width="40%" valign="middle" align="right" class="small muted">
            <span style="font-weight: 700; color: #003524;">Product Carbon Footprint Report</span><br>
            Material Berkelanjutan
        </td>
    </tr>
</table>
<div style="border-top: 2px solid #003524; margin-bottom: 14px;"></div>

{{-- TITLE + META --}}
<h1>{{ $title }}</h1>
<table class="meta-table" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
    <tr><td class="k">Tanggal terbit</td><td>: {{ $generatedAt }}</td></tr>
    <tr><td class="k">Ruang lingkup</td><td>: {{ $scopeCount }} {{ $scopeCount > 1 ? 'ruang lingkup' : 'ruang lingkup' }}</td></tr>
    @if($schemeSummary)
        <tr><td class="k">Skema</td><td>: {{ $schemeSummary }}</td></tr>
    @endif
    @if(isset($meta['report_id']))
        <tr><td class="k">ID Laporan</td><td>: #{{ $meta['report_id'] }}</td></tr>
    @endif
</table>

{{-- EXECUTIVE SUMMARY --}}
<div class="break-inside-avoid" style="border: 1px solid #DFE7E0; padding: 10px 12px; margin-bottom: 14px;">
    <h3 style="margin-top:0;">Ringkasan Eksekutif</h3>
    <table class="hairline" width="100%" cellpadding="0" cellspacing="0">
        <thead>
            <tr><th>Skema</th><th class="num">Total Emisi (kg CO₂e)</th><th class="num">Terisi</th></tr>
        </thead>
        <tbody>
            @forelse($schemeTotals as $st)
                <tr>
                    <td>{{ $st['name'] ?? '—' }}</td>
                    <td class="num"><strong>{{ Number::emissionId($st['total'] ?? 0) }}</strong></td>
                    <td class="num small muted">{{ $st['filled'] ?? '—' }} / {{ $st['count'] ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="small muted">Tidak ada skema.</td></tr>
            @endforelse
            <tr class="total-row">
                <td>Total</td>
                <td class="num">{{ Number::emissionId($totalEmission) }}</td>
                <td class="num" style="font-size: 8pt; opacity:0.85;">kg CO₂e</td>
            </tr>
        </tbody>
    </table>

    @if($hotspotByScheme && !$isCustom)
        <div class="small muted" style="margin-top:8px;">
            @foreach($hotspotByScheme as $schemeName => $hotspot)
                @if($hotspot)
                    <div>Kontribusi terbesar <strong>{{ $schemeName }}</strong>: {{ $hotspot['activity'] ?? $hotspot['activity'] ?? '' }} ({{ Number::emissionId($hotspot['emission'] ?? $hotspot['total'] ?? 0) }} kg CO₂e)</div>
                @endif
            @endforeach
        </div>
    @elseif($hotspotByScheme && $isCustom && isset($hotspotByScheme['Kustom']))
        @php $hs = $hotspotByScheme['Kustom']; @endphp
        <div class="small muted" style="margin-top:8px;">Kontribusi terbesar: <strong>{{ $hs['activity'] ?? '' }}</strong> ({{ Number::emissionId($hs['emission'] ?? 0) }} kg CO₂e)</div>
    @endif
</div>

{{-- BOUNDARIES --}}
@forelse($boundaries as $idx => $boundary)
    @php
        $bStages = $boundary['stages'] ?? [];
        $bStages = $bStages instanceof \Illuminate\Support\Collection ? $bStages : collect($bStages);
        $bItems = $boundary['items'] ?? [];
        $bItems = $bItems instanceof \Illuminate\Support\Collection ? $bItems : collect($bItems);
        $pos = $idx + 1;
    @endphp
    <div class="break-inside-avoid" style="margin-bottom: 16px;">
        <h2 style="margin-bottom: 4px;">Ruang Lingkup {{ $pos }} : {{ $boundary['description'] ?? '—' }}</h2>
        @if($boundary['scheme'])
            <div class="small muted" style="margin-bottom: 6px;">Skema: {{ $boundary['scheme'] }}</div>
        @endif

        {{-- Subtotal bar as table for dompdf reliability --}}
        <table width="100%" cellpadding="0" cellspacing="0" style="background: #003524; color: #FFFFFF; margin-bottom: 8px;">
            <tr>
                <td style="padding: 8px 12px;">
                    <span class="small" style="text-transform:uppercase; letter-spacing:0.04em; opacity:0.9;">Subtotal ruang lingkup</span>
                </td>
                <td align="right" style="padding: 8px 12px;">
                    <span style="font-size:13pt; font-weight:800;">{{ Number::emissionId($boundary['total'] ?? 0) }}</span>
                    <span style="font-size:8pt; opacity:0.85; margin-left:4px;">kg CO₂e</span>
                </td>
            </tr>
        </table>

        @if($bStages->isNotEmpty())
            <h3>Rincian per Tahap</h3>
            <table class="hairline" width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 10px;">
                <thead><tr><th>Tahap</th><th class="num">Item</th><th class="num">Emisi (kg CO₂e)</th></tr></thead>
                <tbody>
                    @foreach($bStages as $stage)
                        <tr>
                            <td>{{ $stage['name'] ?? '—' }}</td>
                            <td class="num muted">{{ $stage['count'] ?? 0 }}</td>
                            <td class="num">{{ Number::emissionId($stage['total'] ?? 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        @if($bItems->isNotEmpty())
            <h3>Rincian Aktivitas — {{ $bItems->count() }} baris</h3>
            <table class="hairline" width="100%" cellpadding="0" cellspacing="0">
                <thead>
                    <tr>
                        <th width="36%">Aktivitas</th>
                        <th width="16%">Kuantitas</th>
                        <th width="22%">Faktor</th>
                        <th width="26%" class="num">Emisi (kg CO₂e)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bItems as $row)
                        <tr>
                            <td>
                                <div style="font-weight:600; color:#003524; font-size:9.5pt;">{{ $row['activity'] ?? $row['activity_id'] ?? '—' }}</div>
                                @if(!empty($row['process']))
                                    <div class="small muted" style="font-size:7.5pt;">{{ $row['process'] }}</div>
                                @endif
                                @if(!empty($row['option']))
                                    <div class="small muted" style="font-size:7.5pt;">Opsi: {{ $row['option'] }}</div>
                                @elseif(!empty($row['is_heritage']) && $row['is_heritage'])
                                    <div class="small muted" style="font-size:7.5pt;">Tahap manual tanpa emisi</div>
                                @endif
                            </td>
                            <td class="small" style="white-space:nowrap;">
                                {{ Number::quantity($row['quantity'] ?? 0) }}{{ !empty($row['unit']) ? ' '.$row['unit'] : '' }}
                            </td>
                            <td class="small">
                                {{ Number::emissionId($row['factor'] ?? $row['emission_result'] ?? 0) }}
                                @if(!empty($row['source']))
                                    <div class="source-url wrap">{{ $row['source'] }}</div>
                                @endif
                            </td>
                            <td class="num"><strong>{{ Number::emissionId($row['emission'] ?? $row['emission_result'] ?? 0) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="small muted" style="border:1px dashed #DFE7E0; padding:8px 10px; margin-top:6px;">Ruang lingkup ini belum memiliki isian aktivitas.</div>
        @endif
    </div>

    @if(!$loop->last)
        <div style="border-top:1px solid #DFE7E0; margin: 10px 0;"></div>
    @endif
@empty
    <div class="small muted">Tidak ada data untuk ditampilkan.</div>
@endforelse

{{-- SOURCES --}}
@if($sources->isNotEmpty())
    <div style="margin-top: 18px;" class="break-inside-avoid">
        <h2 style="margin-bottom:6px;">Sumber Faktor Emisi</h2>
        <div class="small muted" style="margin-bottom:6px;">Referensi yang dipakai pada perhitungan ini.</div>
        <table class="hairline" width="100%" cellpadding="0" cellspacing="0">
            <thead><tr><th>#</th><th>Sumber</th><th>Referensi</th></tr></thead>
            <tbody>
                @foreach($sources as $sIdx => $src)
                    @php
                        $srcTitle = is_array($src) ? ($src['title'] ?? $src['source'] ?? '—') : ($src->title ?? '—');
                        $srcLink = is_array($src) ? ($src['link_reference'] ?? $src['source_link'] ?? $src['link'] ?? null) : ($src->link_reference ?? null);
                    @endphp
                    <tr>
                        <td class="small muted" width="24">{{ $sIdx + 1 }}</td>
                        <td class="wrap" style="font-size:9pt;">{{ $srcTitle }}</td>
                        <td class="wrap source-url" width="40%">
                            @if($srcLink)
                                <span class="wrap">{{ $srcLink }}</span>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

{{-- FOOTER DISCLAIMER --}}
<div class="footer-note">
    <p style="margin:0 0 4px 0;">Laporan ini merupakan estimasi jejak karbon produk berdasarkan data input dan faktor emisi terdaftar pada sistem Sekar Kawung. Metodologi mengacu pada standar Product Carbon Footprint yang dijelaskan pada halaman Metodologi. Hasil dapat berbeda jika data aktivitas atau faktor emisi diperbarui.</p>
    <p style="margin:0;">Dokumen dihasilkan otomatis oleh sistem Sekar Kawung pada {{ $generatedAt }}. Untuk informasi metodologi, lihat /methodology pada situs resmi.</p>
</div>

</body>
</html>
