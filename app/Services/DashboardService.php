<?php

namespace App\Services;

use App\Models\BiayaHarian;
use App\Models\Service;
use App\Support\Tanggal;
use Carbon\Carbon;

class DashboardService
{
    public function getChartData(string $period, Carbon $fromDate, Carbon $toDate): array
    {
        $services = Service::where('status', '!=', 'batal')
            ->whereDate('tanggal', '>=', $fromDate)
            ->whereDate('tanggal', '<=', $toDate)
            ->get();

        $biayaRows = BiayaHarian::whereDate('tanggal', '>=', $fromDate)
            ->whereDate('tanggal', '<=', $toDate)
            ->get();

        $groupKey = match ($period) {
            'daily' => fn($d) => $d->format('Y-m-d'),
            'weekly' => fn($d) => $d->format('o-\WW'),
            'yearly' => fn($d) => $d->format('Y'),
            default => fn($d) => $d->format('Y-m'),
        };

        $grouped = [];
        $current = $fromDate->copy()->startOfDay();

        while ($current->lte($toDate)) {
            $label = $groupKey($current);
            if (!isset($grouped[$label])) {
                $grouped[$label] = ['omzet' => 0, 'pengeluaran' => 0, 'keuntungan' => 0, 'kebutuhan_pribadi' => 0, 'count' => 0];
            }
            $current->addDay();
        }

        foreach ($services as $s) {
            $label = $groupKey($s->tanggal);
            $grouped[$label]['omzet'] += (float) $s->jasa;
            $grouped[$label]['pengeluaran'] += (float) $s->pengeluaran;
            $grouped[$label]['keuntungan'] += (float) $s->keuntungan;
            $grouped[$label]['count']++;
        }

        foreach ($biayaRows as $b) {
            $label = $groupKey(Carbon::parse($b->tanggal));
            $grouped[$label]['kebutuhan_pribadi'] += (float) $b->jumlah;
        }

        $grouped = collect($grouped);
        $profit = $grouped->map(fn($g) => $g['keuntungan'] - $g['kebutuhan_pribadi'])->values();

        $rawLabels = $grouped->keys();
        $labels = $rawLabels->map(function ($label) use ($period) {
            if ($period === 'yearly') {
                return $label;
            }
            $parsed = match ($period) {
                'weekly' => Carbon::parse($label . '-1')->startOfWeek(),
                default => Carbon::parse($label),
            };
            return match ($period) {
                'daily' => Tanggal::format($parsed, 'd M'),
                'weekly' => Tanggal::format($parsed, 'd M') . '-' . Tanggal::format($parsed->copy()->endOfWeek(), 'd M'),
                default => Tanggal::format($parsed, 'M Y'),
            };
        });

        // Selalu kirim array berurutan (values) agar JSON berupa array,
        // bukan object berkunci tanggal — Chart.js butuh array.
        return [
            'labels' => $labels->values(),
            'omzet' => $grouped->pluck('omzet')->map(fn($v) => (float) $v)->values(),
            'pengeluaran' => $grouped->pluck('pengeluaran')->map(fn($v) => (float) $v)->values(),
            'kebutuhan_pribadi' => $grouped->pluck('kebutuhan_pribadi')->map(fn($v) => (float) $v)->values(),
            'profit' => $profit->values(),
            'counts' => $grouped->pluck('count')->values(),
        ];
    }

    public function getPeriodTotals(Carbon $fromDate, Carbon $toDate): object
    {
        $serviceQuery = Service::whereDate('tanggal', '>=', $fromDate)->whereDate('tanggal', '<=', $toDate)->where('status', '!=', 'batal');

        $biayaTotal = BiayaHarian::whereDate('tanggal', '>=', $fromDate)
            ->whereDate('tanggal', '<=', $toDate)
            ->sum('jumlah');

        $bankJago = BiayaHarian::whereDate('tanggal', '>=', $fromDate)->whereDate('tanggal', '<=', $toDate)->where('kategori', 'bank_jago')->sum('jumlah');
        $lainnya = (int) BiayaHarian::whereDate('tanggal', '>=', $fromDate)->whereDate('tanggal', '<=', $toDate)->where('kategori', 'lainnya')->sum('jumlah');

        $fees = [];

        $feeEdi = (int) BiayaHarian::whereDate('tanggal', '>=', $fromDate)->whereDate('tanggal', '<=', $toDate)->where('kategori', 'fee_edi')->sum('jumlah');
        if ($feeEdi > 0) {
            // Ambil baris terakhir pada periode terpilih, tanpa menyaring keterangan,
            // supaya catatan lama tidak terbawa saat catatan terbaru kosong.
            $feeEdiRow = BiayaHarian::whereDate('tanggal', '>=', $fromDate)->whereDate('tanggal', '<=', $toDate)
                ->where('kategori', 'fee_edi')
                ->orderByDesc('tanggal')->orderByDesc('id')->first();
            $fees[] = (object) [
                'nama' => 'Edi', 'kategori' => 'fee_edi', 'total' => $feeEdi,
                'label' => ($feeEdiRow && $feeEdiRow->nama) ? $feeEdiRow->nama : 'Fee Edi',
                'keterangan' => $feeEdiRow?->keterangan,
                'warna' => 'bg-blue-100 text-blue-700 border-blue-200',
            ];
        }

        $feeNur = (int) BiayaHarian::whereDate('tanggal', '>=', $fromDate)->whereDate('tanggal', '<=', $toDate)->where('kategori', 'fee_nur')->sum('jumlah');
        if ($feeNur > 0) {
            $feeNurRow = BiayaHarian::whereDate('tanggal', '>=', $fromDate)->whereDate('tanggal', '<=', $toDate)
                ->where('kategori', 'fee_nur')
                ->orderByDesc('tanggal')->orderByDesc('id')->first();
            $fees[] = (object) [
                'nama' => 'Nur', 'kategori' => 'fee_nur', 'total' => $feeNur,
                'label' => ($feeNurRow && $feeNurRow->nama) ? $feeNurRow->nama : 'Fee Nur',
                'keterangan' => $feeNurRow?->keterangan,
                'warna' => 'bg-purple-100 text-purple-700 border-purple-200',
            ];
        }

        $tambahanRows = BiayaHarian::whereDate('tanggal', '>=', $fromDate)->whereDate('tanggal', '<=', $toDate)
            ->where('kategori', 'fee_tambahan')->orderBy('tanggal')->orderBy('id')->get();
        foreach ($tambahanRows as $row) {
            $total = (int) $row->jumlah;
            if ($total <= 0) {
                continue;
            }
            $fees[] = (object) [
                'nama' => $row->nama,
                'kategori' => 'fee_tambahan',
                'total' => $total,
                'label' => $row->nama,
                'keterangan' => $row->keterangan,
                'warna' => 'bg-amber-100 text-amber-700 border-amber-200',
            ];
        }

        $omzet = $serviceQuery->sum('jasa');
        $pengeluaran = $serviceQuery->sum('pengeluaran');
        $keuntungan = $omzet - $pengeluaran;
        $kebutuhanPribadi = $biayaTotal;
        $profit = $keuntungan - $kebutuhanPribadi;

        return (object) [
            'services' => $serviceQuery->count(),
            'omzet' => $omzet,
            'pengeluaran' => $pengeluaran,
            'keuntungan' => $keuntungan,
            'kebutuhan_pribadi' => $kebutuhanPribadi,
            'profit' => $profit,
            'bank_jago' => $bankJago,
            'lainnya' => $lainnya,
            'fees' => $fees,
        ];
    }

    public function getStatusBreakdown(Carbon $fromDate, Carbon $toDate, ?object $periodTotals = null): array
    {
        $rows = Service::whereDate('tanggal', '>=', $fromDate)
            ->whereDate('tanggal', '<=', $toDate)
            ->selectRaw('status, COUNT(*) as total, SUM(jasa) as omzet, SUM(pengeluaran) as pengeluaran')
            ->groupBy('status')
            ->get();

        $breakdown = [];
        $services = [];

        foreach (array_keys(Service::statusLabels()) as $status) {
            $breakdown[$status] = ['count' => 0, 'profit' => 0];
            $services[$status] = ['count' => 0, 'omzet' => 0.0, 'gross' => 0.0];
        }

        foreach ($rows as $row) {
            $status = $row->status;

            if (!isset($breakdown[$status])) {
                $breakdown[$status] = ['count' => 0, 'profit' => 0];
                $services[$status] = ['count' => 0, 'omzet' => 0.0, 'gross' => 0.0];
            }

            $count = (int) $row->total;
            $breakdown[$status]['count'] = $count;

            if ($status === Service::STATUS_BATAL) {
                continue;
            }

            $omzet = (float) $row->omzet;
            $pengeluaran = (float) $row->pengeluaran;

            $services[$status] = [
                'count' => $count,
                'omzet' => $omzet,
                'gross' => $omzet - $pengeluaran,
            ];
        }

        $totalGross = 0.0;
        $totalOmzet = 0.0;
        $totalCount = 0;

        foreach ($services as $service) {
            $totalGross += $service['gross'];
            $totalOmzet += $service['omzet'];
            $totalCount += $service['count'];
        }

        // Tanpa service sama sekali, profit status dibiarkan 0 agar pengeluaran /
        // kebutuhan pribadi tidak muncul pada kartu Sudah Diambil / Belum Diambil.
        if ($totalCount <= 0) {
            return $breakdown;
        }

        if (!$periodTotals) {
            $periodTotals = $this->getPeriodTotals($fromDate, $toDate);
        }

        // Profit periode (patokan: kartu Profit) dibagi ke tiap status sesuai
        // kontribusi service-nya, sehingga jumlah status = Profit periode.
        $totalProfit = (int) round((float) $periodTotals->profit);
        $weightKey = $totalGross > 0 ? 'gross' : ($totalOmzet > 0 ? 'omzet' : 'count');

        $allocatable = [];

        foreach ($services as $status => $service) {
            if ($status === Service::STATUS_BATAL || $service['count'] <= 0) {
                continue;
            }

            $weight = (float) $service[$weightKey];

            if ($weight === 0.0) {
                continue;
            }

            $allocatable[$status] = $weight;
        }

        $weightTotal = array_sum($allocatable);

        if ($weightTotal <= 0.0) {
            return $breakdown;
        }

        $remaining = $totalProfit;
        $lastStatus = array_key_last($allocatable);

        foreach ($allocatable as $status => $weight) {
            $profit = $status === $lastStatus
                ? $remaining
                : (int) round($totalProfit * ($weight / $weightTotal));

            $breakdown[$status]['profit'] = $profit;
            $remaining -= $profit;
        }

        return $breakdown;
    }

    public function formatPeriodSummaryLabel(Carbon $fromDate, Carbon $toDate, string $period, bool $hasCustomRange): string
    {
        if ($hasCustomRange) {
            if ($fromDate->isSameDay($toDate)) {
                return '(' . Tanggal::format($fromDate, 'd M Y') . ')';
            }

            return '(' . Tanggal::format($fromDate, 'd M Y') . ' s.d. ' . Tanggal::format($toDate, 'd M Y') . ')';
        }

        $weeklyStart = Tanggal::format($fromDate, $fromDate->month === $toDate->month ? 'd' : 'd M');

        return match ($period) {
            'daily' => 'Harian (' . Tanggal::format($fromDate, 'd M Y') . ')',
            'weekly' => 'Mingguan (' . $weeklyStart . ' s.d. ' . Tanggal::format($toDate, 'd M Y') . ')',
            'monthly' => 'Bulanan (' . Tanggal::format($fromDate, 'F Y') . ')',
            'yearly' => 'Tahunan (' . $fromDate->format('Y') . ')',
            default => '(' . Tanggal::format($fromDate, 'd M Y') . ' s.d. ' . Tanggal::format($toDate, 'd M Y') . ')',
        };
    }

    public function getPickupSummary(Carbon $fromDate, Carbon $toDate, ?array $statusBreakdown = null): object
    {
        if ($statusBreakdown === null) {
            $statusBreakdown = $this->getStatusBreakdown($fromDate, $toDate);
        }

        $takenCount = (int) ($statusBreakdown[Service::STATUS_DIAMBIL]['count'] ?? 0);
        $takenProfit = (int) ($statusBreakdown[Service::STATUS_DIAMBIL]['profit'] ?? 0);
        $pendingCount = 0;
        $pendingProfit = 0;

        foreach ([Service::STATUS_MENUNGGU, Service::STATUS_DIKERJAKAN, Service::STATUS_SELESAI] as $status) {
            $pendingCount += (int) ($statusBreakdown[$status]['count'] ?? 0);
            $pendingProfit += (int) ($statusBreakdown[$status]['profit'] ?? 0);
        }

        // Kartu Sudah/Belum Diambil menjumlahkan profit per status yang sudah
        // memuat pembagian Profit periode. Tanpa service, semuanya tetap 0.
        return (object) [
            'taken_count' => $takenCount,
            'taken_profit' => $takenProfit,
            'pending_count' => $pendingCount,
            'pending_profit' => $pendingProfit,
            'total_profit' => $takenProfit + $pendingProfit,
        ];
    }

    public function getPreviousPeriodTotals(Carbon $fromDate, Carbon $toDate): object
    {
        $duration = $fromDate->diffInDays($toDate) + 1;

        $prevEnd = $fromDate->copy()->subDay()->endOfDay();
        $prevStart = $prevEnd->copy()->subDays($duration - 1)->startOfDay();

        $serviceQuery = Service::whereDate('tanggal', '>=', $prevStart)->whereDate('tanggal', '<=', $prevEnd)->where('status', '!=', 'batal');

        $omzet = $serviceQuery->sum('jasa');
        $pengeluaran = $serviceQuery->sum('pengeluaran');
        $keuntungan = $omzet - $pengeluaran;

        $kebutuhanPribadi = BiayaHarian::whereDate('tanggal', '>=', $prevStart)->whereDate('tanggal', '<=', $prevEnd)->sum('jumlah');

        $bankJago = BiayaHarian::whereDate('tanggal', '>=', $prevStart)->whereDate('tanggal', '<=', $prevEnd)->where('kategori', 'bank_jago')->sum('jumlah');
        $lainnya = (int) BiayaHarian::whereDate('tanggal', '>=', $prevStart)->whereDate('tanggal', '<=', $prevEnd)->where('kategori', 'lainnya')->sum('jumlah');

        $profit = $keuntungan - $kebutuhanPribadi;

        return (object) [
            'services' => $serviceQuery->count(),
            'omzet' => $omzet,
            'pengeluaran' => $pengeluaran,
            'keuntungan' => $keuntungan,
            'kebutuhan_pribadi' => $kebutuhanPribadi,
            'profit' => $profit,
            'bank_jago' => $bankJago,
            'lainnya' => $lainnya,
        ];
    }

    public function deriveDateRange(?string $period, ?string $from, ?string $to): array
    {
        if ($from && $to) {
            return [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay(),
            ];
        }

        $now = now();
        $fromDate = match ($period) {
            'daily' => $now->copy()->startOfDay(),
            'weekly' => $now->copy()->startOfWeek(),
            'yearly' => $now->copy()->startOfYear(),
            default => $now->copy()->startOfMonth(),
        };
        $toDate = match ($period) {
            'daily' => $now->copy()->endOfDay(),
            'weekly' => $now->copy()->endOfWeek(),
            'yearly' => $now->copy()->endOfYear(),
            default => $now->copy()->endOfMonth(),
        };

        return [$fromDate, $toDate];
    }
}
