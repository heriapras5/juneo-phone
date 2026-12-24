@extends('layouts.app')

@section('title', 'Detail Service')
@section('page-title', 'Detail Service')

@section('content')
<div class="max-w-4xl mx-auto space-y-4 sm:space-y-6">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between mb-5 sm:mb-6">
            <div class="min-w-0">
                <h3 class="text-lg sm:text-xl font-semibold text-gray-900">Detail Service</h3>
                <div class="flex flex-wrap items-center gap-2 mt-1">
                    <p class="text-sm font-mono text-yellow-600 break-all">{{ $service->service_number }}</p>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $service->getStatusClass() }}">
                        {{ $service->getStatusLabel() }}
                    </span>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2 w-full sm:flex sm:flex-wrap sm:justify-end sm:w-auto">
                <a href="{{ route('services.index', ['edit' => $service->id]) }}"
                    class="min-h-[42px] px-3 sm:px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-400 hover:to-blue-500 text-white font-medium rounded-lg text-sm flex items-center justify-center gap-2 shadow-sm whitespace-nowrap">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <button type="button" onclick="openNotaPreview()"
                    class="min-h-[42px] px-3 sm:px-4 py-2 bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-400 hover:to-amber-400 text-white font-medium rounded-lg text-sm flex items-center justify-center gap-2 shadow-sm whitespace-nowrap">
                    <i class="fas fa-print"></i> Cetak Nota
                </button>
                <a href="{{ route('services.index') }}"
                    class="col-span-2 sm:col-span-1 min-h-[42px] px-4 py-2 bg-gray-100 text-gray-700 rounded-lg text-sm hover:bg-gray-200 flex items-center justify-center text-center">
                    Kembali
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
            <div class="rounded-lg bg-gray-50 divide-y divide-gray-100 px-3 sm:bg-transparent sm:divide-y-0 sm:space-y-4 sm:px-0">
                <div class="py-2.5 sm:py-0 flex items-start justify-between gap-4 sm:block">
                    <p class="text-xs text-gray-500 uppercase tracking-wider shrink-0 sm:mb-1">Tanggal</p>
                    <p class="text-sm font-medium text-gray-900 text-right sm:text-left">{{ $service->tanggal->format('d F Y') }}</p>
                </div>
                <div class="py-2.5 sm:py-0 flex items-start justify-between gap-4 sm:block">
                    <p class="text-xs text-gray-500 uppercase tracking-wider shrink-0 sm:mb-1">Pelanggan</p>
                    <div class="text-right sm:text-left min-w-0">
                        <p class="text-sm font-medium text-gray-900 break-words">{{ $service->customer?->nama ?? '' }}</p>
                        @if($service->customer?->no_hp)
                            <p class="text-xs text-gray-500 mt-0.5">{{ $service->customer->no_hp }}</p>
                        @endif
                    </div>
                </div>

                @if($service->estimasi_selesai)
                <div class="py-2.5 sm:py-0 flex items-start justify-between gap-4 sm:block">
                    <p class="text-xs text-gray-500 uppercase tracking-wider shrink-0 sm:mb-1">Estimasi Selesai</p>
                    <p class="text-sm font-medium text-gray-900 text-right sm:text-left">{{ \Carbon\Carbon::parse($service->estimasi_selesai)->format('d F Y') }}</p>
                </div>
                @endif
                @if($service->tanggal_selesai)
                <div class="py-2.5 sm:py-0 flex items-start justify-between gap-4 sm:block">
                    <p class="text-xs text-gray-500 uppercase tracking-wider shrink-0 sm:mb-1">Tanggal Selesai</p>
                    <p class="text-sm font-medium text-gray-900 text-right sm:text-left">{{ $service->tanggal_selesai->format('d F Y') }}</p>
                </div>
                @endif
            </div>

            <div class="rounded-lg bg-gray-50 divide-y divide-gray-100 px-3 sm:bg-transparent sm:divide-y-0 sm:space-y-4 sm:px-0">
                <div class="py-2.5 sm:py-0 flex items-center justify-between gap-4 sm:block">
                    <p class="text-xs text-gray-500 uppercase tracking-wider sm:mb-1">Pengeluaran</p>
                    <p class="text-sm font-medium text-gray-900 tabular-nums whitespace-nowrap">Rp {{ number_format($service->pengeluaran, 0, ',', '.') }}</p>
                </div>
                <div class="py-2.5 sm:py-0 flex items-center justify-between gap-4 sm:block">
                    <p class="text-xs text-gray-500 uppercase tracking-wider sm:mb-1">Jasa</p>
                    <p class="text-base sm:text-lg font-bold text-yellow-600 tabular-nums whitespace-nowrap">Rp {{ number_format($service->jasa, 0, ',', '.') }}</p>
                </div>
                <div class="py-2.5 sm:py-0 flex items-center justify-between gap-4 sm:block">
                    <p class="text-xs text-gray-500 uppercase tracking-wider sm:mb-1">Keuntungan</p>
                    <p class="text-base sm:text-lg font-bold {{ $service->keuntungan >= 0 ? 'text-emerald-600' : 'text-red-600' }} tabular-nums whitespace-nowrap">
                        Rp {{ number_format($service->keuntungan, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        @if($service->keterangan)
        <div class="mt-4 sm:mt-6 pt-4 border-t border-gray-100">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Keterangan</p>
            <p class="text-sm text-gray-600 break-words whitespace-pre-line">{{ $service->keterangan }}</p>
        </div>
        @endif
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">
        <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-mobile-alt text-yellow-500"></i>
            Item Service &amp; Biaya
        </h3>
        @php
            $detailMerger = collect();
            $detailTotalPengeluaran = 0;
            $detailTotalJasa = 0;

            foreach ($service->serviceItems as $item) {
                $dkrList = is_array($item->kerusakan) ? $item->kerusakan : (json_decode($item->kerusakan, true) ?: []);
                foreach ($dkrList as $i => $dkr) {
                    $dnama = is_array($dkr) ? ($dkr['nama'] ?? '') : $dkr;
                    $dtek  = is_array($dkr) ? ($dkr['teknisi'] ?? '') : ($item->teknisi ?? '');
                    if (is_array($dkr)) {
                        $dpeng = (int) ($dkr['pengeluaran'] ?? 0);
                        $djasa = (int) ($dkr['jasa'] ?? 0);
                    } else {
                        $dpeng = $i === 0 ? (int) $item->pengeluaran : 0;
                        $djasa = $i === 0 ? (int) $item->jasa : 0;
                    }
                    $detailMerger->push([
                        'type_hp' => $item->type_hp,
                        'nama' => $dnama,
                        'teknisi' => $dtek,
                        'pengeluaran' => $dpeng,
                        'jasa' => $djasa,
                    ]);
                    $detailTotalPengeluaran += $dpeng;
                    $detailTotalJasa += $djasa;
                }
            }

            if ($detailMerger->isEmpty() && $service->kerusakan) {
                $dkrList = is_array($service->kerusakan) ? $service->kerusakan : (json_decode($service->kerusakan, true) ?: []);
                foreach ($dkrList as $i => $dkr) {
                    $dnama = is_array($dkr) ? ($dkr['nama'] ?? '') : $dkr;
                    $dtek  = is_array($dkr) ? ($dkr['teknisi'] ?? '') : ($service->teknisi ?? '');
                    $dpeng = is_array($dkr) ? ((int) ($dkr['pengeluaran'] ?? 0)) : 0;
                    $djasa = is_array($dkr) ? ((int) ($dkr['jasa'] ?? 0)) : 0;
                    $detailMerger->push([
                        'type_hp' => $service->type_hp ?? '',
                        'nama' => $dnama,
                        'teknisi' => $dtek,
                        'pengeluaran' => $dpeng,
                        'jasa' => $djasa,
                    ]);
                    $detailTotalPengeluaran += $dpeng;
                    $detailTotalJasa += $djasa;
                }
            }

            if ($detailTotalPengeluaran === 0 && $detailTotalJasa === 0) {
                $detailTotalPengeluaran = (int) $service->pengeluaran;
                $detailTotalJasa = (int) $service->jasa;
            }
        @endphp
        @if($detailMerger->isNotEmpty())
        {{-- Tampilan mobile: kartu per item --}}
        <div class="md:hidden space-y-3">
            @foreach($detailMerger as $d)
                @php
                    $dh = $d['teknisi']
                        ? $helpers->first(fn($h) => strtolower($h->nama) === strtolower($d['teknisi']))
                        : null;
                @endphp
                <div class="border border-gray-200 rounded-lg p-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[11px] text-gray-400 uppercase tracking-wider">Type HP</p>
                            <p class="text-sm font-semibold text-gray-900 break-words">{{ $d['type_hp'] ?: '-' }}</p>
                        </div>
                        @if($d['teknisi'])
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium border {{ $dh?->warna ?? 'bg-gray-100 text-gray-600 border-gray-200' }} flex-shrink-0">{{ $dh?->nama ?? ucfirst($d['teknisi']) }}</span>
                        @else
                            <span class="text-xs text-gray-400 flex-shrink-0">Tanpa teknisi</span>
                        @endif
                    </div>
                    <div class="mt-2 pt-2 border-t border-gray-100">
                        <p class="text-[11px] text-gray-400 uppercase tracking-wider">Kerusakan</p>
                        <p class="text-sm text-gray-700 break-words"><span class="text-gray-400 mr-1">-</span>{{ $d['nama'] }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 mt-3 pt-3 border-t border-gray-100">
                        <div>
                            <p class="text-[11px] text-gray-400 uppercase tracking-wider">Pengeluaran</p>
                            <p class="text-sm font-medium text-gray-700 tabular-nums break-words">Rp {{ number_format($d['pengeluaran'], 0, ',', '.') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] text-gray-400 uppercase tracking-wider">Jasa</p>
                            <p class="text-sm font-semibold text-yellow-600 tabular-nums break-words">Rp {{ number_format($d['jasa'], 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="rounded-lg bg-gray-50 border border-gray-200 p-3 space-y-1.5">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-semibold text-gray-900">Total Pengeluaran</span>
                    <span class="text-sm font-semibold text-gray-900 tabular-nums whitespace-nowrap">Rp {{ number_format($detailTotalPengeluaran, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-sm font-semibold text-gray-900">Total Jasa</span>
                    <span class="text-sm font-semibold text-yellow-600 tabular-nums whitespace-nowrap">Rp {{ number_format($detailTotalJasa, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Tampilan desktop: tabel --}}
        <div class="hidden md:block" x-data="scrollSync">
            <div class="overflow-x-auto" x-ref="table" @scroll="syncFromTable">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left py-2 px-2 text-xs text-gray-500 uppercase tracking-wider">Type HP</th>
                        <th class="text-left py-2 px-2 text-xs text-gray-500 uppercase tracking-wider">Kerusakan</th>
                        <th class="text-center py-2 px-2 text-xs text-gray-500 uppercase tracking-wider">Teknisi</th>
                        <th class="text-right py-2 px-2 text-xs text-gray-500 uppercase tracking-wider">Pengeluaran</th>
                        <th class="text-right py-2 px-2 text-xs text-gray-500 uppercase tracking-wider">Jasa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @php $prevType = ''; @endphp
                    @foreach($detailMerger as $d)
                    <tr>
                        <td class="py-2 px-2 text-gray-900 font-medium">
                            @if($d['type_hp'] !== $prevType)
                                {{ $d['type_hp'] }}
                            @endif
                        </td>
                        <td class="py-2 px-2 text-gray-600">
                            <span class="text-gray-400">-</span>
                            <span>{{ $d['nama'] }}</span>
                        </td>
                        <td class="py-2 px-2 text-center text-gray-600">
                            @if($d['teknisi'])
                                @php
                                    $dh = $helpers->first(fn($h) => strtolower($h->nama) === strtolower($d['teknisi']));
                                @endphp
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium border {{ $dh?->warna ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">{{ $dh?->nama ?? ucfirst($d['teknisi']) }}</span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="py-2 px-2 text-right text-gray-600">Rp {{ number_format($d['pengeluaran'], 0, ',', '.') }}</td>
                        <td class="py-2 px-2 text-right text-yellow-600 font-semibold">Rp {{ number_format($d['jasa'], 0, ',', '.') }}</td>
                    </tr>
                    @php $prevType = $d['type_hp']; @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-gray-200 font-semibold">
                        <td colspan="3" class="py-2 px-2 text-gray-900">Total</td>
                        <td class="py-2 px-2 text-right text-gray-900">Rp {{ number_format($detailTotalPengeluaran, 0, ',', '.') }}</td>
                        <td class="py-2 px-2 text-right text-yellow-600">Rp {{ number_format($detailTotalJasa, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
            </div>
            <div class="sticky bottom-0 z-20 overflow-x-auto h-4 bg-white border-t border-gray-200" x-ref="mirror" @scroll="syncFromMirror">
                <div :style="{ width: ($refs.table?.scrollWidth||0)+'px', height:'1px' }"></div>
            </div>
        </div>
        @else
        <p class="text-sm text-gray-400">Tidak ada item service.</p>
        @endif

    </div>

    {{-- Timeline Riwayat Status --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">
        <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <i class="fas fa-clock-rotate-left text-yellow-500"></i>
            Riwayat Status
        </h3>

        @php
            $statusTimelineClasses = [
                'menunggu' => ['dot' => 'border-yellow-500', 'badge' => 'bg-yellow-100 text-yellow-700'],
                'dikerjakan' => ['dot' => 'border-blue-500', 'badge' => 'bg-blue-100 text-blue-700'],
                'selesai' => ['dot' => 'border-emerald-500', 'badge' => 'bg-emerald-100 text-emerald-700'],
                'diambil' => ['dot' => 'border-gray-500', 'badge' => 'bg-gray-100 text-gray-700'],
                'batal' => ['dot' => 'border-red-500', 'badge' => 'bg-red-100 text-red-700'],
            ];
            $statusLabels = \App\Models\Service::statusLabels();
        @endphp

        @if($service->histories->isNotEmpty())
            <div class="relative">
                <div class="absolute left-3 sm:left-4 top-2 bottom-2 w-0.5 bg-gray-200"></div>
                <div class="space-y-3 sm:space-y-4">
                    @foreach($service->histories as $history)
                        @php $cls = $statusTimelineClasses[$history->status_to] ?? ['dot' => 'border-gray-500', 'badge' => 'bg-gray-100 text-gray-700']; @endphp
                        <div class="relative pl-8 sm:pl-10">
                            <div class="absolute left-1.5 sm:left-2.5 top-1.5 w-3 h-3 rounded-full border-2 bg-white {{ $cls['dot'] }}"></div>
                            <div class="bg-gray-50 rounded-lg p-3 min-w-0">
                                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $cls['badge'] }}">
                                        {{ $statusLabels[$history->status_to] ?? $history->status_to }}
                                    </span>
                                    @if($history->status_from)
                                        <span class="text-xs text-gray-400">
                                            dari {{ $statusLabels[$history->status_from] ?? $history->status_from }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-gray-500 mt-1 break-words">
                                    {{ $history->created_at->format('d M Y H:i') }}
                                    @if($history->user)
                                        - oleh {{ $history->user->name }}
                                    @endif
                                </p>
                                @if($history->note)
                                    <p class="text-sm text-gray-600 mt-1 break-words">{{ $history->note }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center py-6 sm:py-8 px-2 text-gray-400">
                <i class="fas fa-clock-rotate-left text-3xl mb-2 block"></i>
                <p class="text-sm">Belum ada riwayat perubahan status.</p>
                <p class="text-xs mt-1">Riwayat akan tercatat otomatis saat status service diubah.</p>
            </div>
        @endif
    </div>
</div>

{{-- Modal Preview Cetak Nota --}}
<div id="previewModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-3 sm:p-4">
    <div onclick="event.stopPropagation()" class="bg-white rounded-2xl shadow-2xl p-4 pb-[calc(1rem+env(safe-area-inset-bottom))] sm:p-6 w-full max-w-2xl border border-gray-200 flex flex-col h-[92dvh] max-h-[92dvh]">
        <div class="flex items-center justify-between gap-2 mb-3 sm:mb-4 flex-shrink-0">
            <h3 class="text-base sm:text-lg font-semibold text-gray-900">Preview Nota</h3>
            <button onclick="document.getElementById('previewModal').classList.add('hidden')"
                class="w-10 h-10 -mr-1 sm:-mr-2 flex items-center justify-center text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg flex-shrink-0"
                aria-label="Tutup preview" title="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="nota-preview-stage bg-gray-100 rounded-lg p-2 sm:p-5 overflow-auto flex-1 min-h-0">
            <div class="nota-preview-wrap flex min-h-full">
                <div id="notaPreview" class="nota-preview bg-white shadow-sm m-auto" style="width: 58mm; zoom: 1;">
                    @include('exports.partials.nota-content')
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center sm:justify-center sm:gap-3 mt-3 sm:mt-4 pt-3 sm:pt-4 border-t border-gray-100 flex-shrink-0">
            <button onclick="document.getElementById('previewModal').classList.add('hidden')"
                class="min-h-[44px] px-4 sm:px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-xl">
                Tutup
            </button>
            <button onclick="printPreview()"
                class="min-h-[44px] px-4 sm:px-5 py-2 text-sm font-medium text-white bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-400 hover:to-amber-400 rounded-xl shadow-lg shadow-yellow-500/25 flex items-center justify-center gap-2">
                <i class="fas fa-print"></i> Print
            </button>
            <a href="{{ route('services.print-pdf', $service) }}" target="_blank"
                class="col-span-2 sm:col-span-1 min-h-[44px] px-4 sm:px-5 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-400 hover:to-blue-500 rounded-xl shadow-lg shadow-blue-500/25 flex items-center justify-center gap-2">
                <i class="fas fa-file-pdf"></i> Download PDF
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
function fitNotaPreview() {
    var stage = document.querySelector('.nota-preview-stage');
    var nota = document.getElementById('notaPreview');
    var modal = document.getElementById('previewModal');
    if (!stage || !nota || !modal || modal.classList.contains('hidden')) return;
    nota.style.zoom = '1';
    var st = getComputedStyle(stage);
    var availH = stage.clientHeight - parseFloat(st.paddingTop) - parseFloat(st.paddingBottom);
    var availW = stage.clientWidth - parseFloat(st.paddingLeft) - parseFloat(st.paddingRight);
    var baseH = nota.offsetHeight;
    var baseW = nota.offsetWidth;
    if (!baseH || !baseW) return;
    // Isi lebar preview semaksimal mungkin (maks 2.4x), jangan lebih lebar dari ruang tersedia.
    // Jika nota tinggi, kecilkan hanya sampai batas tetap terbaca lalu biarkan bisa di-scroll.
    var maxZoom = Math.min(availW / baseW, 2.4);
    var minZoom = Math.min(maxZoom, 1.6);
    var zoom = Math.min(availH / baseH, maxZoom);
    zoom = Math.max(zoom, minZoom);
    nota.style.zoom = zoom.toFixed(3);
}

function openNotaPreview() {
    document.getElementById('previewModal').classList.remove('hidden');
    fitNotaPreview();
    requestAnimationFrame(fitNotaPreview);
}

window.addEventListener('resize', fitNotaPreview);

function printPreview() {
    var printContent = document.getElementById('notaPreview').innerHTML;
    var iframe = document.createElement('iframe');
    iframe.style.position = 'fixed';
    iframe.style.right = '0';
    iframe.style.bottom = '0';
    iframe.style.width = '0';
    iframe.style.height = '0';
    iframe.style.border = '0';
    iframe.style.visibility = 'hidden';
    document.body.appendChild(iframe);

    var doc = iframe.contentWindow.document;
    doc.open();
    doc.write('\
        <html>\
        <head>\
            <meta charset="utf-8">\
            <title>Nota Service - {{ $service->service_number }}</title>\
            <style>\
                @page { size: 58mm auto; margin: 0; }\
                html, body { background: #fff !important; color: #000 !important; margin: 0; padding: 0; }\
                body { font-family: "Helvetica", "Arial", sans-serif; font-size: 10px; width: 58mm; -webkit-print-color-adjust: exact; print-color-adjust: exact; }\
                * { box-sizing: border-box; }\
                .nota-content h1 { font-family: "Helvetica", "Arial", sans-serif !important; font-weight: 700 !important; color: #000 !important; }\
                .nota-content table { border: 0 !important; border-radius: 0 !important; background: transparent !important; }\
                .nota-content table th { border-left: 0 !important; border-right: 0 !important; background: #eee !important; color: #000 !important; }\
                .nota-content table td { border-left: 0 !important; border-right: 0 !important; color: #000 !important; }\
            </style>\
        </head>\
        <body>' + printContent + '\
        </body>\
        </html>\
    ');
    doc.close();

    setTimeout(function () {
        iframe.contentWindow.focus();
        iframe.contentWindow.print();
        setTimeout(function () { if (iframe.parentNode) iframe.parentNode.removeChild(iframe); }, 1000);
    }, 250);
}
</script>
@endpush
@endsection
