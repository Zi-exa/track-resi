<x-layout title="Dashboard">
    @php
        $hour = (int) now()->format('H');
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 19 ? 'Selamat sore' : 'Selamat malam'));
        $firstName = explode(' ', trim(auth()->user()->name ?? 'Admin'))[0];
        $attention = $metrics['attention'] ?? 0;
        $total = $metrics['total'] ?? 0;
        $rate = $metrics['receive_rate'] ?? 0;
        $prioritas = ($metrics['terlambat'] ?? 0) + ($metrics['perlu_diperiksa'] ?? 0);

        $toneColors = ['green' => '#10B981', 'blue' => '#38BDF8', 'amber' => '#F59E0B', 'red' => '#F43F5E', 'purple' => '#8B5CF6', 'dark' => '#64748B'];
        $distTotal = max(1, array_sum(array_column($distribution, 'count')));
        $cum = 0;

        $spark = function (array $vals, $w = 100, $h = 35, $pad = 3) {
            $n = count($vals);
            if ($n === 0) return '';
            $max = max($vals); $min = min($vals); $span = max(1, $max - $min);
            $pts = [];
            foreach ($vals as $i => $v) {
                $x = $pad + ($w - 2 * $pad) * ($n > 1 ? $i / ($n - 1) : 0.5);
                $y = $h - $pad - ($h - 2 * $pad) * (($v - $min) / $span);
                $pts[] = round($x, 1).' '.round($y, 1);
            }
            return 'M'.implode(' L', $pts);
        };
        $masukSeries = array_column($trend, 'masuk');
        $diterimaSeries = array_column($trend, 'diterima');
        $backlogSeries = array_map(fn ($m, $d) => max(0, $m - $d), $masukSeries, $diterimaSeries);
        $week7 = array_slice($trend, -7);
        $week7Total = array_sum(array_column($week7, 'diterima'));

        $actMeta = [
            'sudah_diterima' => ['Paket diterima gudang', '#10b981'],
            'belum_diterima' => ['Retur baru tercatat', '#6366f1'],
            'terlambat' => ['Paket terlambat', '#f59e0b'],
            'perlu_diperiksa' => ['Perlu diperiksa', '#ea580c'],
            'perlu_dilaporkan' => ['Perlu dilaporkan ke kurir', '#f43f5e'],
            'dalam_investigasi' => ['Investigasi kurir berjalan', '#8b5cf6'],
            'hilang' => ['Paket dinyatakan hilang', '#64748b'],
            'tidak_dikenali' => ['Resi tidak dikenali', '#64748b'],
            'selesai_tanpa_retur_fisik' => ['Retur selesai tanpa fisik', '#10b981'],
        ];
        $urgMeta = [
            'terlambat' => ['Prioritas', 's-report'],
            'perlu_dilaporkan' => ['Segera', 's-report'],
            'perlu_diperiksa' => ['Periksa', 's-check'],
            'dalam_investigasi' => ['Pantau', 's-invest'],
            'belum_diterima' => ['Cek', 's-late'],
        ];
    @endphp

    <div class="greeting reveal">
        <p>{{ now()->translatedFormat('l, d F Y') }}</p>
        <h1 class="gradient-text">{{ $greeting }}, {{ $firstName }}.</h1>
        <p>Ada {{ number_format($attention) }} paket yang membutuhkan perhatianmu hari ini.</p>
    </div>

    <div class="kpis stagger">
        <article class="card kpi">
            <div class="kpi-head"><span>Total Retur</span><span class="kpi-icon" style="background:rgba(99,102,241,.12);color:#4f46e5"><x-icon name="return-package" /></span></div>
            <div class="kpi-num count" data-target="{{ $total }}">0</div>
            <span class="trend" style="display:flex;align-items:center;gap:4px"><x-icon name="arrow-right" class="icon-12" style="transform:rotate(-45deg)" />{{ number_format($metrics['week_returns'] ?? 0) }} retur 7 hari terakhir</span>
            <svg class="spark" viewBox="0 0 100 35"><path stroke="#8b5cf6" d="{{ $spark($masukSeries) }}"/></svg>
        </article>
        <article class="card kpi">
            <div class="kpi-head"><span>Sudah Diterima</span><span class="kpi-icon" style="background:rgba(16,185,129,.12);color:#059669"><x-icon name="check-circle" /></span></div>
            <div class="kpi-num count" data-target="{{ $metrics['sudah_diterima'] ?? 0 }}">0</div>
            <span class="trend">{{ $rate }}% dari total</span>
            <svg class="spark" viewBox="0 0 100 35"><path stroke="#10b981" d="{{ $spark($diterimaSeries) }}"/></svg>
        </article>
        <article class="card kpi">
            <div class="kpi-head"><span>Dalam Pengiriman</span><span class="kpi-icon" style="background:rgba(56,189,248,.12);color:#0284c7"><x-icon name="arrow-right" /></span></div>
            <div class="kpi-num count" data-target="{{ $metrics['belum_diterima'] ?? 0 }}">0</div>
            <span class="trend" style="color:#7dd3fc">{{ number_format($metrics['today_received'] ?? 0) }} tiba hari ini</span>
            <svg class="spark" viewBox="0 0 100 35"><path stroke="#38bdf8" d="{{ $spark($diterimaSeries) }}"/></svg>
        </article>
        <article class="card kpi">
            <div class="kpi-head"><span>Perlu Penanganan</span><span class="kpi-icon" style="background:rgba(245,158,11,.13);color:#d97706"><x-icon name="alert" /></span></div>
            <div class="kpi-num count" data-target="{{ $attention }}">0</div>
            <span class="trend" style="color:#fb7185">{{ number_format($prioritas) }} prioritas tinggi</span>
            <svg class="spark" viewBox="0 0 100 35"><path stroke="#f43f5e" d="{{ $spark($backlogSeries) }}"/></svg>
        </article>
    </div>

    <div class="dash-grid">
        <article class="card panel reveal">
            <div class="panelhead"><h2>Komposisi Status</h2><span>{{ number_format($total) }} paket</span></div>
            <div class="donut-layout">
                <svg class="donut" viewBox="0 0 120 120" role="img" aria-label="Komposisi status retur">
                    <circle cx="60" cy="60" r="45" stroke="#E9EDF5" stroke-width="18"/>
                    @foreach($distribution as $i => $d)
                        @php
                            $pct = $distTotal > 0 ? ($d['count'] / $distTotal) * 100 : 0;
                            $off = 25 - $cum;
                            $cum += $pct;
                        @endphp
                        @if($pct > 0)
                        <circle class="seg" style="--dash:{{ number_format($pct, 2, '.', '') }};--offset:{{ number_format($off, 2, '.', '') }};--delay:{{ number_format(0.08 + $i * 0.1, 2) }}s"
                            cx="60" cy="60" r="45" pathLength="100" stroke="{{ $toneColors[$d['tone']] ?? '#64748B' }}"
                            stroke-width="18" stroke-dasharray="{{ number_format($pct, 2, '.', '') }} 100"
                            stroke-dashoffset="{{ number_format($off, 2, '.', '') }}" stroke-linecap="butt"/>
                        @endif
                    @endforeach
                    <text class="donut-total" x="60" y="58" text-anchor="middle">{{ number_format($total) }}</text>
                    <text class="donut-unit" x="60" y="72" text-anchor="middle">paket</text>
                </svg>
                <div class="legend">
                    @foreach($distribution as $d)
                    <div class="legend-row">
                        <span class="legend-key"><i style="background:{{ $toneColors[$d['tone']] ?? '#64748B' }}"></i>{{ $d['label'] }}</span>
                        <b>{{ number_format($d['count']) }}</b>
                    </div>
                    @endforeach
                </div>
            </div>
        </article>
        <article class="card panel reveal">
            <div class="panelhead"><h2>Paket diterima 7 hari terakhir</h2><span>{{ number_format($week7Total) }} paket</span></div>
            <div class="bars">
                @foreach($week7 as $i => $row)
                <div class="barcol">
                    <div class="bar" style="--h:{{ $row['diterima_pct'] }}%;--delay:{{ number_format(0.1 + $i * 0.1, 1) }}s" title="{{ $row['diterima'] }} paket"></div>
                    <small>{{ $row['day'] }}</small>
                </div>
                @endforeach
            </div>
        </article>
    </div>

    <div class="lower-grid">
        <article class="card panel reveal">
            <div class="panelhead"><h2>Perlu perhatian</h2><a href="{{ route('inspections.index') }}" style="font-size:10px;color:var(--muted)">Lihat semua</a></div>
            <div class="attention">
                @forelse($urgent as $r)
                    @php [$ulabel, $uclass] = $urgMeta[$r->status->value] ?? ['Cek', 's-late']; @endphp
                    <a class="attention-item" href="{{ route('returns.show', $r) }}">
                        <div class="att-main">
                            <strong>{{ $r->tracking_number }} · {{ $r->courier ?: 'Kurir' }}</strong>
                            <span>{{ $r->status->label() }} · {{ $r->region ?: '—' }}</span>
                        </div>
                        <span class="urgency {{ $uclass }}">{{ $ulabel }}</span>
                    </a>
                @empty
                    <p class="sub">Tidak ada paket yang butuh perhatian. Semua terkendali.</p>
                @endforelse
            </div>
        </article>
        <article class="card panel reveal">
            <div class="panelhead"><h2>Aktivitas terbaru</h2><span>Live</span></div>
            <div class="timeline-list">
                @forelse($latest as $r)
                    @php [$alabel, $acolor] = $actMeta[$r->status->value] ?? ['Retur tercatat', '#6366f1']; @endphp
                    <div class="activity">
                        <i class="adot" style="background:{{ $acolor }}"></i>
                        <div><strong>{{ $alabel }}</strong><p>{{ $r->tracking_number }} · {{ $r->updated_at?->diffForHumans() }}</p></div>
                    </div>
                @empty
                    <p class="sub">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </article>
    </div>
</x-layout>
