@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@push('styles')
<style>
.anm-wrap { opacity: 0; transform: translateY(20px); transition: opacity 0.5s ease-out, transform 0.5s ease-out; }
.anm-wrap.anm-show { opacity: 1; transform: translateY(0); }
.anm-card { opacity: 0; transform: translateY(16px); transition: opacity 0.4s ease-out, transform 0.4s ease-out; }
.anm-card.anm-show { opacity: 1; transform: translateY(0); }
@keyframes pulse-soft { 0%,100%{opacity:1} 50%{opacity:0.55} }
.anm-pulse { animation: pulse-soft 2s ease-in-out infinite; }
.anm-row { opacity: 0; transform: translateX(-8px); transition: opacity 0.3s ease-out, transform 0.3s ease-out; }
.anm-row.anm-show { opacity: 1; transform: translateX(0); }
.kpi-value { transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1); }
.kpi-bounce { transform: scale(1.06); }
.card-glow { transition: all 0.25s ease-in-out; }
.card-glow:hover { transform: translateY(-3px); box-shadow: 0 12px 24px -8px color-mix(in srgb, var(--accent) 15%, transparent), 0 4px 8px -4px rgba(0,0,0,0.08); }
.card-bar { position: relative; overflow: hidden; }
.card-bar::after { content: ''; position: absolute; inset: 0; width: 35%; background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.5) 50%, transparent 100%); animation: barShimmer 2.4s ease-in-out infinite; }
@keyframes barShimmer { 0% { transform: translateX(-100%); } 100% { transform: translateX(350%); } }
/* Mobile: tinggi tetap. Mulai 640px perilaku sama seperti semula (flex-1 + min-height) agar kartu desktop tidak berubah. */
.chart-box { position: relative; width: 100%; flex: 1 1 auto; min-height: 260px; }
@media (min-width: 640px) { .chart-box { min-height: 300px; } }
@media (max-width: 639px) { .chart-box { flex: 0 0 auto; height: 240px; min-height: 0; } }
.kpi-spark { overflow: visible; display: block; }
.kpi-spark .spark-wave { animation: sparkSway 6s ease-in-out 1.5s infinite; will-change: transform; }
.kpi-spark .spark-line {
    stroke-dasharray: 100;
    stroke-dashoffset: 100;
    animation: sparkDraw 1.15s cubic-bezier(0.25, 0.8, 0.25, 1) 0.1s forwards;
}
/* Highlight berjalan: satu dash masuk dari kiri, keluar ke kanan, lalu jeda.
   Jarak kosong (120) lebih panjang dari path (100) agar dash tidak terbelah
   di kedua ujung. Perpindahan offset 136 membentuk satu siklus penuh, jadi
   ulangannya menyambung tanpa lompatan. */
.spark-flow,
.spark-flow-glow {
    stroke-dasharray: 16 120;
    stroke-dashoffset: 16;
    opacity: 0;
    animation: sparkFlowIn 0.6s ease-out 1.25s forwards, sparkFlow 3.2s linear 1.25s infinite;
}
@keyframes sparkDraw { from { stroke-dashoffset: 100; } to { stroke-dashoffset: 0; } }
@keyframes sparkFlowIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes sparkFlow { from { stroke-dashoffset: 16; } to { stroke-dashoffset: -120; } }
@keyframes sparkGlowIn { from { opacity: 0; } to { opacity: 0.42; } }
@keyframes sparkFillIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes sparkDotPop { from { opacity: 0; transform: scale(0); } to { opacity: 1; transform: scale(1); } }
@keyframes sparkPing { 0% { transform: scale(1); opacity: 0.75; } 75%, 100% { transform: scale(3.2); opacity: 0; } }
@keyframes sparkCometFade { 0% { opacity: 0; } 6% { opacity: 1; } 70% { opacity: 1; } 76%, 100% { opacity: 0; } }
@keyframes sparkSway { 0%, 100% { transform: translateY(0.6px); } 50% { transform: translateY(-0.9px); } }
.spark-glow { opacity: 0; animation: sparkGlowIn 1.2s ease-out 0.3s forwards; }
.spark-fill { opacity: 0; animation: sparkFillIn 0.9s ease-out 0.9s forwards; }
.spark-dot {
    opacity: 0; transform-box: fill-box; transform-origin: center;
    animation: sparkDotPop 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) 1.05s forwards;
}
.spark-ping {
    opacity: 0; transform-box: fill-box; transform-origin: center;
    animation: sparkPing 2.4s ease-out 1.5s infinite;
}
.spark-comet { opacity: 0; animation: sparkCometFade 3.2s linear 1.25s infinite; }
@media (prefers-reduced-motion: reduce) {
    .kpi-spark .spark-wave { animation: none; }
    .kpi-spark .spark-line { animation: none; stroke-dasharray: none; stroke-dashoffset: 0; }
    .spark-glow { animation: none; opacity: 0.42; }
    .spark-fill { animation: none; opacity: 1; }
    .spark-dot { animation: none; opacity: 1; transform: none; }
    .spark-flow, .spark-flow-glow { animation: none; opacity: 0; }
    .spark-ping, .spark-comet { animation: none; opacity: 0; display: none; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endpush

@section('content')
@php
$periodLabels = ['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan'];
$periodIcons = ['daily' => 'fa-calendar-day', 'weekly' => 'fa-calendar-week', 'monthly' => 'fa-calendar-alt', 'yearly' => 'fa-calendar'];
$hasCustomRange = request()->has('from') && request()->has('to');
@endphp

<div class="space-y-5" id="dashboard-app">

    {{-- ============ Period Filter Bar (AJAX) ============ --}}
    <div x-data="{ df: '{{ $fromDate->format('Y-m-d') }}', dt: '{{ $toDate->format('Y-m-d') }}' }" id="dashFilterBar" class="anm-wrap bg-white border border-gray-200 rounded-xl shadow-sm px-3 sm:px-4 py-3 sm:py-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:flex-nowrap sm:gap-0.5 lg:gap-2 border-l-4 border-yellow-500/30">
        <span class="text-[11px] text-gray-500 font-medium flex items-center gap-1 sm:gap-1.5">
            <i class="fas fa-filter text-yellow-500"></i>
            <span>Filter waktu:</span>
        </span>
        <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2 sm:gap-0">
        @foreach(['daily', 'weekly', 'monthly', 'yearly'] as $p)
        <button data-period="{{ $p }}"
            class="period-btn w-full sm:w-auto px-2 lg:px-3.5 py-1.5 lg:py-2 text-xs lg:text-sm font-medium rounded-lg transition-colors {{ $period === $p && !$hasCustomRange ? 'bg-gradient-to-r from-yellow-500 to-amber-500 text-white shadow-sm' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 shadow-sm' }}">
            <i class="fas {{ $periodIcons[$p] }} hidden lg:inline mr-1 sm:mr-1.5"></i>{{ $periodLabels[$p] }}
        </button>
        @endforeach
        </div>

        <span class="hidden lg:inline text-gray-400">|</span>

        <div class="flex items-center gap-2 flex-nowrap">
            <span class="text-[11px] text-gray-500 font-medium whitespace-nowrap">Dari</span>
            <input type="date" id="filterFrom" x-model="df"
                class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-yellow-500/30 focus:border-yellow-500 text-gray-900 outline-none w-28 lg:w-auto flex-shrink-0">
            <span class="text-[11px] text-gray-500 font-medium whitespace-nowrap">Sampai</span>
            <input type="date" id="filterTo" x-model="dt"
                class="px-2 sm:px-3 py-1.5 sm:py-2 text-xs sm:text-sm bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-yellow-500/30 focus:border-yellow-500 text-gray-900 outline-none w-28 lg:w-auto flex-shrink-0">
            <button id="applyDateBtn"
                class="flex-shrink-0 px-3 sm:px-2 lg:px-4 py-1.5 sm:py-1.5 lg:py-2 text-xs sm:text-xs lg:text-sm font-medium bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-400 hover:to-amber-400 text-white rounded-lg shadow-sm flex items-center justify-center gap-1 sm:gap-2">
                <i class="fas fa-filter"></i> <span class="hidden sm:inline">Filter</span>
            </button>
        </div>
    </div>

    {{-- ============ Period Info Bar ============ --}}
    <div class="anm-wrap bg-white border border-gray-200 rounded-xl shadow-sm px-3 sm:px-5 py-2.5 sm:py-3 flex flex-col gap-2 sm:gap-3 sm:flex-row sm:flex-wrap sm:items-center border-l-4 border-yellow-500/30">
        {{-- Baris 1 mobile: tanggal, periode, dan status dalam satu baris --}}
        <div class="flex items-center justify-between gap-2 sm:justify-start sm:gap-3 flex-shrink-0 min-w-0">
            <div class="flex items-center gap-1.5 sm:gap-3 min-w-0">
                <span class="hidden sm:flex items-center justify-center w-9 h-9 rounded-lg bg-yellow-50 text-yellow-500 flex-shrink-0">
                    <i class="fas fa-calendar-alt text-base"></i>
                </span>
                <div class="flex items-center gap-1.5 sm:gap-2 whitespace-nowrap leading-none min-w-0">
                    <span class="text-[11px] sm:text-sm font-semibold text-gray-800 tabular-nums whitespace-nowrap leading-none" id="infoFromDate">{{ \App\Support\Tanggal::format($fromDate, 'd M Y') }}</span>
                    <span class="text-gray-400 font-semibold {{ $fromDate->isSameDay($toDate) ? 'hidden' : '' }}" id="infoDateSep">-</span>
                    <span class="text-[11px] sm:text-sm font-semibold text-gray-800 tabular-nums {{ $fromDate->isSameDay($toDate) ? 'hidden' : '' }}" id="infoToDate">{{ \App\Support\Tanggal::format($toDate, 'd M Y') }}</span>
                    <span class="hidden sm:inline-block w-1.5 h-1.5 rounded-full bg-gray-500 flex-shrink-0 mx-0.5" aria-hidden="true"></span>
                    <span class="inline-flex items-center px-1.5 sm:px-2 py-1 rounded-md bg-yellow-50 text-yellow-700 text-[10px] sm:text-[11px] font-semibold uppercase tracking-wide" id="infoPeriodLabel">{{ $hasCustomRange ? 'Rentang Kustom' : ($periodLabels[$period] ?? 'Rentang Kustom') }}</span>
                </div>
            </div>
            <span id="infoBadge"
                class="inline-flex items-center gap-1 sm:gap-1.5 px-2 sm:px-3 py-1 sm:py-1.5 rounded-lg text-[10px] sm:text-xs font-medium whitespace-nowrap flex-shrink-0 {{ $isPeriodComplete ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                <i class="fas {{ $isPeriodComplete ? 'fa-check-circle' : 'fa-hourglass-half' }} text-[10px] sm:text-xs"></i>
                {{ $isPeriodComplete ? 'Selesai' : 'Belum Selesai' }}
            </span>
        </div>
        {{-- Baris 2 mobile: jam berjalan dan batas akhir dalam satu baris --}}
        <div class="flex flex-nowrap items-center gap-x-2 sm:gap-x-3 sm:ml-auto min-w-0">
            {{-- Jam berjalan --}}
            <div class="inline-flex items-center gap-1 sm:gap-2 whitespace-nowrap leading-none flex-shrink-0">
                <i class="fas fa-clock text-yellow-500 text-[10px] sm:text-xs w-3 sm:w-3.5 text-center flex-shrink-0"></i>
                <time id="liveClock" datetime="{{ now()->toIso8601String() }}" aria-live="off"
                    class="text-[11px] sm:text-sm font-semibold text-gray-800 tabular-nums tracking-tight leading-none">{{ now()->format('H:i:s') }}</time>
                <span class="inline-flex items-center h-[16px] sm:h-[18px] px-1 sm:px-1.5 rounded-md bg-emerald-50 border border-emerald-200 text-[9px] sm:text-[10px] font-semibold uppercase tracking-wide sm:tracking-wider text-emerald-700 leading-none" id="liveClockTz">{{ $timezoneLabel }}</span>
            </div>

            <span class="h-3.5 w-px bg-gray-200 flex-shrink-0" aria-hidden="true"></span>

            {{-- Batas akhir periode --}}
            <div id="infoEndDate" class="inline-flex items-center gap-1 sm:gap-2 whitespace-nowrap leading-none min-w-0" @if($isPeriodComplete)style="display:none"@endif>
                <i class="fas fa-flag-checkered text-gray-400 text-[10px] sm:text-xs w-3 sm:w-3.5 text-center flex-shrink-0 hidden sm:inline-block"></i>
                <span class="text-[10px] sm:text-xs font-medium text-gray-500 leading-none flex-shrink-0">Berakhir</span>
                <span class="text-[11px] sm:text-sm font-semibold text-gray-800 tabular-nums leading-none" id="infoEndDateText">{{ \App\Support\Tanggal::format($toDate, 'd M Y') }}</span>
                <span class="hidden sm:inline-block w-1.5 h-1.5 rounded-full bg-gray-500 flex-shrink-0 mx-0.5" aria-hidden="true"></span>
                <span class="text-[11px] sm:text-sm font-semibold text-gray-800 tabular-nums leading-none" id="infoEndTime">{{ $endTime }}</span>
                <span class="inline-flex items-center h-[16px] sm:h-[18px] px-1 sm:px-1.5 rounded-md bg-amber-50 border border-amber-200 text-[9px] sm:text-[10px] font-semibold uppercase tracking-wide sm:tracking-wider text-amber-700 leading-none" id="infoEndTimezone">{{ $timezoneLabel }}</span>
            </div>
        </div>
    </div>

    {{-- ============ Notif Kebutuhan Pribadi ============ --}}
    <div id="biayaNotifWrap" class="anm-wrap">
        @if(!$biayaCount)
        <div class="bg-orange-50 border border-orange-200 text-orange-700 px-4 py-3 rounded-xl flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 shadow-sm">
            <div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">
                <i class="fas fa-clock text-orange-500 text-lg flex-shrink-0"></i>
                <span class="text-sm">Kebutuhan Pribadi hari ini <strong>belum tercatat</strong></span>
            </div>
            <a href="{{ route('biaya-harian.index') }}" class="w-full sm:w-auto px-4 py-1.5 bg-orange-500 hover:bg-orange-600 text-white rounded-lg text-sm font-medium text-center flex-shrink-0">
                Catat Sekarang
            </a>
        </div>
        @endif
    </div>

    {{-- Empty State (AJAX) --}}
    <div id="emptyStateWrap" class="anm-wrap"></div>

    {{-- SVG Gradient Defs for sparklines --}}
    <svg width="0" height="0" style="position:absolute;pointer-events:none">
        <defs>
            <linearGradient id="sparkAmber" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#F59E0B"/>
                <stop offset="100%" stop-color="#D97706"/>
            </linearGradient>
            <linearGradient id="sparkEmerald" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#10B981"/>
                <stop offset="100%" stop-color="#059669"/>
            </linearGradient>
        </defs>
    </svg>

    {{-- ============ BAGIAN A: Ringkasan Keuangan ============ --}}
        <section class="space-y-3 anm-wrap" id="kpiSection">
        <div class="flex items-center gap-2">
            <span class="h-5 w-1.5 rounded-full bg-gradient-to-b from-yellow-500 to-amber-500"></span>
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Ringkasan Keuangan</h2>
            <span class="text-[10px] sm:text-[11px] text-gray-400 italic hidden sm:inline">- Pengeluaran, Omzet, Kebutuhan Pribadi &amp; Profit</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-stretch" id="rowKpi">
            @include('dashboard._partials.kpi-cards', [
                'periodLabels' => $periodLabels,
                'period' => $period,
                'fromDate' => $fromDate,
                'toDate' => $toDate,
                'periodTotals' => $periodTotals,
                'prevPeriodTotals' => $prevPeriodTotals,
                'changePengeluaran' => $changePengeluaran,
                'changeOmzet' => $changeOmzet,
                'changeKebutuhan' => $changeKebutuhan,
                'changeProfit' => $changeProfit,
            ])
        </div>
    </section>

    {{-- ============ BAGIAN B: Grafik & Status ============ --}}
        <section class="space-y-3 anm-wrap" id="chartSection">
        <div class="flex items-center gap-2">
            <span class="h-5 w-1.5 rounded-full bg-gradient-to-b from-yellow-500 to-amber-500"></span>
            <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Grafik &amp; Status</h2>
        </div>
        <div class="flex flex-col gap-6 lg:grid lg:grid-cols-3 lg:gap-6">
            <div class="chart-card lg:col-span-2 bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                <div class="p-3 sm:p-5 pb-1 sm:pb-1 flex-1 flex flex-col">
                    <h3 class="text-sm font-semibold text-gray-700 mb-1 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-yellow-500"></i>
                        Grafik <span id="chartPeriodLabel">{{ $periodLabels[$period] ?? 'Rentang Kustom' }}</span>
                    </h3>
                    <p class="text-[10px] text-gray-400 italic mb-2 sm:mb-3">Perbandingan Omzet, Pengeluaran &amp; Profit per periode</p>
                    <div class="chart-box">
                        <canvas id="revenueChart" class="absolute inset-0 w-full h-full"></canvas>
                    </div>
                    <div class="flex flex-nowrap items-center justify-center gap-x-2.5 sm:gap-x-4 pt-3 pb-1 text-[11px] sm:text-xs text-gray-500 border-t border-gray-100 mt-3">
                        <span class="flex items-center gap-1.5 whitespace-nowrap"><span class="inline-block w-3 h-3 rounded-sm" style="background:rgba(16,185,129,0.7)"></span> Omzet</span>
                        <span class="flex items-center gap-1.5 whitespace-nowrap"><span class="inline-block w-3 h-3 rounded-sm" style="background:rgba(239,68,68,0.5)"></span> Pengeluaran</span>
                        <span class="flex items-center gap-1.5 whitespace-nowrap"><span class="inline-block w-3 h-3 rounded-sm" style="background:rgba(99,102,241,0.6)"></span> Profit</span>
                    </div>
                </div>
                <div class="chart-accent h-1 rounded-b-xl bg-yellow-500"></div>
            </div>
            <div class="chart-card bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                <div class="p-5 flex-1 flex flex-col">
                    <h3 class="text-sm font-semibold text-gray-700 mb-1 flex items-center gap-2">
                        <i class="fas fa-chart-donut text-yellow-500"></i>
                        Status Service
                    </h3>
                    <p class="text-[10px] text-gray-400 italic mb-3">Persentase status service pada periode terpilih</p>
                    <div class="relative flex-1 min-h-[180px] sm:min-h-[260px] flex items-center justify-center">
                        <canvas id="statusChart" style="max-height:100%;max-width:100%;"></canvas>
                    </div>
                    <div id="statusLegend" class="grid grid-cols-2 gap-x-4 gap-y-2 pt-3 border-t border-gray-100 mt-3 text-xs text-gray-500"></div>
                    <div class="pt-3 mt-3 border-t border-gray-100">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <p id="pickupSummaryPeriodLabel" class="text-[10px] text-gray-400 italic">Ringkasan Profit {{ $summaryPeriodLabel }}</p>
                            <button type="button" id="openStatusDetailBtn" class="text-[10px] font-semibold text-yellow-600 hover:text-yellow-700 whitespace-nowrap">Lihat rincian</button>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div class="rounded-lg border border-emerald-100 bg-emerald-50/60 px-3 py-2">
                                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700">
                                    <i class="fas fa-check-circle text-emerald-500"></i>
                                    <span>Sudah Diambil</span>
                                </div>
                                <p class="text-[11px] text-gray-500 mt-1"><span id="pickupTakenCount">{{ $pickupSummary->taken_count }}</span> service</p>
                                <p class="text-[10px] text-gray-400">Profit</p>
                                <p id="pickupTakenProfit" class="text-sm font-semibold tabular-nums {{ $pickupSummary->taken_profit >= 0 ? 'text-emerald-600' : 'text-red-600' }}">Rp {{ number_format($pickupSummary->taken_profit, 0, ',', '.') }}</p>
                            </div>
                            <div class="rounded-lg border border-amber-100 bg-amber-50/60 px-3 py-2">
                                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-amber-700">
                                    <i class="fas fa-clock text-amber-500"></i>
                                    <span>Belum Diambil</span>
                                </div>
                                <p class="text-[11px] text-gray-500 mt-1"><span id="pickupPendingCount">{{ $pickupSummary->pending_count }}</span> service</p>
                                <p class="text-[10px] text-gray-400">Profit</p>
                                <p id="pickupPendingProfit" class="text-sm font-semibold tabular-nums {{ $pickupSummary->pending_profit >= 0 ? 'text-emerald-600' : 'text-red-600' }}">Rp {{ number_format($pickupSummary->pending_profit, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="chart-accent h-1 rounded-b-xl bg-yellow-500"></div>
            </div>
        </div>
    </section>

    {{-- ============ BAGIAN C: Service Terbaru ============ --}}
    <section class="space-y-3 anm-wrap">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="h-5 w-1.5 rounded-full bg-gradient-to-b from-yellow-500 to-amber-500"></span>
                <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Service Terbaru</h2>
            </div>
            <a href="{{ route('services.index') }}" class="text-[11px] sm:text-xs text-yellow-600 hover:text-yellow-700 font-medium whitespace-nowrap">Lihat Semua &rarr;</a>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <p class="px-4 sm:px-5 pt-3 text-[10px] text-gray-400 italic">10 service terakhir yang dicatat</p>
            <div class="divide-y divide-gray-100" id="recentServicesList">
                @forelse($recentServices as $service)
                <div class="anm-row px-3 sm:px-5 py-2.5 sm:py-3 flex items-center justify-between hover:bg-gray-50/50">
                    <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gradient-to-br from-yellow-50 to-amber-100 items-center justify-center flex-shrink-0 hidden sm:flex">
                            <i class="fas fa-mobile-alt text-yellow-600 text-[10px] sm:text-xs"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $service->customer?->nama ?? '-' }}</p>
                            @php
                                $kr = is_string($service->kerusakan) ? json_decode($service->kerusakan, true) : $service->kerusakan;
                                $krNames = is_array($kr) ? array_map(fn($k) => is_array($k) ? ($k['nama'] ?? '') : $k, $kr) : [];
                            @endphp
                            <p class="text-xs text-gray-500 truncate">{{ $service->type_hp }} - {{ is_array($kr) ? implode(', ', array_filter($krNames)) : $service->kerusakan }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col items-end gap-1.5 flex-shrink-0 ml-2">
                        @php
                        $cls = match($service->status) { 'menunggu' => 'bg-yellow-100 text-yellow-700', 'dikerjakan' => 'bg-blue-100 text-blue-700', 'selesai' => 'bg-emerald-100 text-emerald-700', 'diambil' => 'bg-gray-100 text-gray-600', 'batal' => 'bg-red-100 text-red-700', default => 'bg-gray-100 text-gray-600' };
                        $label = match($service->status) { 'menunggu' => 'Menunggu', 'dikerjakan' => 'Dikerjakan', 'selesai' => 'Selesai', 'diambil' => 'Diambil', 'batal' => 'Batal', default => $service->status };
                        @endphp
                        <span class="inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full text-xs font-medium leading-none {{ $cls }}"><span class="w-1.5 h-1.5 rounded-full inline-block flex-shrink-0 opacity-75" style="background:currentColor"></span>{{ $label }}</span>
                        <span class="inline-flex items-center gap-1 text-xs text-gray-600 tabular-nums whitespace-nowrap">
                            <span class="font-medium">{{ $service->getTanggalDicatatLabel() }}</span>
                            <span class="text-gray-400" aria-hidden="true">&middot;</span>
                            <span class="font-medium">{{ $service->getJamDicatatLabel() }}</span>
                        </span>
                    </div>
                </div>
                @empty
                <div class="px-5 py-10 text-center text-gray-400">
                    <i class="fas fa-inbox text-3xl mb-2 block"></i>
                    <p class="text-sm">Belum ada service</p>
                </div>
                @endforelse
            </div>
        </div>
    </section>
</div>

{{-- Modal rincian profit per status --}}
<div id="statusDetailModal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true" aria-labelledby="statusDetailModalTitle">
    <div class="absolute inset-0 bg-gray-900/50" data-modal-close></div>
    <div class="relative z-10 flex min-h-full items-center justify-center p-4">
        <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-xl">
            <div class="flex items-start justify-between gap-3 border-b border-gray-100 px-5 py-4">
                <div>
                    <h3 id="statusDetailModalTitle" class="text-sm font-bold text-gray-800">Rincian Status Service</h3>
                    <p id="statusModalPeriod" class="mt-0.5 text-[11px] text-gray-400"></p>
                </div>
                <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100 hover:text-gray-600" data-modal-close aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="max-h-[70vh] overflow-y-auto px-5 py-4">
                <div class="grid grid-cols-2 gap-2">
                    <div class="rounded-lg border border-emerald-100 bg-emerald-50/60 px-3 py-2">
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold text-emerald-700">
                            <i class="fas fa-check-circle text-emerald-500"></i>
                            <span>Sudah Diambil</span>
                        </div>
                        <p class="mt-1 text-[11px] text-gray-500"><span id="statusModalTakenCount">0</span> service</p>
                        <p class="text-[10px] text-gray-400">Profit</p>
                        <p id="statusModalTakenProfit" class="text-sm font-semibold tabular-nums text-emerald-600">Rp 0</p>
                    </div>
                    <div class="rounded-lg border border-amber-100 bg-amber-50/60 px-3 py-2">
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold text-amber-700">
                            <i class="fas fa-clock text-amber-500"></i>
                            <span>Belum Diambil</span>
                        </div>
                        <p class="mt-1 text-[11px] text-gray-500"><span id="statusModalPendingCount">0</span> service</p>
                        <p class="text-[10px] text-gray-400">Profit</p>
                        <p id="statusModalPendingProfit" class="text-sm font-semibold tabular-nums text-emerald-600">Rp 0</p>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="border-b border-gray-100 text-left text-[10px] uppercase tracking-wide text-gray-400">
                                <th class="py-2 pr-3 font-semibold">Status</th>
                                <th class="py-2 px-3 text-right font-semibold">Jumlah</th>
                                <th class="py-2 pl-3 text-right font-semibold">Profit</th>
                            </tr>
                        </thead>
                        <tbody id="statusModalTable"></tbody>
                    </table>
                </div>

                <div class="mt-4 flex items-center justify-between gap-3 rounded-lg border border-emerald-100 bg-emerald-50/60 px-3 py-2">
                    <span class="text-xs font-semibold text-emerald-700">Total Profit</span>
                    <span id="statusModalTotalProfit" class="text-sm font-bold tabular-nums text-emerald-700">Rp 0</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
var periodLabels = @json($periodLabels);
var statusBreakdown = @json($statusBreakdown);
var pickupSummary = @json($pickupSummary);
var summaryPeriodLabel = @json($summaryPeriodLabel);
var statusOrder = ['menunggu', 'dikerjakan', 'selesai', 'diambil', 'batal'];
var statusMeta = {
    menunggu: { label: 'Menunggu', color: '#F59E0B' },
    dikerjakan: { label: 'Dikerjakan', color: '#3B82F6' },
    selesai: { label: 'Selesai', color: '#10B981' },
    diambil: { label: 'Diambil', color: '#6B7280' },
    batal: { label: 'Batal', color: '#EF4444' }
};
var statusCounts = {};
statusOrder.forEach(function(key) {
    statusCounts[key] = (statusBreakdown[key] && statusBreakdown[key].count) || 0;
});
var chartStatusKeys = [];
var chartInstance = null;
var statusChartInstance = null;
var lastUserAction = Date.now();
var refreshParams = {};
var dateFilterApi = {
    df: '{{ $fromDate->format('Y-m-d') }}',
    dt: '{{ $toDate->format('Y-m-d') }}',
    set: function(from, to) {
        this.df = from; this.dt = to;
        var el = document.getElementById('dashFilterBar');
        if (el) { try { Alpine.$data(el).df = from; Alpine.$data(el).dt = to; } catch(e) {} }
    }
};

var serverTimeOffset = {{ $serverNow }} - Date.now();
var appTimezone = @json(config('app.timezone', 'Asia/Jakarta'));
var liveClockTimer = null;
var liveClockFormatter = null;
try {
    liveClockFormatter = new Intl.DateTimeFormat('en-GB', {
        timeZone: appTimezone, hour: '2-digit', minute: '2-digit', second: '2-digit',
        hour12: false, hourCycle: 'h23'
    });
} catch (e) { liveClockFormatter = null; }

function renderLiveClock() {
    var el = document.getElementById('liveClock');
    if (!el) return;
    var now = new Date(Date.now() + serverTimeOffset);
    var text = liveClockFormatter
        ? liveClockFormatter.format(now)
        : String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0') + ':' + String(now.getSeconds()).padStart(2, '0');
    el.textContent = text;
    el.setAttribute('datetime', now.toISOString());
}

function scheduleLiveClock() {
    renderLiveClock();
    var delay = 1000 - (Date.now() % 1000) + 15;
    liveClockTimer = setTimeout(function () {
        renderLiveClock();
        scheduleLiveClock();
    }, delay);
}

document.addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'visible') {
        renderLiveClock();
    }
});

function fmtRp(val) {
    return 'Rp ' + Number(val).toLocaleString('id-ID');
}

function fmtPct(val) {
    return (val >= 0 ? '+' : '') + Number(val).toFixed(1) + '%';
}

function escHtml(str) {
    var div = document.createElement('div');
    div.appendChild(document.createTextNode(str || ''));
    return div.innerHTML;
}

function updateTabActive(period, hasCustom) {
    document.querySelectorAll('.period-btn').forEach(function(btn) {
        var p = btn.dataset.period;
        if (p === period && !hasCustom) {
            btn.className = 'period-btn w-full sm:w-auto px-2 lg:px-3.5 py-1.5 lg:py-2 text-xs lg:text-sm font-medium rounded-lg transition-colors bg-gradient-to-r from-yellow-500 to-amber-500 text-white shadow-sm';
        } else {
            btn.className = 'period-btn w-full sm:w-auto px-2 lg:px-3.5 py-1.5 lg:py-2 text-xs lg:text-sm font-medium rounded-lg transition-colors bg-white border border-gray-200 text-gray-600 hover:bg-gray-50 shadow-sm';
        }
    });
}

function updateChart(newChartData) {
    if (chartInstance) {
        chartInstance.data.labels = newChartData.labels;
        chartInstance.data.datasets[0].data = newChartData.omzet;
        chartInstance.data.datasets[1].data = newChartData.pengeluaran;
        chartInstance.data.datasets[2].data = newChartData.profit;
        chartInstance.resize();
        chartInstance.update();
    }
}

function syncStatusCounts() {
    statusCounts = {};
    statusOrder.forEach(function(key) {
        statusCounts[key] = (statusBreakdown[key] && statusBreakdown[key].count) || 0;
    });
}

function buildDoughnutData() {
    var labels = [], data = [], colors = [], keys = [];

    statusOrder.forEach(function(key) {
        var item = statusBreakdown[key] || { count: 0, profit: 0 };
        var count = Number(item.count) || 0;
        if (key === 'batal' && count === 0) return;

        var meta = statusMeta[key] || { label: key, color: '#9CA3AF' };
        labels.push(meta.label);
        data.push(count);
        colors.push(meta.color);
        keys.push(key);
    });

    return { labels: labels, data: data, colors: colors, keys: keys };
}

function updateStatusChart(newCounts, newBreakdown) {
    if (newBreakdown) {
        statusBreakdown = newBreakdown;
    } else if (newCounts) {
        statusOrder.forEach(function(key) {
            if (!statusBreakdown[key]) statusBreakdown[key] = { count: 0, profit: 0 };
            if (typeof newCounts[key] !== 'undefined') statusBreakdown[key].count = newCounts[key];
        });
    }

    syncStatusCounts();

    if (!statusChartInstance) return;

    var info = buildDoughnutData();
    chartStatusKeys = info.keys;
    statusChartInstance.data.labels = info.labels;
    statusChartInstance.data.datasets[0].data = info.data;
    statusChartInstance.data.datasets[0].backgroundColor = info.colors;
    statusChartInstance.update('none');
    renderStatusLegend(info.labels, info.data, info.colors, info.keys);
}

function renderStatusLegend(labels, data, colors, keys) {
    var wrap = document.getElementById('statusLegend');
    if (!wrap) return;
    var html = '';
    for (var i = 0; i < labels.length; i++) {
        var key = keys && keys[i] ? keys[i] : '';
        var profit = (statusBreakdown[key] && statusBreakdown[key].profit) || 0;
        html += '<div class="flex items-center gap-2 text-xs text-gray-500 text-left" title="' + labels[i] + ': ' + data[i] + ' service, Profit ' + fmtRp(profit) + '">'
            + '<span class="inline-block w-2.5 h-2.5 rounded-sm flex-shrink-0" style="background:' + colors[i] + '"></span>'
            + '<span class="truncate">' + labels[i] + '</span>'
            + '</div>';
    }
    wrap.innerHTML = html;
}

function setProfitText(el, value) {
    if (!el) return;
    var num = Number(value) || 0;
    el.textContent = fmtRp(num);
    el.classList.remove('text-emerald-600', 'text-red-600', 'text-emerald-700', 'text-red-700');
    el.classList.add(num >= 0 ? 'text-emerald-600' : 'text-red-600');
}

function updatePickupSummary(summary) {
    if (!summary) return;
    pickupSummary = summary;

    var takenCount = document.getElementById('pickupTakenCount');
    var pendingCount = document.getElementById('pickupPendingCount');
    var takenProfit = document.getElementById('pickupTakenProfit');
    var pendingProfit = document.getElementById('pickupPendingProfit');

    if (takenCount) takenCount.textContent = summary.taken_count || 0;
    if (pendingCount) pendingCount.textContent = summary.pending_count || 0;

    setProfitText(takenProfit, summary.taken_profit);
    setProfitText(pendingProfit, summary.pending_profit);
}

function updateSummaryPeriodLabel() {
    var el = document.getElementById('pickupSummaryPeriodLabel');
    if (!el) return;
    el.textContent = summaryPeriodLabel ? ('Ringkasan Profit ' + summaryPeriodLabel) : 'Ringkasan Profit';
}

function isStatusModalOpen() {
    var modal = document.getElementById('statusDetailModal');
    return modal && !modal.classList.contains('hidden');
}

function openStatusModal() {
    var modal = document.getElementById('statusDetailModal');
    if (!modal) return;

    renderStatusModal();
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeStatusModal() {
    var modal = document.getElementById('statusDetailModal');
    if (!modal) return;

    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function renderStatusModal() {
    var periodEl = document.getElementById('statusModalPeriod');
    if (periodEl) {
        periodEl.textContent = summaryPeriodLabel ? ('Ringkasan Profit ' + summaryPeriodLabel) : 'Ringkasan Profit';
    }

    var summary = pickupSummary || {};
    var takenCountEl = document.getElementById('statusModalTakenCount');
    var pendingCountEl = document.getElementById('statusModalPendingCount');
    var takenProfitEl = document.getElementById('statusModalTakenProfit');
    var pendingProfitEl = document.getElementById('statusModalPendingProfit');

    if (takenCountEl) takenCountEl.textContent = summary.taken_count || 0;
    if (pendingCountEl) pendingCountEl.textContent = summary.pending_count || 0;
    setProfitText(takenProfitEl, summary.taken_profit);
    setProfitText(pendingProfitEl, summary.pending_profit);

    var tbody = document.getElementById('statusModalTable');
    if (tbody) {
        var rows = '';

        statusOrder.forEach(function(key) {
            var meta = statusMeta[key] || { label: key, color: '#9CA3AF' };
            var item = statusBreakdown[key] || { count: 0, profit: 0 };
            var count = Number(item.count) || 0;
            var profit = key === 'batal' ? 0 : (Number(item.profit) || 0);

            rows += '<tr class="border-b border-gray-100 last:border-0">'
                + '<td class="py-2 pr-3"><span class="inline-flex items-center gap-1.5 text-gray-600"><span class="h-2 w-2 rounded-full" style="background:' + meta.color + '"></span>' + meta.label + '</span></td>'
                + '<td class="py-2 px-3 text-right tabular-nums text-gray-600">' + count + ' service</td>'
                + '<td class="py-2 pl-3 text-right tabular-nums font-semibold ' + (profit >= 0 ? 'text-emerald-600' : 'text-red-600') + '">' + (key === 'batal' ? '-' : fmtRp(profit)) + '</td>'
                + '</tr>';
        });

        tbody.innerHTML = rows;
    }

    var totalEl = document.getElementById('statusModalTotalProfit');
    if (totalEl) {
        var total = Number(summary.total_profit) || 0;
        totalEl.textContent = fmtRp(total);
        totalEl.classList.remove('text-emerald-700', 'text-red-700');
        totalEl.classList.add(total >= 0 ? 'text-emerald-700' : 'text-red-700');
    }
}

function updateRecentServices(services) {
    var wrap = document.getElementById('recentServicesList');
    if (!wrap || !services || services.length === 0) {
        if (wrap) wrap.innerHTML = '<div class="px-5 py-10 text-center text-gray-400"><i class="fas fa-inbox text-3xl mb-2 block"></i><p class="text-sm">Belum ada service</p></div>';
        return;
    }
    var statusMap = {
        'menunggu': { cls: 'bg-yellow-100 text-yellow-700', label: 'Menunggu' },
        'dikerjakan': { cls: 'bg-blue-100 text-blue-700', label: 'Dikerjakan' },
        'selesai': { cls: 'bg-emerald-100 text-emerald-700', label: 'Selesai' },
        'diambil': { cls: 'bg-gray-100 text-gray-600', label: 'Diambil' },
        'batal': { cls: 'bg-red-100 text-red-700', label: 'Batal' }
    };
    var html = '';
    services.forEach(function(s) {
        var st = statusMap[s.status] || { cls: 'bg-gray-100 text-gray-600', label: s.status };
        var kerusakan = '-';
        if (Array.isArray(s.kerusakan)) {
            kerusakan = s.kerusakan.map(function(kr) {
                return typeof kr === 'object' ? (kr.nama || '') : kr;
            }).filter(Boolean).join(', ');
        } else if (s.kerusakan) {
            kerusakan = s.kerusakan;
        }
                    html += '<div class="anm-row px-3 sm:px-5 py-2.5 sm:py-3 flex items-center justify-between hover:bg-gray-50/50">'
            + '<div class="flex items-center gap-2 sm:gap-3 min-w-0">'
            +   '<div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-gradient-to-br from-yellow-50 to-amber-100 items-center justify-center flex-shrink-0 hidden sm:flex"><i class="fas fa-mobile-alt text-yellow-600 text-[10px] sm:text-xs"></i></div>'
            +   '<div class="min-w-0">'
            +     '<p class="text-sm font-medium text-gray-900 truncate">' + s.customer_name + '</p>'
            +     '<p class="text-xs text-gray-500 truncate">' + s.type_hp + ' - ' + kerusakan + '</p>'
            +   '</div>'
            + '</div>'
            + '<div class="flex flex-col items-end gap-1.5 flex-shrink-0 ml-2">'
            +   '<span class="inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3 py-1 rounded-full text-xs font-medium leading-none ' + st.cls + '"><span class="w-1.5 h-1.5 rounded-full inline-block flex-shrink-0 opacity-75" style="background:currentColor"></span>' + st.label + '</span>'
            +   '<span class="inline-flex items-center gap-1 text-xs text-gray-600 tabular-nums whitespace-nowrap">'
            +     '<span class="font-medium">' + s.tanggal + '</span>'
            +     '<span class="text-gray-400" aria-hidden="true">&middot;</span>'
            +     '<span class="font-medium">' + s.jam + '</span>'
            +   '</span>'
            + '</div></div>';
    });
    wrap.innerHTML = html;
    setTimeout(function() {
        wrap.querySelectorAll('.anm-row').forEach(function(el, i) {
            setTimeout(function() { el.classList.add('anm-show'); }, i * 60);
        });
    }, 50);
}

{{-- Bangun SATU kartu KPI dengan struktur div seimbang (buka = tutup).
    Inilah kunci fix bug "angka hilang setelah filter tanggal": sebelumnya 4 kartu
    dibangun jadi satu rantai string yang saling bersarang tanpa </div> penutup. --}}
function sparkSVGMarkup(id, color, spark) {
    if (!spark || !spark.d) return '';
    var lineId = 'sparkLine' + id.charAt(0).toUpperCase() + id.slice(1);
    var fillId = 'sparkFill' + id.charAt(0).toUpperCase() + id.slice(1);
    var blurId = 'sparkBlur' + id.charAt(0).toUpperCase() + id.slice(1);
    var endX = (spark.endX === undefined || spark.endX === null) ? 195 : spark.endX;
    var endY = (spark.endY === undefined || spark.endY === null) ? 5 : spark.endY;
    // Tint terang dari warna garis untuk kilau berjalan.
    var flow = (function(hex) {
        hex = hex.replace('#', '');
        var t = function(c) { return Math.round(c + (255 - c) * 0.55); };
        var parts = [0, 2, 4].map(function(i) { return parseInt(hex.substr(i, 2), 16); });
        return '#' + parts.map(function(c) { return ('0' + t(c).toString(16)).slice(-2); }).join('');
    })(color);

    var flowPathId = 'sparkPath' + id.charAt(0).toUpperCase() + id.slice(1);

    return '<div class="mt-auto pt-3 hidden sm:block">'
        + '<svg class="kpi-spark w-full h-10" viewBox="0 0 200 40" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
        +   '<defs>'
        +     '<linearGradient id="' + lineId + '" x1="0" y1="0" x2="200" y2="0" gradientUnits="userSpaceOnUse">'
        +       '<stop offset="0%" stop-color="' + color + '" stop-opacity="0.95"/>'
        +       '<stop offset="100%" stop-color="' + color + '" stop-opacity="1"/>'
        +     '</linearGradient>'
        +     '<linearGradient id="' + fillId + '" x1="0" y1="0" x2="0" y2="1">'
        +       '<stop offset="0%" stop-color="' + color + '" stop-opacity="0.26"/>'
        +       '<stop offset="70%" stop-color="' + color + '" stop-opacity="0.06"/>'
        +       '<stop offset="100%" stop-color="' + color + '" stop-opacity="0"/>'
        +     '</linearGradient>'
        +     '<filter id="' + blurId + '" x="-10%" y="-40%" width="120%" height="180%"><feGaussianBlur stdDeviation="2.2"/></filter>'
        +   '</defs>'
        +   '<g class="spark-wave">'
        +     '<path class="spark-fill" d="' + spark.d + ' L200,40 L0,40 Z" fill="url(#' + fillId + ')"/>'
        +     '<path class="spark-glow" d="' + spark.d + '" fill="none" stroke="' + color + '" stroke-width="5" stroke-opacity="0.34" filter="url(#' + blurId + ')"/>'
        +     '<path class="spark-line" pathLength="100" d="' + spark.d + '" fill="none" stroke="url(#' + lineId + ')" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>'
        +     '<path class="spark-flow-glow" pathLength="100" d="' + spark.d + '" fill="none" stroke="' + flow + '" stroke-width="6.5" stroke-opacity="0.7" stroke-linecap="round" filter="url(#' + blurId + ')"/>'
        +     '<path id="' + flowPathId + '" class="spark-flow" pathLength="100" d="' + spark.d + '" fill="none" stroke="' + flow + '" stroke-width="3.2" stroke-opacity="0.95" stroke-linecap="round"/>'
        +     '<circle class="spark-dot" cx="' + endX + '" cy="' + endY + '" r="2.8" fill="' + color + '"/>'
        +     '<circle class="spark-ping" cx="' + endX + '" cy="' + endY + '" r="2.8" fill="none" stroke="' + color + '" stroke-width="1.5"/>'
        +     '<g class="spark-comet">'
        +       '<circle r="5" fill="' + flow + '" opacity="0.5" filter="url(#' + blurId + ')"/>'
        +       '<circle r="2.3" fill="' + flow + '"/>'
        +       '<animateMotion dur="3.2s" repeatCount="indefinite" begin="1.25s" calcMode="linear" keyPoints="0;0.7353" keyTimes="0;1"><mpath href="#' + flowPathId + '"/></animateMotion>'
        +     '</g>'
        +   '</g>'
        + '</svg>'
        + '</div>';
}

function kpiCardHTML(cfg) {
    var changeHtml;
    if (cfg.change !== null && cfg.change !== undefined) {
        var up = cfg.change >= 0;
        var good = cfg.upIsGood ? up : !up;       {{-- naik=bagus atau turun=bagus --}}
        var color = good ? 'emerald' : 'red';
        changeHtml = '<div class="flex items-center gap-1 mt-1">'
            + '<i class="fas fa-' + (up ? 'arrow-up' : 'arrow-down') + ' text-' + color + '-500 text-xs"></i>'
            + '<span class="text-xs font-medium text-' + color + '-600">' + fmtPct(cfg.change) + '</span>'
            + '<span class="text-xs text-gray-400">vs periode lalu</span>'
            + '</div>';
    } else {
        changeHtml = '<div class="flex items-center gap-1 mt-1"><span class="text-xs font-medium text-gray-400">Belum ada data pembanding</span></div>';
    }

    var foot  = cfg.foot  ? '<p class="text-xs text-gray-400 mt-3">' + cfg.foot + '</p>' : '';
    var extra = cfg.extra || '';
    var sparkSvg = sparkSVGMarkup(cfg.sparkId, cfg.sparkStroke, cfg.spark);

    return ''
    + '<div class="anm-card card-glow bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden group flex flex-col h-full transition-all duration-200 ease-in-out hover:-translate-y-1 hover:shadow-lg">'
    +   '<div class="p-4 sm:p-5 flex-1 flex flex-col">'
    +     '<div class="flex items-start justify-between">'
    +       '<div class="flex-1 min-w-0">'
+ '<p class="text-xs text-gray-500 uppercase tracking-wider font-medium truncate">' + cfg.title + '</p>'
+ '<p class="text-[10px] text-gray-400 italic mt-1 hidden sm:block truncate">' + cfg.desc + '</p>'
    +                             '<p class="text-base sm:text-xl lg:text-2xl font-bold mt-1 kpi-value ' + cfg.valueCls + '" data-value="' + cfg.value + '">' + fmtRp(cfg.value) + '</p>'
    +         extra
    +         changeHtml
    +       '</div>'
    +       '<div class="kpi-icon w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br ' + cfg.iconBg + ' flex items-center justify-center shadow-md flex-shrink-0">'
    +         '<i class="fas ' + cfg.icon + ' text-' + cfg.iconColor + ' text-sm sm:text-lg"></i>'
    +       '</div>'
    +     '</div>'
    +     foot
    +     sparkSvg
    +   '</div>'
    +   '<div class="card-bar h-1.5 rounded-b-xl ' + cfg.barCls + '"></div>'
    + '</div>';
}

function buildKpiCardsHTML(d, periodLabel) {
    var profitPositive = d.profit >= 0;
    var cards = [
        kpiCardHTML({
            title: 'Pengeluaran ' + periodLabel,
            desc: 'Modal sparepart - total biaya beli komponen service',
            value: d.pengeluaran, valueCls: 'text-red-500',
            icon: 'fa-cart-shopping', iconBg: 'from-red-50 to-rose-100', iconColor: 'red-600',
            change: d.changePengeluaran, upIsGood: false,
            foot: d.services + ' service tercatat',
            sparkId: 'pengeluaran',
            spark: (d.sparklines || {}).pengeluaran,
            sparkStroke: '#EF4444',
            barCls: 'bg-red-500'
        }),
        kpiCardHTML({
            title: 'Omzet ' + periodLabel,
            desc: 'Total tagihan jasa service ke pelanggan - belum dipotong biaya apapun',
            value: d.omzet, valueCls: 'text-gray-900',
            icon: 'fa-money-bill-wave', iconBg: 'from-emerald-50 to-green-100', iconColor: 'emerald-600',
            change: d.changeOmzet, upIsGood: true,
            foot: d.services + ' service tercatat',
            sparkId: 'omzet',
            spark: (d.sparklines || {}).omzet,
            sparkStroke: '#10B981',
            barCls: 'bg-emerald-500'
        }),
        kpiCardHTML({
            title: 'Kebutuhan Pribadi ' + periodLabel,
            desc: (function() {
                var regularFees = [], tambahanFees = [];
                if (d.fees && d.fees.length) {
                    d.fees.forEach(function(f) {
                        if (!(Number(f.total) > 0)) return;
                        if (f.kategori === 'fee_tambahan') { tambahanFees.push(f); }
                        else { regularFees.push(f); }
                    });
                }
                var parts = [];
                if (Number(d.bank_jago) > 0) { parts.push('Bank Jago'); }
                regularFees.forEach(function(f) { parts.push(f.label); });
                if (Number(d.lainnya) > 0) { parts.push('Lainnya'); }
                tambahanFees.forEach(function(f) { parts.push(f.label); });
                return parts.length
                    ? parts.join(' + ') + ' - total biaya kebutuhan harian'
                    : 'Belum ada komponen biaya pada periode ini';
            })(),
            value: d.kebutuhan_pribadi, valueCls: 'text-orange-600',
            icon: 'fa-wallet', iconBg: 'from-orange-50 to-amber-100', iconColor: 'orange-600',
            change: d.changeKebutuhan, upIsGood: false,
            extra: (function() {
                var regularFees = [], tambahanFees = [];
                if (d.fees && d.fees.length) {
                    d.fees.forEach(function(f) {
                        if (!(Number(f.total) > 0)) return;
                        if (f.kategori === 'fee_tambahan') { tambahanFees.push(f); }
                        else { regularFees.push(f); }
                    });
                }
                function renderFeeMobile(f, icon, color) {
                    return '<span class="text-gray-400 truncate"><i class="fas ' + icon + ' text-[10px] ' + color + ' mr-1"></i>' + escHtml(f.label) + '</span><span class="font-medium text-gray-900 tabular-nums text-right">' + fmtRp(f.total) + '</span>'
                        + (f.keterangan ? '<span class="text-[10px] text-gray-400 col-span-2 -mt-1 mb-1 pl-4 italic truncate">' + escHtml(f.keterangan) + '</span>' : '');
                }
                function renderFeeDesktop(f, icon, color) {
                    return '<div class="flex items-center justify-between gap-2"><span class="text-gray-400 truncate"><i class="fas ' + icon + ' text-[10px] ' + color + ' mr-1"></i>' + escHtml(f.label) + '</span><span class="font-medium text-gray-900 tabular-nums">' + fmtRp(f.total) + '</span></div>'
                        + (f.keterangan ? '<div class="text-[10px] text-gray-400 italic truncate pl-4 -mt-0.5">' + escHtml(f.keterangan) + '</div>' : '');
                }
                var feeMobile = '', feeDesktop = '';
                regularFees.forEach(function(f) {
                    feeMobile += renderFeeMobile(f, 'fa-user', 'text-purple-500');
                    feeDesktop += renderFeeDesktop(f, 'fa-user', 'text-purple-500');
                });
                if (Number(d.lainnya) > 0) {
                    feeMobile += '<span class="text-gray-400 truncate"><i class="fas fa-box text-[10px] text-amber-500 mr-1"></i>Lainnya</span><span class="font-medium text-gray-900 tabular-nums text-right">' + fmtRp(d.lainnya) + '</span>';
                    feeDesktop += '<div class="flex items-center justify-between gap-2"><span class="text-gray-400 truncate"><i class="fas fa-box text-[10px] text-amber-500 mr-1"></i>Lainnya</span><span class="font-medium text-gray-900 tabular-nums">' + fmtRp(d.lainnya) + '</span></div>';
                }
                tambahanFees.forEach(function(f) {
                    feeMobile += renderFeeMobile(f, 'fa-plus-circle', 'text-amber-500');
                    feeDesktop += renderFeeDesktop(f, 'fa-plus-circle', 'text-amber-500');
                });
                var bankJagoMobile = Number(d.bank_jago) > 0
                    ? '<span class="text-gray-400 truncate"><i class="fas fa-university text-[10px] text-blue-500 mr-1"></i>Bank Jago</span><span class="font-medium text-gray-900 tabular-nums text-right">' + fmtRp(d.bank_jago) + '</span>'
                    : '';
                var bankJagoDesktop = Number(d.bank_jago) > 0
                    ? '<div class="flex items-center justify-between gap-2"><span class="text-gray-400 truncate"><i class="fas fa-university text-[10px] text-blue-500 mr-1"></i>Bank Jago</span><span class="font-medium text-gray-900 tabular-nums">' + fmtRp(d.bank_jago) + '</span></div>'
                    : '';
                var emptyNote = (feeMobile === '' && bankJagoMobile === '')
                    ? '<span class="text-gray-400 italic col-span-2">Belum ada komponen biaya pada periode ini</span>'
                    : '';
                var emptyNoteDesktop = (feeDesktop === '' && bankJagoDesktop === '')
                    ? '<div class="text-gray-400 italic">Belum ada komponen biaya pada periode ini</div>'
                    : '';
                return '<div class="grid grid-cols-2 gap-x-3 gap-y-0.5 mt-3 text-xs sm:hidden">'
                    + bankJagoMobile
                    + feeMobile
                    + emptyNote
                    + '</div>'
                    + '<div class="hidden sm:block space-y-0.5 mt-3 text-xs">'
                    + bankJagoDesktop
                    + feeDesktop
                    + emptyNoteDesktop
                    + '</div>';
            })(),
            sparkId: 'kebutuhan',
            spark: (d.sparklines || {}).kebutuhan,
            sparkStroke: '#F59E0B',
            barCls: 'bg-orange-500'
        }),
        kpiCardHTML({
            title: 'Profit ' + periodLabel,
            desc: 'Sisa keuntungan setelah dikurangi seluruh Kebutuhan Pribadi',
            value: d.profit, valueCls: profitPositive ? 'text-emerald-600' : 'text-red-600',
            icon: 'fa-coins', iconBg: 'from-emerald-50 to-green-100', iconColor: 'emerald-600',
            change: d.changeProfit, upIsGood: true,
            foot: 'Omzet - Pengeluaran - Kebutuhan Pribadi',
            sparkId: 'profit',
            spark: (d.sparklines || {}).profit,
            sparkStroke: profitPositive ? '#10B981' : '#EF4444',
            barCls: profitPositive ? 'bg-emerald-500' : 'bg-red-500'
        })
    ];
    return cards.join('');
}

function updateCards(d) {
    // Update refreshParams untuk auto-refresh
    if (d.hasCustomRange) {
        refreshParams = { from: d.fromDateInput, to: d.toDateInput };
    } else if (d.period) {
        refreshParams = { period: d.period };
    }

    // Tab highlight
    updateTabActive(d.period, d.hasCustomRange);

    var periodLabel = d.hasCustomRange ? 'Rentang Kustom' : (periodLabels[d.period] || '');

    // Info bar
    var sameDay = d.fromDate === d.toDate;
    document.getElementById('infoFromDate').textContent = d.fromDate;
    document.getElementById('infoToDate').textContent = d.toDate;
    document.getElementById('infoToDate').classList.toggle('hidden', sameDay);
    document.getElementById('infoDateSep').classList.toggle('hidden', sameDay);
    document.getElementById('chartPeriodLabel').textContent = periodLabel;
    document.getElementById('infoPeriodLabel').textContent = periodLabel;

    // Badge
    var badge = document.getElementById('infoBadge');
    var isComp = d.isComplete;
    badge.className = 'inline-flex items-center gap-1 sm:gap-1.5 px-2 sm:px-3 py-1 sm:py-1.5 rounded-lg text-[10px] sm:text-xs font-medium whitespace-nowrap flex-shrink-0 ' + (isComp ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200');
    badge.innerHTML = '<i class="fas text-[10px] sm:text-xs ' + (isComp ? 'fa-check-circle' : 'fa-hourglass-half') + '"></i> ' + (isComp ? 'Selesai' : 'Belum Selesai');

    // Sinkronkan jam ke waktu server setiap kali data baru masuk
    if (d.serverNow) serverTimeOffset = d.serverNow - Date.now();
    renderLiveClock();

    var endDate = document.getElementById('infoEndDate');
    if (isComp) { endDate.style.display = 'none'; }
    else {
        endDate.style.display = '';
        document.getElementById('infoEndDateText').textContent = d.toDate;
        document.getElementById('infoEndTime').textContent = d.endTime || '23:59';
        var tzEl = document.getElementById('infoEndTimezone');
        if (tzEl && d.timezoneLabel) tzEl.textContent = d.timezoneLabel;
    }

    // Input date values — Alpine x-model akan sikronkan ke DOM
    dateFilterApi.set(d.fromDateInput, d.toDateInput);

    // Notif Kebutuhan Pribadi, empty state, KPI, chart
    updateKpiOnly(d, periodLabel);
}

function animateCounter(el, target, duration) {
    var start = 0;
    var startTime = null;
    el.classList.remove('kpi-bounce');
    function step(timestamp) {
        if (!startTime) startTime = timestamp;
        var progress = Math.min((timestamp - startTime) / duration, 1);
        var eased = 1 - (1 - progress) * (1 - progress);
        var current = Math.round(start + (target - start) * eased);
        el.textContent = 'Rp ' + current.toLocaleString('id-ID');
        if (progress < 1) {
            requestAnimationFrame(step);
        } else {
            el.classList.add('kpi-bounce');
            setTimeout(function() { el.classList.remove('kpi-bounce'); }, 250);
        }
    }
    requestAnimationFrame(step);
}

function animateKpiCounters() {
    document.querySelectorAll('.kpi-value').forEach(function(el) {
        var target = parseFloat(el.dataset.value) || 0;
        animateCounter(el, target, 800);
    });
}

function updateKpiOnly(d, periodLabel) {
    // Restore date inputs via Alpine x-model — tahan terhadap Chrome autofill
    if (d.fromDateInput && d.toDateInput) dateFilterApi.set(d.fromDateInput, d.toDateInput);
    if (!periodLabel) {
        periodLabel = d.hasCustomRange ? 'Rentang Kustom' : (periodLabels[d.period] || '');
    }

    // Notif Kebutuhan Pribadi
    var bw = document.getElementById('biayaNotifWrap');
    if (!d.biayaCount) {
        bw.innerHTML = '<div class="bg-orange-50 border border-orange-200 text-orange-700 px-4 py-3 rounded-xl flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3 shadow-sm">'
            + '<div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0">'
            + '<i class="fas fa-clock text-orange-500 text-lg flex-shrink-0"></i>'
            + '<span class="text-sm">Kebutuhan Pribadi hari ini <strong>belum tercatat</strong></span>'
            + '</div>'
            + '<a href="{{ route('biaya-harian.index') }}" class="w-full sm:w-auto px-4 py-1.5 bg-orange-500 hover:bg-orange-600 text-white rounded-lg text-sm font-medium text-center flex-shrink-0">Catat Sekarang</a>'
            + '</div>';
    } else {
        bw.innerHTML = '';
    }

    // Empty state
    var ew = document.getElementById('emptyStateWrap');
    if (d.services === 0) {
        ew.innerHTML = '<div class="bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">'
            + '<i class="fas fa-info-circle text-amber-500 text-lg"></i>'
            + '<div class="flex-1">Belum ada data service pada periode ini.'
            + '<span class="text-[11px] text-amber-600 block mt-0.5">Gunakan filter waktu atau pilih periode lain untuk melihat laporan.</span></div>'
            + '</div>';
    } else {
        ew.innerHTML = '';
    }

    // === 4 KPI Cards — Pengeluaran | Omzet | Kebutuhan Pribadi | Profit ===
    document.getElementById('rowKpi').innerHTML = buildKpiCardsHTML(d, periodLabel);
    animateKpiCounters();
    document.getElementById('rowKpi').querySelectorAll('.anm-card').forEach(function(el) { setTimeout(function() { el.classList.add('anm-show'); }, 30); });
    
    // Grafik
    updateChart(d.chartData);

    // Ringkasan dan rincian status mengikuti periode yang sama
    if (d.summaryPeriodLabel) summaryPeriodLabel = d.summaryPeriodLabel;
    updateSummaryPeriodLabel();
    if (d.pickupSummary) updatePickupSummary(d.pickupSummary);
    if (d.statusBreakdown) {
        updateStatusChart(d.statusCounts, d.statusBreakdown);
    } else if (d.statusCounts) {
        updateStatusChart(d.statusCounts);
    }
    if (isStatusModalOpen()) renderStatusModal();
}

function fetchData(params) {
    lastUserAction = Date.now();
    var url = '/dashboard/data?' + new URLSearchParams(params).toString();
    return fetch(url).then(function(r) { return r.json(); });
}

function readChartToken(name, fallback) {
    try {
        var value = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
        return value || fallback;
    } catch (e) {
        return fallback;
    }
}

function readChartNumber(name, fallback) {
    var n = parseFloat(readChartToken(name, ''));
    return isFinite(n) ? n : fallback;
}

/* Warna grafik dikunci: omzet hijau, pengeluaran merah, profit indigo.
   Style UI hanya mengubah bentuk, bayangan, permukaan, dan tipografi. */
function chartThemeTokens() {
    var dark = document.documentElement.classList.contains('dark');
    return {
        grid: dark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(15, 23, 42, 0.06)',
        text: dark ? '#94A3B8' : '#666666',
        tooltipBg: dark ? 'rgba(15, 23, 42, 0.96)' : 'rgba(0, 0, 0, 0.8)',
        tooltipText: '#FFFFFF',
        tooltipBorder: dark ? 'rgba(255, 255, 255, 0.12)' : 'transparent',
        tooltipBorderWidth: dark ? 1 : 0,
        tooltipRadius: readChartNumber('--ui-chart-tooltip-radius', 6),
        tooltipTitleSize: readChartNumber('--ui-chart-tooltip-title-size', 13),
        tooltipBodySize: readChartNumber('--ui-chart-tooltip-body-size', 12),
        tooltipPadding: readChartNumber('--ui-chart-tooltip-padding', 12),
        tooltipTitleMargin: readChartNumber('--ui-chart-tooltip-title-margin', 6),
        tooltipBodySpacing: readChartNumber('--ui-chart-tooltip-body-spacing', 4),
        tooltipBoxPadding: readChartNumber('--ui-chart-tooltip-box-padding', 4),
        barRadius: readChartNumber('--ui-chart-bar-radius', 7),
        barRatio: readChartNumber('--ui-chart-bar-ratio', 0.7),
        categoryRatio: readChartNumber('--ui-chart-category-ratio', 0.75),
        barBorderWidth: readChartNumber('--ui-chart-bar-border-width', 1),
        cutout: readChartToken('--ui-chart-cutout', '70%'),
        fontSize: readChartNumber('--ui-chart-font-size', 9),
        fontFamily: readChartToken('--ui-chart-font-family', "'Instrument Sans', ui-sans-serif, system-ui, sans-serif")
    };
}

function applyTooltipStyle(tooltip, t) {
    if (!tooltip) return;
    tooltip.backgroundColor = t.tooltipBg;
    tooltip.titleColor = t.tooltipText;
    tooltip.bodyColor = t.tooltipText;
    tooltip.borderColor = t.tooltipBorder;
    tooltip.borderWidth = t.tooltipBorderWidth;
    tooltip.cornerRadius = t.tooltipRadius;
    tooltip.padding = t.tooltipPadding;
    tooltip.titleMarginBottom = t.tooltipTitleMargin;
    tooltip.bodySpacing = t.tooltipBodySpacing;
    tooltip.boxPadding = t.tooltipBoxPadding;
    tooltip.titleFont = { family: t.fontFamily, size: t.tooltipTitleSize, weight: 700 };
    tooltip.bodyFont = { family: t.fontFamily, size: t.tooltipBodySize, weight: 500 };
}

function formatRupiahCompact(v) {
    v = Number(v) || 0;
    var abs = Math.abs(v);
    if (abs >= 1000000000) return 'Rp ' + (v / 1000000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + 'M';
    if (abs >= 1000000) return 'Rp ' + (v / 1000000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + 'jt';
    if (abs >= 1000) return 'Rp ' + (v / 1000).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + 'rb';
    return 'Rp ' + v.toLocaleString('id-ID');
}

function applyChartLayout() {
    if (!chartInstance) return;
    var narrow = window.innerWidth < 640;
    var o = chartInstance.options || {};
    if (o.layout) {
        o.layout.padding = narrow ? { top: 4, right: 4, bottom: 0, left: 0 } : { top: 5, right: 10, bottom: 0, left: 5 };
    }
    if (o.scales && o.scales.y && o.scales.y.ticks) {
        o.scales.y.ticks.maxTicksLimit = narrow ? 4 : 6;
        o.scales.y.ticks.callback = function(v) {
            return narrow ? formatRupiahCompact(v) : 'Rp ' + Number(v).toLocaleString('id-ID');
        };
    }
    if (o.scales && o.scales.x && o.scales.x.ticks) {
        o.scales.x.ticks.maxTicksLimit = narrow ? 4 : 8;
        o.scales.x.ticks.autoSkip = true;
    }
    chartInstance.update('none');
}

function applyChartTheme() {
    var t = chartThemeTokens();

    if (chartInstance) {
        if (chartInstance.data && chartInstance.data.datasets) {
            chartInstance.data.datasets.forEach(function(ds) {
                ds.borderWidth = t.barBorderWidth;
                ds.borderRadius = t.barRadius;
                ds.barPercentage = t.barRatio;
                ds.categoryPercentage = t.categoryRatio;
            });
        }
        try {
            const cfg = chartInstance.config || {};
            const o = cfg.options || {};
            if (o.scales && o.scales.y) {
                o.scales.y.grid = o.scales.y.grid || {};
                o.scales.y.grid.color = t.grid;
                if (o.scales.y.ticks) {
                    o.scales.y.ticks.color = t.text;
                    o.scales.y.ticks.font = { family: t.fontFamily, size: t.fontSize };
                }
            }
            if (o.scales && o.scales.x) {
                o.scales.x.grid = o.scales.x.grid || {};
                o.scales.x.grid.color = t.grid;
                if (o.scales.x.ticks) {
                    o.scales.x.ticks.color = t.text;
                    o.scales.x.ticks.font = { family: t.fontFamily, size: t.fontSize };
                }
            }
            if (o.plugins && o.plugins.tooltip) {
                applyTooltipStyle(o.plugins.tooltip, t);
            }
            chartInstance.update('none');
        } catch (e) {
            console.warn('[dashboard] chart theme update gagal', e);
        }
    }

    if (statusChartInstance) {
        var sopt = statusChartInstance.config ? statusChartInstance.config.options : {};
        try {
            sopt.cutout = t.cutout;
            if (sopt.plugins && sopt.plugins.tooltip) {
                applyTooltipStyle(sopt.plugins.tooltip, t);
            }
            statusChartInstance.update('none');
        } catch (e) {
            console.warn('[dashboard] status chart theme update gagal', e);
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Init charts
    var chartData = @json($chartData);
    var ctx1 = document.getElementById('revenueChart');
    if (ctx1) {
        chartInstance = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    { label: 'Omzet', data: chartData.omzet, backgroundColor: 'rgba(16,185,129,0.7)', borderColor: '#10B981', borderWidth: 1, borderRadius: 7, barPercentage: 0.7, categoryPercentage: 0.75, hoverBackgroundColor: 'rgba(16,185,129,0.95)', hoverBorderColor: '#059669', hoverBorderWidth: 2 },
                    { label: 'Pengeluaran', data: chartData.pengeluaran, backgroundColor: 'rgba(239,68,68,0.5)', borderColor: '#EF4444', borderWidth: 1, borderRadius: 7, barPercentage: 0.7, categoryPercentage: 0.75, hoverBackgroundColor: 'rgba(239,68,68,0.8)', hoverBorderColor: '#DC2626', hoverBorderWidth: 2 },
                    { label: 'Profit', data: chartData.profit, backgroundColor: 'rgba(99,102,241,0.6)', borderColor: '#6366F1', borderWidth: 1, borderRadius: 7, barPercentage: 0.7, categoryPercentage: 0.75, hoverBackgroundColor: 'rgba(99,102,241,0.85)', hoverBorderColor: '#4F46E5', hoverBorderWidth: 2 },
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                animation: { duration: 900, easing: 'easeOutBack' },
                layout: { padding: { top: 5, right: 10, bottom: 0, left: 5 } },
                onHover: function(e) { e.native.target.style.cursor = e.chart.getElementsAtEventForMode(e, 'index', { intersect: false }).length ? 'pointer' : 'default'; },
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false, backgroundColor: 'rgba(0,0,0,0.8)', titleFont: { size: 13, weight: 700 }, bodyFont: { size: 12, weight: 500 }, padding: 12, cornerRadius: 6, titleMarginBottom: 6, bodySpacing: 4, boxPadding: 4, titleColor: '#fff', bodyColor: '#fff' },
                },
                scales: {
                    y: { beginAtZero: true, min: 0, ticks: { callback: function(v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); }, font: { size: 9 } }, grid: { color: 'rgba(15,23,42,0.06)', drawTicks: false }, border: { display: false } },
                    x: { grid: { display: false }, border: { display: false }, ticks: { maxRotation: 0, font: { size: 9 }, autoSkip: true, maxTicksLimit: 8 } }
                }
            }
        });
        applyChartLayout();
        // Pastikan ukuran canvas mengikuti tinggi wadah (mis. saat kartu ikut meregang di desktop)
        var chartBox = ctx1.parentElement;
        if (chartBox && typeof ResizeObserver !== 'undefined') {
            var lastBoxH = chartBox.clientHeight;
            new ResizeObserver(function() {
                var h = chartBox.clientHeight;
                if (h && h !== lastBoxH) {
                    lastBoxH = h;
                    if (chartInstance) chartInstance.resize();
                }
            }).observe(chartBox);
        }
    }

    var ctx2 = document.getElementById('statusChart');
    if (ctx2) {
        var statusInfo = buildDoughnutData();
        chartStatusKeys = statusInfo.keys;

        statusChartInstance = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: statusInfo.labels,
                datasets: [{ data: statusInfo.data, backgroundColor: statusInfo.colors, borderWidth: 0 }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                cutout: '70%',
                animation: { animateRotate: true, duration: 1000, easing: 'easeOutQuart' },
                interaction: { mode: 'nearest', intersect: true },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0,0,0,0.8)',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        titleFont: { size: 13, weight: 700 },
                        bodyFont: { size: 12, weight: 500 },
                        padding: 12,
                        cornerRadius: 6,
                        titleMarginBottom: 6,
                        bodySpacing: 4,
                        boxPadding: 4,
                        callbacks: {
                            title: function(items) {
                                var key = chartStatusKeys[items[0].dataIndex];
                                return statusMeta[key] ? statusMeta[key].label : (items[0].label || '');
                            },
                            label: function(context) {
                                var key = chartStatusKeys[context.dataIndex];
                                var profit = (statusBreakdown[key] && statusBreakdown[key].profit) || 0;
                                return [context.raw + ' service', 'Profit: ' + fmtRp(profit)];
                            }
                        }
                    }
                }
            }
        });
        renderStatusLegend(statusInfo.labels, statusInfo.data, statusInfo.colors, statusInfo.keys);
    }

    // Chrome grafik (grid, teks, tooltip, radius, cutout) mengikuti token tema/style
    applyChartTheme();
    if (window.MutationObserver) {
        var appearanceObserver = new MutationObserver(function() {
            window.requestAnimationFrame(applyChartTheme);
        });
        appearanceObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class', 'data-theme', 'data-ui'] });
    }

    // Rincian status
    var openStatusDetailBtn = document.getElementById('openStatusDetailBtn');
    if (openStatusDetailBtn) {
        openStatusDetailBtn.addEventListener('click', openStatusModal);
    }

    document.querySelectorAll('#statusDetailModal [data-modal-close]').forEach(function(el) {
        el.addEventListener('click', closeStatusModal);
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isStatusModalOpen()) closeStatusModal();
    });

    // Tab clicks
    document.querySelectorAll('.period-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            var p = this.dataset.period;
            fetchData({ period: p }).then(function(data) { updateCards(data); });
        });
    });

    // Apply date filter — baca dari Alpine data, bukan DOM (tahan terhadap Chrome autofill)
    document.getElementById('applyDateBtn').addEventListener('click', function() {
        var el = document.getElementById('dashFilterBar');
        var from, to;
        if (el) { try { var a = Alpine.$data(el); from = a.df; to = a.dt; } catch(e) {} }
        if (!from || !to) { from = document.getElementById('filterFrom').value; to = document.getElementById('filterTo').value; }
        if (!from || !to) { alert('Harap isi tanggal Dari dan Sampai terlebih dahulu.'); return; }
        if (from > to) { alert('Tanggal "Dari" tidak boleh lebih besar dari tanggal "Sampai".'); return; }
        dateFilterApi.set(from, to);
        fetchData({ from: from, to: to }).then(function(data) { updateCards(data); });
    });

    // Auto-refresh tiap 30 detik (gentle: lewati jika user baru saja berinteraksi)
    var currentParams = new URLSearchParams(window.location.search);
    if (currentParams.get('period')) refreshParams = { period: currentParams.get('period') };
    else if (currentParams.get('from') && currentParams.get('to')) { refreshParams = { from: currentParams.get('from'), to: currentParams.get('to') }; }
    else refreshParams = { period: '{{ $period }}' };

    setInterval(function() {
        if (Date.now() - lastUserAction < 15000) return; {{-- jangan ganggu saat user aktif --}}
        {{-- Fetch dashboard data terpisah dari recent-services agar error satu tidak blokir yang lain --}}
        fetch('/dashboard/data?' + new URLSearchParams(refreshParams).toString())
            .then(function(r) { return r.json(); })
            .then(function(dashData) { updateKpiOnly(dashData); })
            .catch(function() {});
        fetch('/dashboard/recent-services')
            .then(function(r) { return r.json(); })
            .then(function(recentData) {
                updateRecentServices(recentData.recentServices);
            })
            .catch(function() {});
    }, 30000);

    window.addEventListener('resize', function() {
        if (chartInstance) chartInstance.resize();
        if (statusChartInstance) statusChartInstance.resize();
    });

    // ===== Animations =====
    setTimeout(function() {
        document.querySelectorAll('.anm-wrap').forEach(function(el) {
            el.classList.add('anm-show');
        });
    }, 50);

    setTimeout(function() {
        document.querySelectorAll('.anm-card').forEach(function(el) {
            el.classList.add('anm-show');
        });
    }, 350);

    setTimeout(function() {
        document.querySelectorAll('.anm-row').forEach(function(el, i) {
            setTimeout(function() { el.classList.add('anm-show'); }, i * 60);
        });
    }, 100);

    var badge = document.getElementById('infoBadge');
    if (badge && badge.textContent.includes('Belum')) badge.classList.add('anm-pulse');

    // Jam berjalan real-time (detik, menit, jam) — sinkron ke waktu server
    if (liveClockTimer) clearTimeout(liveClockTimer);
    scheduleLiveClock();

    // Sesuaikan skala grafik batang saat ukuran layar berubah (mobile vs desktop)
    var chartResizeTimer = null;
    window.addEventListener('resize', function() {
        clearTimeout(chartResizeTimer);
        chartResizeTimer = setTimeout(applyChartLayout, 150);
    });
});
</script>
@endpush
