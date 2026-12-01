@php
    use App\Support\Number;

    $title = $data['title'] ?? 'Laporan Jejak Karbon Produk';
    $meta = $data['meta'] ?? [];
    $schemeTotals = $data['scheme_totals'] ?? collect();
    $boundaries = $data['boundaries'] ?? collect();
    $sources = $data['sources'] ?? collect();
    $totalEmission = $data['total_emission'] ?? 0;

    $schemeTotals = $schemeTotals instanceof \Illuminate\Support\Collection ? $schemeTotals : collect($schemeTotals);
    $boundaries = $boundaries instanceof \Illuminate\Support\Collection ? $boundaries : collect($boundaries);
    $sources = $sources instanceof \Illuminate\Support\Collection ? $sources : collect($sources);

    $logoBase64 = null;
    $logoPath = public_path('images/landing/nav-logo.png');
    if (file_exists($logoPath)) {
        try {
            $content = file_get_contents($logoPath);
            if ($content !== false) {
                $logoBase64 = 'data:image/png;base64,'.base64_encode($content);
            }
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
    @page { size: A4 portrait; margin: 22mm 20mm 20mm 20mm; }
    body {
        font-family: Times New Roman, Times, serif;
        font-size: 10pt;
        color: #000000;
        line-height: 1.5;
        margin: 0;
    }
    h1 {
        font-size: 14pt;
        font-weight: bold;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin: 0 0 18px 0;
    }
    h2 {
        font-size: 11pt;
        font-weight: bold;
        text-transform: uppercase;
        margin: 20px 0 8px 0;
        padding-bottom: 0;
    }
    h2 + * { margin-top: 0 !important; }
    h2 + table, h2 + h3 { margin-top: 6px; }
    h3 {
        font-size: 10pt;
        font-weight: bold;
        margin: 14px 0 6px 0;
    }
    h3 + * { margin-top: 0 !important; }
    h3 + table, h3 + div { margin-top: 6px; }
    .small { font-size: 9pt; }
    .muted { color: #333; }
    .mono { font-family: DejaVu Sans Mono, monospace; }
    table { border-collapse: collapse; width: 100%; }
    .meta-table td { padding: 2px 0; font-size: 9.5pt; vertical-align: top; }
    .meta-table .k { width: 135px; }
    .data { margin-bottom: 10px; }
    .data th {
        text-align: left;
        font-size: 9pt;
        font-weight: bold;
        border-top: 1px solid #000;
        border-bottom: 1px solid #000;
        padding: 5px 6px;
        vertical-align: bottom;
    }
    .data td {
        font-size: 9.5pt;
        border-bottom: 1px solid #CCC;
        padding: 5px 6px;
        vertical-align: top;
    }
    .data tr:last-child td { border-bottom: 1px solid #000; }
    .num { text-align: right; white-space: nowrap; }
    .total-row td { font-weight: bold; border-top: 1px solid #000; border-bottom: 2px solid #000; }
    .brand {
        text-align: left;
        font-size: 9pt;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        margin-bottom: 18px;
    }
    .wrap { word-wrap: break-word; word-break: break-word; overflow-wrap: anywhere; }
    .source-url { font-size: 8pt; word-break: break-all; overflow-wrap: anywhere; }
    .footer { margin-top: 28px; padding-top: 8px; border-top: 1px solid #000; font-size: 8pt; }
    .page-break { page-break-after: always; }
    .bab-break { page-break-before: always; }
</style>
</head>
<body>

<script type="text/php">
if (isset($pdf) && isset($fontMetrics)) {
    $font = $fontMetrics->getFont('Times New Roman, serif', 'normal');
    $pdf->page_text($pdf->get_width() - 90, $pdf->get_height() - 18, "Halaman {PAGE_NUM} / {PAGE_COUNT}", $font, 8, [0,0,0]);
}
</script>

<div class="brand">
    @if($logoBase64)
        <img src="{{ $logoBase64 }}" style="height: 26px; width: auto; vertical-align: middle;" alt="Sekar Kawung">
    @else
        Sekar Kawung
    @endif
</div>

<h1>{{ $title }}</h1>

<table class="meta-table" cellpadding="0" cellspacing="0">
    <tr><td class="k">Tanggal dibuat</td><td>: {{ $generatedAt }}</td></tr>
    <tr><td class="k">Ruang lingkup</td><td>: {{ $scopeCount }}</td></tr>
    @if($schemeSummary)
        <tr><td class="k">Skema</td><td>: {{ $schemeSummary }}</td></tr>
    @endif
    @if(isset($meta['report_id']))
        <tr><td class="k">ID Laporan</td><td>: #{{ $meta['report_id'] }}</td></tr>
    @endif
</table>

{{-- 1 --}}
<h2>1. Ringkasan Hasil</h2>
<table class="data" cellpadding="0" cellspacing="0">
    <thead>
        <tr>
            <th>Skema</th>
            <th class="num">Emisi (kg CO2e)</th>
        </tr>
    </thead>
    <tbody>
        @forelse($schemeTotals as $st)
            <tr>
                <td>{{ $st['name'] ?? '—' }}</td>
                <td class="num">{{ Number::emissionId($st['total'] ?? 0) }}</td>
            </tr>
        @empty
            <tr><td colspan="2" class="small">Tidak ada skema.</td></tr>
        @endforelse
        <tr class="total-row">
            <td>Total</td>
            <td class="num">{{ Number::emissionId($totalEmission) }}</td>
        </tr>
    </tbody>
</table>

{{-- 2 --}}
<h2>2. Rincian Perhitungan</h2>

@forelse($boundaries as $idx => $boundary)
    @php
        $bStages = $boundary['stages'] ?? [];
        $bStages = $bStages instanceof \Illuminate\Support\Collection ? $bStages : collect($bStages);
        $bItems = $boundary['items'] ?? [];
        $bItems = $bItems instanceof \Illuminate\Support\Collection ? $bItems : collect($bItems);
        $pos = $idx + 1;
    @endphp

    <div class="{{ $idx > 0 ? 'bab-break' : '' }}">
    <h3>2.{{ $pos }} Ruang Lingkup: {{ $boundary['description'] ?? '—' }}</h3>
    @if(!empty($boundary['scheme']))
        <div class="small muted">Skema: {{ $boundary['scheme'] }}</div>
    @endif

    @if($bStages->isNotEmpty())
        <table class="data" cellpadding="0" cellspacing="0">
            <thead>
                <tr><th>Tahap</th><th class="num">Emisi (kg CO2e)</th></tr>
            </thead>
            <tbody>
                @foreach($bStages as $stage)
                    <tr>
                        <td>{{ $stage['name'] ?? '—' }}</td>
                        <td class="num">{{ Number::emissionId($stage['total'] ?? 0) }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td>Subtotal</td>
                    <td class="num">{{ Number::emissionId($boundary['total'] ?? 0) }}</td>
                </tr>
            </tbody>
        </table>
    @else
        <table class="data" cellpadding="0" cellspacing="0">
            <thead><tr><th>Ruang Lingkup</th><th class="num">Emisi (kg CO2e)</th></tr></thead>
            <tbody><tr class="total-row"><td>Subtotal</td><td class="num">{{ Number::emissionId($boundary['total'] ?? 0) }}</td></tr></tbody>
        </table>
    @endif

    @if($bItems->isNotEmpty())
        <table class="data" cellpadding="0" cellspacing="0">
            <thead>
                <tr>
                    <th width="32%">Aktivitas</th>
                    <th width="18%">Kuantitas</th>
                    <th width="22%">Faktor</th>
                    <th width="28%" class="num">Emisi (kg CO2e)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bItems as $row)
                    <tr>
                        <td>
                            <span>{{ $row['activity'] ?? $row['activity_id'] ?? '—' }}</span>
                            @if(!empty($row['process']))
                                <div class="small muted">{{ $row['process'] }}</div>
                            @endif
                            @if(!empty($row['option']))
                                <div class="small muted">Opsi: {{ $row['option'] }}</div>
                            @endif
                        </td>
                        <td class="small">{{ Number::quantity($row['quantity'] ?? 0) }}{{ !empty($row['unit']) ? ' '.$row['unit'] : '' }}</td>
                        <td class="small">
                            {{ Number::emissionId($row['factor'] ?? 0) }}
                            @if(!empty($row['source']))
                                <div class="small muted wrap">{{ $row['source'] }}</div>
                            @endif
                        </td>
                        <td class="num">{{ Number::emissionId($row['emission'] ?? $row['emission_result'] ?? 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="small muted" style="margin: 6px 0 10px 0; font-style: italic;">Tidak ada isian pada ruang lingkup ini.</div>
    @endif
    </div>
@empty
    <div class="small muted" style="font-style: italic;">Tidak ada data untuk ditampilkan.</div>
@endforelse

{{-- 3 --}}
<div class="bab-break">
<h2>3. Sumber Faktor Emisi</h2>
@if($sources->isNotEmpty())
    <table cellpadding="0" cellspacing="0" style="width:100%;">
        <tbody>
        @foreach($sources as $sIdx => $src)
            @php
                $srcTitle = is_array($src) ? ($src['title'] ?? $src['source'] ?? '—') : ($src->title ?? '—');
                $srcLink = is_array($src) ? ($src['link_reference'] ?? $src['source_link'] ?? $src['link'] ?? null) : ($src->link_reference ?? null);
            @endphp
            <tr>
                <td style="width:28px; vertical-align:top; font-size:9.5pt;">{{ $sIdx + 1 }}.</td>
                <td style="vertical-align:top; padding-bottom:8px;">
                    <div style="font-size:9.5pt;">{{ $srcTitle }}</div>
                    @if($srcLink)
                        <div class="source-url wrap">{{ $srcLink }}</div>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <div class="small muted" style="font-style: italic;">Tidak ada sumber tercatat.</div>
@endif

<div class="footer">
    Hasil merupakan estimasi berdasarkan data aktivitas dan faktor emisi yang digunakan. Dokumen dihasilkan otomatis oleh sistem Sekar Kawung pada {{ $generatedAt }}.
</div>
</div>

</body>
</html>
