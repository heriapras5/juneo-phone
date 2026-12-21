@php
    $currentTheme = old('theme_color', $settings['theme_color'] ?? 'default');
    $currentUi = old('ui_style', $settings['ui_style'] ?? 'default');
@endphp

@push('styles')
<style>
    .appearance-option {
        position: relative;
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
    }
    .appearance-option:hover { border-color: #d1d5db; }
    .appearance-option:has(input:checked) {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--accent) 22%, transparent);
    }
    .appearance-option:has(input:focus-visible) {
        outline: 2px solid color-mix(in srgb, var(--accent) 65%, transparent);
        outline-offset: 2px;
    }
    html.dark .appearance-option { background-color: #111827; border-color: #1f2937; }
    html.dark .appearance-option:hover { border-color: #374151; }
    html.dark .appearance-option:has(input:checked) { border-color: var(--accent); }

    /* Miniatur style UI: tipografi dan bentuk mengikuti karakter tiap style */
    .ui-thumb {
        position: relative;
        display: flex;
        gap: 5px;
        height: 86px;
        padding: 8px;
        border-radius: 9px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        background: color-mix(in srgb, var(--accent) 5%, #f8fafc);
        pointer-events: none;
    }
    .ui-thumb-side { width: 15px; border-radius: 5px; background: #111827; flex-shrink: 0; }
    .ui-thumb-main { flex: 1; display: flex; flex-direction: column; gap: 4px; min-width: 0; }
    .ui-thumb-bar { height: 7px; border-radius: 4px; background: #ffffff; border: 1px solid #e5e7eb; }
    .ui-thumb-row { flex: 1; display: flex; gap: 4px; min-height: 0; }
    .ui-thumb-card { flex: 1; border-radius: 6px; background: #ffffff; border: 1px solid #e5e7eb; box-shadow: 0 4px 8px -6px rgba(15, 23, 42, 0.28); }
    .ui-thumb-btn { height: 6px; width: 34%; border-radius: 4px; background: linear-gradient(90deg, var(--accent), var(--accent-strong)); }

    .ui-thumb-minimal { background: #fafafa; }
    .ui-thumb-minimal .ui-thumb-card,
    .ui-thumb-minimal .ui-thumb-bar { border-radius: 3px; box-shadow: none; }
    .ui-thumb-minimal .ui-thumb-btn { border-radius: 3px; background: var(--brand-yellow-500); }

    .ui-thumb-clay { background: color-mix(in srgb, var(--accent) 8%, #f4f2ee); border-color: transparent; }
    .ui-thumb-clay .ui-thumb-card { border-radius: 11px; border-color: #ffffff; box-shadow: 0 6px 10px -6px color-mix(in srgb, var(--accent) 45%, transparent), inset 0 1px 1px #ffffff, inset 0 -2px 4px color-mix(in srgb, var(--accent) 18%, transparent); }
    .ui-thumb-clay .ui-thumb-bar { border-radius: 6px; border-color: #ffffff; }
    .ui-thumb-clay .ui-thumb-btn { height: 7px; border-radius: 7px; background: linear-gradient(180deg, color-mix(in srgb, var(--brand-yellow-500) 75%, white), var(--brand-amber-600)); box-shadow: inset 0 1px 1px rgba(255,255,255,.55), inset 0 -2px 3px rgba(0,0,0,.2); }

    .ui-thumb-saas { background: linear-gradient(180deg, color-mix(in srgb, var(--accent) 8%, #f8fafc), #f8fafc); }
    .ui-thumb-saas .ui-thumb-card { border-radius: 4px; border-color: #e2e8f0; box-shadow: 0 5px 9px -7px rgba(15, 23, 42, 0.3); }
    .ui-thumb-saas .ui-thumb-btn { border-radius: 3px; background: linear-gradient(180deg, var(--brand-yellow-500), var(--brand-amber-600)); }

    .ui-thumb-bento {
        background-color: #f3f4f6;
        background-image: linear-gradient(to right, rgba(15, 23, 42, 0.06) 1px, transparent 1px), linear-gradient(to bottom, rgba(15, 23, 42, 0.06) 1px, transparent 1px);
        background-size: 12px 12px;
    }
    .ui-thumb-bento .ui-thumb-side { border-radius: 4px; }
    .ui-thumb-bento .ui-thumb-card { border-radius: 8px; border-color: #d1d5db; box-shadow: none; }
    .ui-thumb-bento .ui-thumb-bar { border-radius: 4px; box-shadow: none; }
    .ui-thumb-bento .ui-thumb-btn { border-radius: 4px; background: var(--brand-yellow-500); }

    .ui-thumb-glass { background: linear-gradient(135deg, color-mix(in srgb, var(--accent) 34%, #eef2f7), #dfe7f2 55%, color-mix(in srgb, var(--accent) 18%, #eef2f7)); border-color: rgba(255,255,255,.8); }
    .ui-thumb-glass .ui-thumb-side { background: rgba(15, 23, 42, 0.72); }
    .ui-thumb-glass .ui-thumb-card { background: rgba(255,255,255,.55); border-color: rgba(255,255,255,.75); box-shadow: 0 5px 12px -8px rgba(15,23,42,.45); }
    .ui-thumb-glass .ui-thumb-bar { background: rgba(255,255,255,.55); border-color: rgba(255,255,255,.75); }
    .ui-thumb-glass .ui-thumb-btn { border-radius: 4px; background: linear-gradient(180deg, var(--brand-yellow-500), var(--brand-amber-600)); }

    .ui-thumb-apple { background: #f5f5f7; }
    .ui-thumb-apple .ui-thumb-side { background: linear-gradient(180deg, #1d1d1f, #000000); }
    .ui-thumb-apple .ui-thumb-bar { border-color: rgba(0,0,0,.06); box-shadow: 0 1px 2px rgba(0,0,0,.04); }
    .ui-thumb-apple .ui-thumb-card { border-color: rgba(0,0,0,.05); border-radius: 9px; box-shadow: 0 5px 10px -7px rgba(0,0,0,.28); }
    .ui-thumb-apple .ui-thumb-btn { border-radius: 999px; height: 7px; background: var(--brand-yellow-500); }

    .ui-thumb-darkpremium { background: #07090d; border-color: #1f2937; }
    .ui-thumb-darkpremium .ui-thumb-side { background: #0c0e13; }
    .ui-thumb-darkpremium .ui-thumb-bar { background: #0f1116; border-color: rgba(255,255,255,.08); }
    .ui-thumb-darkpremium .ui-thumb-card { background: #111318; border-color: rgba(255,255,255,.08); box-shadow: 0 6px 10px -7px rgba(0,0,0,.9); }
    .ui-thumb-darkpremium .ui-thumb-btn { background: linear-gradient(180deg, var(--brand-yellow-500), var(--brand-amber-600)); }

    html.dark .ui-thumb-minimal { background: #0b1220; border-color: #1f2937; }
    html.dark .ui-thumb-minimal .ui-thumb-card,
    html.dark .ui-thumb-minimal .ui-thumb-bar { background: #111827; border-color: #1f2937; }
    html.dark .ui-thumb-saas { background: linear-gradient(180deg, color-mix(in srgb, var(--accent) 10%, #0b1220), #0b1220); border-color: #1f2937; }
    html.dark .ui-thumb-saas .ui-thumb-card { background: #111827; border-color: rgba(255,255,255,.08); }
    html.dark .ui-thumb-saas .ui-thumb-bar { background: #111827; border-color: #1f2937; }
    html.dark .ui-thumb-bento { background-color: #0b1220; border-color: #1f2937; background-image: linear-gradient(to right, rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,.05) 1px, transparent 1px); }
    html.dark .ui-thumb-bento .ui-thumb-card { background: #111827; border-color: #1f2937; }
    html.dark .ui-thumb-bento .ui-thumb-bar { background: #0f172a; border-color: #1f2937; }
    html.dark .ui-thumb-apple { background: #000000; border-color: #1f2937; }
    html.dark .ui-thumb-apple .ui-thumb-card { background: #1c1c1e; border-color: rgba(255,255,255,.08); }
    html.dark .ui-thumb-apple .ui-thumb-bar { background: #1c1c1e; border-color: rgba(255,255,255,.08); }
    html.dark .ui-thumb-clay { background: #0c1018; border-color: #1f2937; }
    html.dark .ui-thumb-clay .ui-thumb-card { background: #171b26; border-color: rgba(255,255,255,.07); box-shadow: 0 6px 10px -6px rgba(0,0,0,.7), inset 0 1px 1px rgba(255,255,255,.07); }
    html.dark .ui-thumb-clay .ui-thumb-bar { background: #121721; border-color: rgba(255,255,255,.06); }
    html.dark .ui-thumb-glass { border-color: rgba(255,255,255,.15); }
</style>
@endpush

<div class="w-full bg-white border border-gray-200 rounded-xl shadow-sm p-5 lg:p-6"
    x-data="{
        theme: @js($currentTheme),
        ui: @js($currentUi),
        savedTheme: @js($currentTheme),
        savedUi: @js($currentUi),
        get dirty() { return this.theme !== this.savedTheme || this.ui !== this.savedUi; },
        preferDark() {
            try { return localStorage.getItem('theme') === 'dark'; } catch (e) { return false; }
        },
        applyPreview() {
            const root = document.documentElement;
            root.dataset.theme = this.theme;
            root.dataset.ui = this.ui;
            root.classList.toggle('dark', this.ui === 'darkpremium' || this.preferDark());
        },
        resetPreview() {
            this.theme = this.savedTheme;
            this.ui = this.savedUi;
            this.applyPreview();
        }
    }">
    <form method="POST" action="{{ route('settings.appearance') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="mt-0.5 w-1 h-5 bg-yellow-500 rounded-full flex-shrink-0"></span>
                <div>
                    <h3 class="text-sm font-semibold text-gray-900">Tampilan Aplikasi</h3>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">Pilih warna tema dan gaya antarmuka. Pratinjau langsung terlihat di halaman ini. Klik Simpan untuk menerapkan ke semua pengguna.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2 xl:gap-0">
            <fieldset class="min-w-0 xl:pr-8">
                <legend class="text-[13px] font-semibold text-gray-800">Warna Tema</legend>
                <p class="text-[11px] text-gray-500 mt-0.5 mb-3">Warna aksen untuk tombol, menu aktif, dan nuansa sidebar, header, kartu, serta tabel.</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    @foreach($themeColors as $id => $meta)
                    <label class="appearance-option flex items-center gap-3 rounded-lg px-3 py-2.5 cursor-pointer">
                        <input type="radio" name="theme_color" value="{{ $id }}" class="sr-only"
                            x-model="theme" @change="applyPreview()" @checked($currentTheme === $id)>
                        <span class="flex-shrink-0 w-6 h-6 rounded-full ring-1 ring-black/5"
                            style="background: linear-gradient(135deg, {{ $meta['accent'] }}, {{ $meta['strong'] }});"></span>
                        <span class="min-w-0">
                            <span class="block text-[13px] font-medium text-gray-800 truncate">{{ $meta['label'] }}</span>
                            <span class="block text-[10px] text-gray-400 tabular-nums">{{ $meta['accent'] }}</span>
                        </span>
                    </label>
                    @endforeach
                </div>
            </fieldset>

            <fieldset class="min-w-0 xl:border-l xl:border-gray-100 xl:pl-8">
                <legend class="text-[13px] font-semibold text-gray-800">Style UI</legend>
                <p class="text-[11px] text-gray-500 mt-0.5 mb-3">Mengubah bentuk permukaan, sudut, bayangan, dan tipografi kartu KPI serta grafik. Susunan halaman tetap.</p>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(150px,1fr))] gap-3">
                    @foreach($uiStyles as $id => $meta)
                    <label class="appearance-option flex flex-col gap-2 rounded-lg p-2.5 cursor-pointer">
                        <input type="radio" name="ui_style" value="{{ $id }}" class="sr-only"
                            x-model="ui" @change="applyPreview()" @checked($currentUi === $id)>
                        <span class="ui-thumb ui-thumb-{{ $id }}" aria-hidden="true">
                            <span class="ui-thumb-side"></span>
                            <span class="ui-thumb-main">
                                <span class="ui-thumb-bar"></span>
                                <span class="ui-thumb-row">
                                    <span class="ui-thumb-card"></span>
                                    <span class="ui-thumb-card"></span>
                                </span>
                                <span class="ui-thumb-btn"></span>
                            </span>
                        </span>
                        <span class="min-w-0 px-0.5 pb-0.5">
                            <span class="block text-[13px] font-semibold text-gray-800 leading-tight">{{ $meta['label'] }}</span>
                            <span class="block text-[11px] text-gray-500 leading-snug mt-0.5">{{ $meta['description'] }}</span>
                        </span>
                    </label>
                    @endforeach
                </div>
            </fieldset>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 pt-4 border-t border-gray-100">
            <button type="submit"
                class="px-4 py-2 bg-gradient-to-r from-yellow-500 to-amber-500 hover:from-yellow-400 hover:to-amber-400 text-white text-sm font-medium rounded-lg flex items-center gap-2 shadow-sm shadow-yellow-500/25 transition-colors">
                <i class="fas fa-save text-xs"></i>
                Simpan Tampilan
            </button>
            <button type="button" @click="resetPreview()" :disabled="!dirty"
                class="px-3 py-2 text-sm font-medium rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
                Batalkan Pratinjau
            </button>
            <span x-show="dirty" x-cloak class="text-[11px] text-amber-700 ml-auto">Pratinjau belum disimpan</span>
        </div>
    </form>
</div>
