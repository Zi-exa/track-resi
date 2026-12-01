<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\ReturnDeadline;
use App\Models\ReturnRecord;
use Illuminate\Support\Collection;

class ReturnMonitoringService
{
    private ?Collection $deadlines = null;

    public function __construct(private readonly ReturnStatusService $statusService) {}

    public function recomputeAll(): void
    {
        $stagnantDays = (int) AppSetting::valueFor('stagnant_days', 3);
        $lateDays = (int) AppSetting::valueFor('late_days', 2);
        $reportDays = (int) AppSetting::valueFor('report_days', 7);

        ReturnRecord::query()
            ->where('requires_physical_return', true)
            ->get()
            ->each(function (ReturnRecord $return) use ($stagnantDays, $lateDays, $reportDays): void {
                $this->statusService->recompute(
                    $return,
                    $this->deadlineFor($return),
                    $stagnantDays,
                    $lateDays,
                    $reportDays,
                );
            });
    }

    public function deadlineFor(ReturnRecord $return): int
    {
        $deadlines = $this->deadlines();
        $defaultDays = (int) ($deadlines['Default'] ?? 10);

        if (! $return->region) {
            return $defaultDays;
        }

        // Wilayah retur berbentuk "{Provinsi} / {Kota}" dari parser impor.
        $province = strtolower(trim(explode('/', $return->region)[0]));

        // Provinsi yang namanya tidak memuat nama grup pulaunya dipetakan
        // eksplisit, mis. "Bali / Denpasar" tidak pernah mengandung string
        // kunci "Bali / Nusa Tenggara" dan "DI Yogyakarta" tidak mengandung
        // kata "Jawa".
        $group = self::PROVINCE_GROUPS[$province] ?? null;
        if ($group !== null && isset($deadlines[$group])) {
            return (int) $deadlines[$group];
        }

        // Selain itu cocokkan token per token, kunci terpanjang lebih dulu
        // agar "Nusa Tenggara" menang atas kecocokan yang lebih umum.
        $candidates = $deadlines
            ->except('Default')
            ->sortByDesc(fn ($days, $region) => strlen((string) $region));

        foreach ($candidates as $region => $days) {
            foreach (explode('/', (string) $region) as $token) {
                $token = strtolower(trim($token));
                if ($token !== '' && str_contains($province, $token)) {
                    return (int) $days;
                }
            }
        }

        return $defaultDays;
    }

    /** Provinsi (huruf kecil) => nama grup batas waktu bawaan. */
    private const PROVINCE_GROUPS = [
        'banten' => 'Jawa',
        'dki jakarta' => 'Jawa',
        'di yogyakarta' => 'Jawa',
        'daerah istimewa yogyakarta' => 'Jawa',
        'aceh' => 'Sumatera',
        'riau' => 'Sumatera',
        'kepulauan riau' => 'Sumatera',
        'jambi' => 'Sumatera',
        'bengkulu' => 'Sumatera',
        'lampung' => 'Sumatera',
        'kepulauan bangka belitung' => 'Sumatera',
        'bangka belitung' => 'Sumatera',
    ];

    /** @return Collection<string, int> */
    private function deadlines(): Collection
    {
        return $this->deadlines ??= ReturnDeadline::query()->pluck('maximum_days', 'region');
    }
}
