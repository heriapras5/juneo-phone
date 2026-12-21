@php
$namaToko = App\Models\Setting::getValue('nama_toko', 'Juneo Phone');
$alamat = App\Models\Setting::getValue('alamat', '');
$notaTelepon = App\Models\Setting::getValue('nota_telepon', '');
$notaRekening = App\Models\Setting::getValue('nota_rekening', '');
$logo = App\Models\Setting::getValue('logo', '');

$allHelpers = App\Models\Helper::all()->keyBy(fn($h) => strtolower($h->nama));
@endphp

<div class="nota-content" style="box-sizing: border-box; width: 100%; padding: 2mm 3mm; font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #000; line-height: 1.35; overflow-wrap: break-word;">
    <div style="margin-bottom: 6px; text-align: center;">
        <h1 style="margin: 0; font-size: 17px; line-height: 1.15; color: #000; letter-spacing: 0.5px; font-family: 'Helvetica', 'Arial', sans-serif; font-weight: 700; overflow-wrap: anywhere;">{{ $namaToko }}</h1>
        <p style="margin: 2px 0 4px; font-size: 8.5px; line-height: 1.3; color: #000; letter-spacing: 0.5px; font-family: 'Helvetica', 'Arial', sans-serif; font-weight: 700;">Service HP | Android &amp; iPhone</p>
        @if($alamat)
        <p style="color: #000; font-size: 8.5px; line-height: 1.3; margin: 2px 0;">{{ $alamat }}</p>
        @endif
        @if($notaTelepon)
        <p style="color: #000; font-size: 8.5px; line-height: 1.3; margin: 2px 0;">No WA: {{ $notaTelepon }}</p>
        @endif
        @if($notaRekening)
        <p style="color: #000; font-size: 8.5px; line-height: 1.3; margin: 2px 0;">{{ $notaRekening }}</p>
        @endif
        <hr style="border: none; border-top: 1px solid #000; margin: 5px auto; width: 100%;">
        <p style="font-size: 12px; line-height: 1.2; font-weight: bold; color: #000; letter-spacing: 0.5px; margin: 4px 0 2px;">NOTA SERVICE</p>
        <p style="font-size: 10px; line-height: 1.2; color: #000; font-weight: bold; margin: 1px 0;">#{{ $service->service_number }}</p>
    </div>

    <table style="width: 100%; margin: 5px 0; border-collapse: collapse; table-layout: fixed; font-size: 10px;">
        <tr>
            <td style="width: 58px; font-weight: bold; color: #000; padding: 2px 2px; vertical-align: top;">Tgl</td>
            <td style="width: 10px; padding: 2px 2px; vertical-align: top;">:</td>
            <td style="padding: 2px 2px; vertical-align: top;">{{ $service->tanggal_selesai ? $service->tanggal_selesai->format('d/m/Y') : now()->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; color: #000; padding: 2px 2px; vertical-align: top;">Pelanggan</td>
            <td style="padding: 2px 2px; vertical-align: top;">:</td>
            <td style="padding: 2px 2px; vertical-align: top;">{{ $service->customer->nama ?? '' }}</td>
        </tr>
        <tr>
            <td style="font-weight: bold; color: #000; padding: 2px 2px; vertical-align: top;">No. HP</td>
            <td style="padding: 2px 2px; vertical-align: top;">:</td>
            <td style="padding: 2px 2px; vertical-align: top;">{{ $service->customer->no_hp ?? '' }}</td>
        </tr>
        @if($service->customer?->alamat)
        <tr>
            <td style="font-weight: bold; color: #000; padding: 2px 2px; vertical-align: top;">Alamat</td>
            <td style="padding: 2px 2px; vertical-align: top;">:</td>
            <td style="padding: 2px 2px; vertical-align: top;">{{ $service->customer->alamat }}</td>
        </tr>
        @endif
        @if($service->keterangan)
        <tr>
            <td style="font-weight: bold; color: #000; padding: 2px 2px; vertical-align: top;">Ket.</td>
            <td style="padding: 2px 2px; vertical-align: top;">:</td>
            <td style="padding: 2px 2px; vertical-align: top;">{{ $service->keterangan }}</td>
        </tr>
        @endif
    </table>

    @php
        $displayItems = $service->serviceItems ?? collect();
        if ($displayItems->isEmpty()) {
            $fallbackKerusakan = $service->kerusakan;
            if (is_string($fallbackKerusakan)) {
                $decoded = json_decode($fallbackKerusakan, true);
                if (is_array($decoded)) {
                    $parts = array_map(fn($k) => is_array($k) ? ($k['nama'] ?? '') : $k, $decoded);
                    $fallbackKerusakan = implode(', ', array_filter($parts));
                }
            }
            $displayItems = collect([(object)[
                'type_hp' => $service->type_hp,
                'kerusakan' => $fallbackKerusakan,
                'jasa' => $service->jasa,
            ]]);
        }
    @endphp

    <table style="width: 100%; border-collapse: collapse; margin: 5px 0; table-layout: fixed; font-size: 10px;">
        <thead>
            <tr>
                <th style="background: #eee; color: #000; padding: 4px 3px; font-size: 9px; text-align: center; width: 20px;">No</th>
                <th style="background: #eee; color: #000; padding: 4px 3px; font-size: 9px; text-align: left;">Keterangan</th>
                <th style="background: #eee; color: #000; padding: 4px 3px; font-size: 9px; text-align: right; width: 76px;">Jasa</th>
            </tr>
        </thead>
        <tbody>
            @php $itemNo = 1; $prevTypeHp = ''; @endphp
            @foreach($displayItems as $item)
            <tr>
                <td style="text-align: center; padding: 3px 3px; border-bottom: 1px solid #ddd; vertical-align: top;">{{ $itemNo++ }}</td>
                <td style="padding: 3px 3px; border-bottom: 1px solid #ddd; vertical-align: top;">
                    @if($item->type_hp !== $prevTypeHp)
                    <span style="font-size: 10px; font-weight: bold; color: #000; display: block; line-height: 1.3;">{{ $item->type_hp }}</span>
                    @endif
                    <span style="font-size: 8.5px; color: #333; display: block; margin-top: 1px; line-height: 1.3;">
                        @php
                            $krArr = is_array($item->kerusakan) ? $item->kerusakan : [];
                            $krParts = [];
                            foreach ($krArr as $kr) {
                                $krNama = is_array($kr) ? ($kr['nama'] ?? '') : $kr;
                                $krParts[] = $krNama;
                            }
                        @endphp
                        {{ !empty($krParts) ? implode(', ', $krParts) : (is_string($item->kerusakan) ? $item->kerusakan : '-') }}
                    </span>
                </td>
                <td style="text-align: right; padding: 3px 3px; border-bottom: 1px solid #ddd; vertical-align: top; white-space: nowrap;">Rp {{ number_format($item->jasa ?? 0, 0, ',', '.') }}</td>
            </tr>
            @php $prevTypeHp = $item->type_hp; @endphp
            @endforeach
        </tbody>
    </table>

    <div style="margin: 5px 0 0; padding-top: 4px; border-top: 1px solid #000; text-align: right;">
        <div style="font-size: 13px; line-height: 1.2; font-weight: bold; color: #000; margin-top: 2px;">
            Total: Rp {{ number_format($service->jasa, 0, ',', '.') }}
        </div>
    </div>
</div>
