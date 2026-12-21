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

    /* Miniatur style UI: digambar agar mirip tampilan nyata tiap style */
    .ui-thumb {
        position: relative;
        display: flex;
        gap: 6px;
        height: 92px;
        padding: 8px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        background: #f8fafc;
        pointer-events: none;
    }
    .ui-thumb-side {
        display: flex; flex-direction: column; gap: 3px; padding: 5px 3px;
        width: 17px; border-radius: 5px; background: #111827; flex-shrink: 0;
    }
    .ui-thumb-side::before { content: ''; width: 5px; height: 5px; margin: 0 auto 2px; border-radius: 50%; background: var(--accent); }
    .ui-thumb-side::after { content: ''; flex: 1; border-radius: 2px; background: repeating-linear-gradient(180deg, rgba(255,255,255,.32) 0 3px, transparent 3px 7px); }
    .ui-thumb-main { flex: 1; display: flex; flex-direction: column; gap: 5px; min-width: 0; }
    .ui-thumb-bar { position: relative; height: 10px; border-radius: 5px; background: #ffffff; border: 1px solid #e5e7eb; }
    .ui-thumb-bar::after { content: ''; position: absolute; right: 3px; top: 50%; width: 16px; height: 4px; margin-top: -2px; border-radius: 3px; background: linear-gradient(90deg, var(--accent), var(--accent-strong)); }
    .ui-thumb-row { flex: 1; display: flex; gap: 4px; min-height: 0; }
    .ui-thumb-card { position: relative; display: flex; flex-direction: column; gap: 3px; flex: 1; padding: 5px; border-radius: 6px; background: #ffffff; border: 1px solid #e5e7eb; box-shadow: 0 4px 8px -6px rgba(15, 23, 42, 0.28); overflow: hidden; }
    .ui-thumb-card::before { content: ''; width: 60%; height: 3px; border-radius: 2px; background: #cbd5e1; }
    .ui-thumb-card::after { content: ''; margin-top: auto; width: 100%; height: 3px; border-radius: 2px; background: var(--accent); }
    .ui-thumb-btn { align-self: flex-end; height: 6px; width: 34%; border-radius: 4px; background: linear-gradient(90deg, var(--accent), var(--accent-strong)); }

    /* Default UI: sidebar gelap, kartu putih, tombol gradasi aksen */
    .ui-thumb-default { background: color-mix(in srgb, var(--accent) 5%, #f8fafc); }
    .ui-thumb-default .ui-thumb-card { box-shadow: 0 5px 10px -7px rgba(15, 23, 42, 0.35); }
    .ui-thumb-default .ui-thumb-card::after { background: linear-gradient(90deg, var(--accent), var(--accent-strong)); }

    /* Modern Minimalist: datar, tanpa bayangan, garis aksen tipis */
    .ui-thumb-minimal { background: #fafafa; }
    .ui-thumb-minimal .ui-thumb-side { border-radius: 3px; }
    .ui-thumb-minimal .ui-thumb-bar { border-radius: 3px; box-shadow: none; }
    .ui-thumb-minimal .ui-thumb-card { border-radius: 3px; box-shadow: none; }
    .ui-thumb-minimal .ui-thumb-card::before { height: 2px; background: #d1d5db; }
    .ui-thumb-minimal .ui-thumb-card::after { height: 2px; border-radius: 2px; background: var(--accent); }
    .ui-thumb-minimal .ui-thumb-btn { height: 2px; width: 40%; border-radius: 2px; background: var(--accent); }

    /* Claymorphism: sudut besar, bayangan lembut dan timbul */
    .ui-thumb-clay { background: color-mix(in srgb, var(--accent) 8%, #f4f2ee); border-color: transparent; }
    .ui-thumb-clay .ui-thumb-side { border-radius: 9px; background: linear-gradient(160deg, #2a2f3a, #111827); }
    .ui-thumb-clay .ui-thumb-bar { border-radius: 9px; border-color: #ffffff; box-shadow: 0 4px 8px -6px color-mix(in srgb, var(--accent) 35%, transparent), inset 0 1px 1px #ffffff; }
    .ui-thumb-clay .ui-thumb-card { border-radius: 12px; border-color: #ffffff; box-shadow: 0 8px 14px -8px color-mix(in srgb, var(--accent) 45%, transparent), inset 0 1px 1px #ffffff, inset 0 -3px 6px color-mix(in srgb, var(--accent) 16%, transparent); }
    .ui-thumb-clay .ui-thumb-card::before { background: #c7bfb3; }
    .ui-thumb-clay .ui-thumb-card::after { height: 4px; border-radius: 999px; }
    .ui-thumb-clay .ui-thumb-btn { align-self: flex-end; height: 7px; width: 40%; border-radius: 999px; background: linear-gradient(180deg, color-mix(in srgb, var(--brand-yellow-500) 75%, white), var(--brand-amber-600)); box-shadow: inset 0 1px 1px rgba(255,255,255,.55), inset 0 -2px 3px rgba(0,0,0,.2); }

    /* Modern SaaS: rapat, tegas, garis aksen tipis di bawah kartu */
    .ui-thumb-saas { background: linear-gradient(180deg, color-mix(in srgb, var(--accent) 8%, #f8fafc), #f8fafc); }
    .ui-thumb-saas .ui-thumb-side { border-radius: 4px; background: linear-gradient(180deg, #0f172a, #020617); }
    .ui-thumb-saas .ui-thumb-side::before { border-radius: 2px; }
    .ui-thumb-saas .ui-thumb-bar { border-radius: 4px; border-color: #e2e8f0; }
    .ui-thumb-saas .ui-thumb-card { border-radius: 4px; border-color: #e2e8f0; box-shadow: 0 5px 9px -7px rgba(15, 23, 42, 0.3); }
    .ui-thumb-saas .ui-thumb-card::after { height: 2px; border-radius: 1px; }
    .ui-thumb-saas .ui-thumb-btn { align-self: stretch; width: 30%; height: 5px; border-radius: 3px; background: linear-gradient(180deg, var(--brand-yellow-500), var(--brand-amber-600)); }

    /* Bento Grid: latar grid, border tegas, sudut kotak */
    .ui-thumb-bento {
        background-color: #f3f4f6;
        background-image: linear-gradient(to right, rgba(15, 23, 42, 0.07) 1px, transparent 1px), linear-gradient(to bottom, rgba(15, 23, 42, 0.07) 1px, transparent 1px);
        background-size: 12px 12px;
    }
    .ui-thumb-bento .ui-thumb-side { border-radius: 3px; }
    .ui-thumb-bento .ui-thumb-side::before { border-radius: 1px; }
    .ui-thumb-bento .ui-thumb-bar { border-radius: 3px; }
    .ui-thumb-bento .ui-thumb-bar::after { border-radius: 1px; }
    .ui-thumb-bento .ui-thumb-card { border-radius: 8px; border: 1.5px solid #cbd5e1; box-shadow: 2px 2px 0 0 color-mix(in srgb, var(--accent) 22%, #e5e7eb); }
    .ui-thumb-bento .ui-thumb-card::after { height: 4px; border-radius: 0; }
    .ui-thumb-bento .ui-thumb-btn { align-self: stretch; width: 32%; height: 5px; border-radius: 2px; background: var(--brand-yellow-500); }

    /* Glassmorphism: kaca buram di atas latar berwarna */
    .ui-thumb-glass { background: linear-gradient(135deg, color-mix(in srgb, var(--accent) 38%, #eef2f7), #dfe7f2 55%, color-mix(in srgb, var(--accent) 20%, #eef2f7)); border-color: rgba(255,255,255,.8); }
    .ui-thumb-glass::before { content: ''; position: absolute; width: 46px; height: 46px; right: -12px; top: -14px; border-radius: 50%; background: color-mix(in srgb, var(--accent) 45%, transparent); filter: blur(6px); }
    .ui-thumb-glass::after { content: ''; position: absolute; width: 36px; height: 36px; left: 14px; bottom: -14px; border-radius: 50%; background: rgba(255,255,255,.65); filter: blur(6px); }
    .ui-thumb-glass > span { position: relative; z-index: 1; }
    .ui-thumb-glass .ui-thumb-side { background: rgba(15, 23, 42, 0.72); border-radius: 6px; -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .ui-thumb-glass .ui-thumb-bar { background: rgba(255,255,255,.5); border-color: rgba(255,255,255,.75); border-radius: 6px; box-shadow: 0 4px 10px -8px rgba(15,23,42,.4); -webkit-backdrop-filter: blur(4px); backdrop-filter: blur(4px); }
    .ui-thumb-glass .ui-thumb-card { background: rgba(255,255,255,.5); border-color: rgba(255,255,255,.75); border-radius: 9px; box-shadow: 0 6px 14px -9px rgba(15,23,42,.45); -webkit-backdrop-filter: blur(5px); backdrop-filter: blur(5px); }
    .ui-thumb-glass .ui-thumb-card::before { background: rgba(100,116,139,.35); }
    .ui-thumb-glass .ui-thumb-card::after { height: 4px; border-radius: 999px; background: color-mix(in srgb, var(--accent) 80%, white); }
    .ui-thumb-glass .ui-thumb-btn { height: 6px; width: 34%; border-radius: 999px; background: linear-gradient(90deg, var(--accent), var(--accent-strong)); box-shadow: 0 3px 8px -4px color-mix(in srgb, var(--accent) 60%, transparent); }

    /* Apple-Inspired: tenang, sudut besar, tombol pill */
    .ui-thumb-apple { background: #f5f5f7; }
    .ui-thumb-apple .ui-thumb-side { background: linear-gradient(180deg, #1d1d1f, #000000); border-radius: 7px; }
    .ui-thumb-apple .ui-thumb-bar { border-color: rgba(0,0,0,.06); border-radius: 7px; box-shadow: 0 1px 2px rgba(0,0,0,.04); }
    .ui-thumb-apple .ui-thumb-bar::after { border-radius: 999px; }
    .ui-thumb-apple .ui-thumb-card { border-color: rgba(0,0,0,.05); border-radius: 11px; box-shadow: 0 6px 12px -8px rgba(0,0,0,.3); }
    .ui-thumb-apple .ui-thumb-card::before { background: #d1d5db; }
    .ui-thumb-apple .ui-thumb-card::after { height: 4px; border-radius: 999px; }
    .ui-thumb-apple .ui-thumb-btn { align-self: flex-end; height: 7px; width: 34%; border-radius: 999px; background: var(--brand-yellow-500); }

    /* Dark Premium: gelap, hairline, aksen tipis */
    .ui-thumb-darkpremium { background: radial-gradient(60px 40px at 85% 0%, color-mix(in srgb, var(--accent) 16%, transparent), transparent 70%), #07090d; border-color: #1f2937; }
    .ui-thumb-darkpremium .ui-thumb-side { background: #0c0e13; border: 1px solid rgba(255,255,255,.07); }
    .ui-thumb-darkpremium .ui-thumb-bar { background: #0f1116; border-color: rgba(255,255,255,.08); border-radius: 4px; }
    .ui-thumb-darkpremium .ui-thumb-bar::after { background: var(--accent); border-radius: 999px; height: 3px; }
    .ui-thumb-darkpremium .ui-thumb-card { background: #111318; border-color: rgba(255,255,255,.08); border-radius: 8px; box-shadow: inset 0 1px 0 rgba(255,255,255,.04), 0 6px 10px -7px rgba(0,0,0,.9); }
    .ui-thumb-darkpremium .ui-thumb-card::before { background: #334155; }
    .ui-thumb-darkpremium .ui-thumb-card::after { height: 2px; background: var(--accent); }
    .ui-thumb-darkpremium .ui-thumb-btn { align-self: flex-end; height: 2px; width: 38%; border-radius: 2px; background: var(--accent); }

    html.dark .ui-thumb-default { background: #0b1220; border-color: #1f2937; }
    html.dark .ui-thumb-default .ui-thumb-bar { background: #111827; border-color: #1f2937; }
    html.dark .ui-thumb-default .ui-thumb-card { background: #111827; border-color: #1f2937; }
    html.dark .ui-thumb-default .ui-thumb-card::before { background: #475569; }
    html.dark .ui-thumb-minimal { background: #0b1220; border-color: #1f2937; }
    html.dark .ui-thumb-minimal .ui-thumb-bar { background: #111827; border-color: #1f2937; }
    html.dark .ui-thumb-minimal .ui-thumb-card { background: #111827; border-color: #1f2937; }
    html.dark .ui-thumb-minimal .ui-thumb-card::before { background: #475569; }
    html.dark .ui-thumb-saas { background: linear-gradient(180deg, color-mix(in srgb, var(--accent) 10%, #0b1220), #0b1220); border-color: #1f2937; }
    html.dark .ui-thumb-saas .ui-thumb-card { background: #111827; border-color: rgba(255,255,255,.08); }
    html.dark .ui-thumb-saas .ui-thumb-card::before { background: #475569; }
    html.dark .ui-thumb-saas .ui-thumb-bar { background: #111827; border-color: #1f2937; }
    html.dark .ui-thumb-bento { background-color: #0b1220; border-color: #1f2937; background-image: linear-gradient(to right, rgba(255,255,255,.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,.05) 1px, transparent 1px); }
    html.dark .ui-thumb-bento .ui-thumb-card { background: #111827; border-color: #334155; box-shadow: 2px 2px 0 0 rgba(255,255,255,.06); }
    html.dark .ui-thumb-bento .ui-thumb-card::before { background: #475569; }
    html.dark .ui-thumb-bento .ui-thumb-bar { background: #0f172a; border-color: #1f2937; }
    html.dark .ui-thumb-apple { background: #000000; border-color: #1f2937; }
    html.dark .ui-thumb-apple .ui-thumb-card { background: #1c1c1e; border-color: rgba(255,255,255,.08); }
    html.dark .ui-thumb-apple .ui-thumb-card::before { background: #63636a; }
    html.dark .ui-thumb-apple .ui-thumb-bar { background: #1c1c1e; border-color: rgba(255,255,255,.08); }
    html.dark .ui-thumb-clay { background: #0c1018; border-color: #1f2937; }
    html.dark .ui-thumb-clay .ui-thumb-card { background: #171b26; border-color: rgba(255,255,255,.07); box-shadow: 0 6px 10px -6px rgba(0,0,0,.7), inset 0 1px 1px rgba(255,255,255,.07); }
    html.dark .ui-thumb-clay .ui-thumb-bar { background: #121721; border-color: rgba(255,255,255,.06); }
    html.dark .ui-thumb-glass { background: linear-gradient(135deg, color-mix(in srgb, var(--accent) 30%, #1e293b), #0f172a 55%, color-mix(in srgb, var(--accent) 18%, #1e293b)); border-color: rgba(255,255,255,.15); }
    html.dark .ui-thumb-glass .ui-thumb-bar { background: rgba(255,255,255,.12); border-color: rgba(255,255,255,.18); }
    html.dark .ui-thumb-glass .ui-thumb-card { background: rgba(255,255,255,.1); border-color: rgba(255,255,255,.16); }
    html.dark .ui-thumb-glass .ui-thumb-card::before { background: rgba(255,255,255,.35); }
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
                    <h3 class="text-sm font-semibold text-gray-900 tracking-tight">Tampilan Aplikasi</h3>
                    <p class="text-[13px] text-gray-600 mt-1 leading-relaxed max-w-2xl">Pilih warna tema dan gaya antarmuka. Pratinjau langsung terlihat di halaman ini. Klik Simpan untuk menerapkan ke semua pengguna.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2 xl:gap-0">
            <fieldset class="min-w-0 xl:pr-8">
                <legend class="text-[13px] font-semibold text-gray-900 tracking-tight">Warna Tema</legend>
                <p class="text-xs text-gray-500 mt-1 mb-3 leading-relaxed">Warna aksen untuk tombol, menu aktif, dan nuansa sidebar, header, kartu, serta tabel.</p>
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
                <legend class="text-[13px] font-semibold text-gray-900 tracking-tight">Style UI</legend>
                <p class="text-xs text-gray-500 mt-1 mb-3 leading-relaxed">Mengubah bentuk permukaan, sudut, bayangan, dan tipografi kartu KPI serta grafik. Susunan halaman tetap.</p>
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
                            <span class="block text-[13px] font-semibold text-gray-900 leading-tight tracking-tight">{{ $meta['label'] }}</span>
                            <span class="block text-xs text-gray-500 leading-snug mt-1">{{ $meta['description'] }}</span>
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
