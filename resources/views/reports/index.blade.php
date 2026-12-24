@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title')
    @if($from && $to)
        Laporan Service {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} s.d. {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}
    @else
        Laporan Service {{ $tahun }}
    @endif
@endsection

@section('content')
<div class="space-y-4" x-data="{ loading: false }">
    <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
        @php
            $selectedCustomerLabel = '';
            if ($selectedCustomer) {
                $selectedPhone = trim((string) $selectedCustomer->no_hp);
                $selectedCustomerLabel = $selectedCustomer->nama . ($selectedPhone !== '' ? ' (' . $selectedPhone . ')' : '');
            }
        @endphp
        <form method="GET">
            <div class="flex flex-wrap items-end gap-3">
                <div class="w-full sm:w-64">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Pelanggan</label>
                    <div class="relative" x-data="customerSearch(
                        {{ \Illuminate\Support\Js::from($selectedCustomer?->id ?? '') }},
                        {{ \Illuminate\Support\Js::from($selectedCustomerLabel) }},
                        {{ \Illuminate\Support\Js::from(route('reports.customers')) }}
                    )" @click.outside="open = false">
                        <input type="hidden" name="customer_id" :value="selectedId">
                        <input type="text" x-ref="input" x-model="query"
                            @input="onInput()" @focus="onFocus()"
                            @keydown.escape="open = false"
                            placeholder="Cari nama / no. HP pelanggan..."
                            autocomplete="off"
                            class="w-full pl-3 pr-8 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-500/30 focus:border-yellow-500 text-gray-900 placeholder-gray-400 outline-none">
                        <button type="button" x-show="selectedId || query" x-cloak @click="clear()"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-5 h-5 flex items-center justify-center rounded-full text-gray-400 hover:text-gray-600 hover:bg-gray-100"
                            aria-label="Hapus pilihan pelanggan">
                            <i class="fas fa-times text-[10px]"></i>
                        </button>
                        <div x-show="open" x-cloak
                            class="absolute z-30 mt-1 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                            <div x-show="loading" class="px-3 py-2 text-xs text-gray-400">Mencari...</div>
                            <template x-if="!loading && results.length === 0">
                                <div class="px-3 py-2 text-xs text-gray-400">Pelanggan tidak ditemukan</div>
                            </template>
                            <template x-for="customer in results" :key="customer.id">
                                <button type="button" @click="choose(customer)"
                                    class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-yellow-50 transition-colors"
                                    x-text="label(customer)"></button>
                            </template>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Tahun</label>
                    <select name="tahun"
                        class="px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-yellow-500/30 text-gray-900 outline-none min-w-[100px]">
                        @forelse($tahunTersedia as $th)
                        <option value="{{ $th }}" {{ (int) $tahun === $th && !$from && !$to ? 'selected' : '' }}>{{ $th }}</option>
                        @empty
                        <option value="{{ date('Y') }}">{{ date('Y') }}</option>
                        @endforelse
                    </select>
                </div>
                <div class="w-[calc(50%-0.5rem)] sm:w-auto">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Dari</label>
                    <div class="relative w-full sm:w-40" x-data="dateField({{ \Illuminate\Support\Js::from($from ?? '') }})">
                        <input type="date" name="from" x-ref="input" x-model="value"
                            @focus="focused = true" @blur="focused = false" @click="openPicker()"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            aria-label="Dari Tanggal" title="Dari Tanggal" autocomplete="off">
                        <div class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm text-left pointer-events-none"
                            :class="[value ? 'text-gray-900' : 'text-gray-400', focused ? 'border-yellow-500 ring-2 ring-yellow-500/30' : '']">
                            <span x-text="display">dd/mm/yyyy</span>
                        </div>
                        <i class="fas fa-calendar pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                    </div>
                </div>
                <div class="w-[calc(50%-0.5rem)] sm:w-auto">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Sampai</label>
                    <div class="relative w-full sm:w-40" x-data="dateField({{ \Illuminate\Support\Js::from($to ?? '') }})">
                        <input type="date" name="to" x-ref="input" x-model="value"
                            @focus="focused = true" @blur="focused = false" @click="openPicker()"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                            aria-label="Sampai Tanggal" title="Sampai Tanggal" autocomplete="off">
                        <div class="w-full px-3 py-2 bg-white border border-gray-200 rounded-lg text-sm text-left pointer-events-none"
                            :class="[value ? 'text-gray-900' : 'text-gray-400', focused ? 'border-yellow-500 ring-2 ring-yellow-500/30' : '']">
                            <span x-text="display">dd/mm/yyyy</span>
                        </div>
                        <i class="fas fa-calendar pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400"></i>
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-yellow-500 to-amber-500 text-white rounded-lg text-sm font-medium hover:from-yellow-400 hover:to-amber-400 shadow-sm">
                    <i class="fas fa-search"></i> Filter
                </button>
                @if(request()->filled('customer_id') || $from || $to)
                <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm hover:bg-gray-200 flex items-center gap-1 shadow-sm">
                    <i class="fas fa-times"></i> Reset
                </a>
                @endif
                <a href="{{ route('reports.export-excel', request()->query()) }}" target="_blank" rel="noopener noreferrer"
                    class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm hover:bg-emerald-700 flex items-center gap-1.5 shadow-sm">
                    <i class="fas fa-file-excel"></i> Download Excel
                </a>
                <a href="{{ route('reports.preview-pdf', request()->query()) }}" target="_blank" rel="noopener noreferrer"
                    @click="loading = true; setTimeout(() => loading = false, 3000)"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700 flex items-center gap-1.5 shadow-sm"
                    :class="{ 'opacity-50 cursor-not-allowed': loading }">
                    <i x-show="!loading" class="fas fa-file-pdf"></i>
                    <i x-show="loading" class="fas fa-spinner fa-spin"></i>
                    <span x-text="loading ? 'Memproses...' : 'Cetak PDF'"></span>
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="rounded-xl" x-data="scrollSync">
            <div class="overflow-x-auto" x-ref="table" @scroll="syncFromTable">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center min-w-[40px]">No</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-left whitespace-nowrap">No. Service</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-left whitespace-nowrap">Pelanggan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-left max-w-[200px]">Type HP</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-left max-w-[220px]">Kerusakan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center min-w-[60px]">Teknisi</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-right whitespace-nowrap">Pengeluaran</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-right whitespace-nowrap">Jasa</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-left max-w-[160px]">Keterangan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-600 uppercase tracking-wider text-right whitespace-nowrap">Keuntungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($services as $service)
                    <tr class="hover:bg-yellow-50/50">
                        <td class="px-4 py-3 text-sm text-gray-500 text-center whitespace-nowrap">{{ $loop->iteration + ($services->currentPage() - 1) * $services->perPage() }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-yellow-600 whitespace-nowrap">{{ $service->service_number }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 text-center whitespace-nowrap">{{ $service->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap max-w-[160px] overflow-hidden text-ellipsis" title="{{ $service->customer->nama ?? '-' }}">{{ $service->customer->nama ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-[200px]" title="
                            @php
                                $allTypes = collect([$service->type_hp])
                                    ->concat($service->serviceItems->pluck('type_hp'))
                                    ->unique()
                                    ->values();
                            @endphp
                            @foreach($allTypes as $type)
- {{ $type }}
                            @endforeach
                        ">
                            @php
                                $allTypes = collect([$service->type_hp])
                                    ->concat($service->serviceItems->pluck('type_hp'))
                                    ->unique()
                                    ->values();
                            @endphp
                            @foreach($allTypes as $type)
                            <div class="truncate">- {{ $type }}</div>
                            @endforeach
                        </td>
                        @php
                            $rMerger = collect();
                            $rItems = $service->serviceItems;
                            if ($rItems->isNotEmpty()) {
                                foreach ($rItems as $rItem) {
                                    $rKrList = is_array($rItem->kerusakan) ? $rItem->kerusakan : (json_decode($rItem->kerusakan, true) ?: []);
                                    foreach ($rKrList as $rKr) {
                                        $rMerger->push([
                                            'nama' => is_array($rKr) ? ($rKr['nama'] ?? '') : $rKr,
                                            'teknisi' => is_array($rKr) ? ($rKr['teknisi'] ?? '') : ($rItem->teknisi ?? $service->teknisi ?? ''),
                                        ]);
                                    }
                                }
                            } elseif ($service->kerusakan) {
                                $rKrList = is_array($service->kerusakan) ? $service->kerusakan : (json_decode($service->kerusakan, true) ?: []);
                                foreach ($rKrList as $rKr) {
                                    $rMerger->push([
                                        'nama' => is_array($rKr) ? ($rKr['nama'] ?? '') : $rKr,
                                        'teknisi' => is_array($rKr) ? ($rKr['teknisi'] ?? '') : ($service->teknisi ?? ''),
                                    ]);
                                }
                            }
                        @endphp
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-[220px]">
                            @forelse($rMerger as $rKr)
                                <div class="truncate leading-relaxed">
                                    <span class="text-gray-400">-</span>
                                    <span>{{ $rKr['nama'] }}</span>
                                </div>
                            @empty
                                <span class="text-gray-400">-</span>
                            @endforelse
                        </td>
                        <td class="px-4 py-3 text-sm text-center whitespace-nowrap">
                            @forelse($rMerger as $rKr)
                                @php
                                    $rKrHelper = $rKr['teknisi'] ? $helpers->first(fn($h) => strtolower($h->nama) === strtolower($rKr['teknisi'])) : null;
                                @endphp
                                <div class="leading-relaxed">
                                    @if($rKr['teknisi'])
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium border {{ $rKrHelper?->warna ?? 'bg-gray-100 text-gray-600 border-gray-200' }}">{{ $rKrHelper?->nama ?? ucfirst($rKr['teknisi']) }}</span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </div>
                            @empty
                                <span class="text-gray-400">-</span>
                            @endforelse
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap tabular-nums text-right">Rp {{ number_format($service->pengeluaran, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap tabular-nums text-right">Rp {{ number_format($service->jasa, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-[160px] overflow-hidden text-ellipsis whitespace-nowrap" title="{{ $service->keterangan ?? '' }}">{{ $service->keterangan ?? '' }}</td>
                        <td class="px-4 py-3 text-sm whitespace-nowrap tabular-nums text-right {{ $service->keuntungan >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            Rp {{ number_format($service->keuntungan, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="px-5 py-8 text-center text-gray-500">
                            @if(request()->filled('customer_id'))
                                <i class="fas fa-search text-3xl mb-2 block text-gray-300"></i>
                                Data Tidak Ditemukan
                            @else
                                <i class="fas fa-file-alt text-3xl mb-2 block text-gray-300"></i>
                                Tidak ada data untuk periode ini
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            <div class="sticky bottom-0 z-20 overflow-x-auto h-4 bg-white border-t border-gray-200" x-ref="mirror" @scroll="syncFromMirror">
                <div :style="{ width: ($refs.table?.scrollWidth||0)+'px', height:'1px' }"></div>
            </div>
        </div>
        <div class="p-5 border-t border-gray-100">
            {{ $services->links() }}
        </div>
    </div>

    @php $profit = $totalOmzet - $totalPengeluaran - $kebutuhanPribadi; @endphp
    @if($services->total() > 0)
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
        <div class="px-5 py-4">
            <div class="flex items-center gap-2 mb-4">
                <span class="h-4 w-1 rounded-full bg-gradient-to-b from-yellow-500 to-amber-500"></span>
                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wide">Ringkasan Periode</h3>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-4 items-stretch">
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col h-full">
                    <div class="p-3 sm:p-5 flex-1 flex flex-col gap-1">
                        <div class="flex items-center gap-1 sm:gap-2">
                            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-red-50 to-rose-100 flex items-center justify-center shadow-md flex-shrink-0">
                                <i class="fas fa-cart-shopping text-red-600 text-sm sm:text-lg"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-gray-500 font-medium uppercase tracking-wider">Pengeluaran</p>
                                <p class="text-[10px] text-gray-400 truncate">Modal sparepart</p>
                            </div>
                        </div>
                        <p class="text-sm sm:text-lg font-bold text-red-600 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                    </div>
                    <div class="h-1 bg-red-500"></div>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col h-full">
                    <div class="p-3 sm:p-5 flex-1 flex flex-col gap-1">
                        <div class="flex items-center gap-1 sm:gap-2">
                            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-emerald-50 to-green-100 flex items-center justify-center shadow-md flex-shrink-0">
                                <i class="fas fa-money-bill-wave text-emerald-600 text-sm sm:text-lg"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-gray-500 font-medium uppercase tracking-wider">Omzet</p>
                                <p class="text-[10px] text-gray-400 truncate">Total tagihan jasa</p>
                            </div>
                        </div>
                        <p class="text-sm sm:text-lg font-bold text-gray-900 mt-1">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</p>
                    </div>
                    <div class="h-1 bg-emerald-500"></div>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col h-full">
                    <div class="p-3 sm:p-5 flex-1 flex flex-col gap-1">
                        <div class="flex items-center gap-1 sm:gap-2">
                            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-orange-50 to-amber-100 flex items-center justify-center shadow-md flex-shrink-0">
                                <i class="fas fa-wallet text-orange-600 text-sm sm:text-lg"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-gray-500 font-medium uppercase tracking-wider">Kebutuhan Pribadi</p>
                                <p class="text-[10px] text-gray-400 truncate">Bank Jago + Fee + Lainnya</p>
                            </div>
                        </div>
                        <p class="text-sm sm:text-lg font-bold text-orange-600 mt-1">Rp {{ number_format($kebutuhanPribadi, 0, ',', '.') }}</p>
                    </div>
                    <div class="h-1 bg-orange-500"></div>
                </div>
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col h-full">
                    <div class="p-3 sm:p-5 flex-1 flex flex-col gap-1">
                        <div class="flex items-center gap-1 sm:gap-2">
                            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl {{ $profit >= 0 ? 'bg-gradient-to-br from-emerald-50 to-green-100' : 'bg-gradient-to-br from-red-50 to-rose-100' }} flex items-center justify-center shadow-md flex-shrink-0">
                                <i class="fas fa-coins {{ $profit >= 0 ? 'text-emerald-600' : 'text-red-600' }} text-sm sm:text-lg"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-gray-500 font-medium uppercase tracking-wider">Profit</p>
                                <p class="text-[10px] text-gray-400 truncate">Omzet - Pengeluaran - Kebutuhan Pribadi</p>
                            </div>
                        </div>
                        <p class="text-sm sm:text-lg font-bold {{ $profit >= 0 ? 'text-emerald-600' : 'text-red-600' }} mt-1">Rp {{ number_format($profit, 0, ',', '.') }}</p>
                    </div>
                    <div class="h-1 {{ $profit >= 0 ? 'bg-emerald-500' : 'bg-red-500' }}"></div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Loading Overlay PDF --}}
    <div x-show="loading" x-cloak
        x-transition:enter="transition-opacity duration-100"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity duration-75"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl px-10 py-8 text-center" @click.stop>
            <i class="fas fa-spinner fa-spin text-4xl text-yellow-500 mb-4 block"></i>
            <p class="text-sm font-medium text-gray-700">Menyiapkan laporan...</p>
            <p class="text-xs text-gray-400 mt-1">Mohon tunggu sebentar</p>
        </div>
    </div>
</div>
@endsection
