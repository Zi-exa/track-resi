<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\ReturnDeadline;
use App\Models\ReturnRecord;
use App\Services\ReturnMonitoringService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReturnDeadlineMatchingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([
            'Default' => 10,
            'Jawa' => 7,
            'Sumatera' => 10,
            'Kalimantan' => 12,
            'Sulawesi' => 12,
            'Bali / Nusa Tenggara' => 12,
            'Papua / Maluku' => 14,
        ] as $region => $days) {
            ReturnDeadline::query()->create(['region' => $region, 'maximum_days' => $days]);
        }
    }

    public function test_it_matches_real_province_names_to_their_deadline_group(): void
    {
        $monitoring = app(ReturnMonitoringService::class);

        $expectations = [
            'Jawa Barat / Bandung' => 7,
            'DI Yogyakarta / Yogyakarta' => 7,
            'Banten / Tangerang' => 7,
            'DKI Jakarta / Jakarta Timur' => 7,
            'Sumatera Utara / Medan' => 10,
            'Aceh / Banda Aceh' => 10,
            'Lampung / Bandar Lampung' => 10,
            'Kalimantan Timur / Samarinda' => 12,
            'Sulawesi Selatan / Makassar' => 12,
            'Bali / Denpasar' => 12,
            'Nusa Tenggara Barat / Mataram' => 12,
            'Papua / Jayapura' => 14,
            'Maluku / Ambon' => 14,
            'Luar Negeri / Singapura' => 10,
        ];

        foreach ($expectations as $region => $days) {
            $this->assertSame(
                $days,
                $monitoring->deadlineFor($this->makeReturn($region)),
                "Wilayah {$region} seharusnya {$days} hari",
            );
        }
    }

    private function makeReturn(string $region): ReturnRecord
    {
        $order = Order::query()->create([
            'order_number' => uniqid('579', false),
            'product_name' => 'Celana Cargo',
            'variation' => 'L Hitam',
            'quantity' => 1,
        ]);

        return $order->returns()->create([
            'tracking_number' => uniqid('JY', false),
            'return_source' => 'gagal_kirim',
            'requires_physical_return' => true,
            'courier' => 'J&T Express',
            'return_date' => now(),
            'region' => $region,
            'status' => 'belum_diterima',
        ]);
    }
}
