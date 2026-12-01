<x-layout title="Data Retur">
    @php
        $pillClass = [
            'sudah_diterima' => 's-done',
            'selesai_tanpa_retur_fisik' => 's-done',
            'belum_diterima' => 's-ship',
            'terlambat' => 's-late',
            'perlu_diperiksa' => 's-check',
            'perlu_dilaporkan' => 's-report',
            'dalam_investigasi' => 's-invest',
            'hilang' => 's-lost',
            'tidak_dikenali' => 's-lost',
        ];
        $activeStatus = request('status', 'all');
        $attentionKeys = 'terlambat,perlu_diperiksa,perlu_dilaporkan,dalam_investigasi,hilang';
        $chip = fn ($key) => route('returns.index', array_merge(request()->except(['status', 'page']), $key === 'all' ? [] : ['status' => $key]));
    @endphp

    <div class="pagehead">
        <div><h1>Data Retur</h1><p class="sub">Pantau, periksa, dan tindak lanjuti setiap paket.</p></div>
        <a class="secondary" href="{{ route('reports.csv') }}" style="text-decoration:none"><x-icon name="download" class="icon-16" />Ekspor CSV</a>
    </div>

    <div class="toolbar">
        <form class="search" method="GET" action="{{ route('returns.index') }}" role="search">
            @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
            <x-icon name="search" class="icon-16" />
            <input id="returnSearch" name="search" value="{{ request('search') }}" placeholder="Cari resi, produk, atau kota" aria-label="Cari data retur" autocomplete="off">
        </form>
        <div class="chips filtermenu" id="returnsChips">
            <button type="button" class="chip filterbtn {{ $activeStatus !== 'all' ? 'has-filter' : '' }}" aria-haspopup="true" aria-expanded="false" title="Filter status"><x-icon name="filter" class="icon-18" /></button>
            <div class="filterpanel" role="menu">
                <a class="filteropt {{ $activeStatus === 'all' ? 'active' : '' }}" href="{{ $chip('all') }}"><x-icon name="grid" class="icon-18" />Semua@if($activeStatus === 'all')<x-icon name="check" class="icon-16 filtercheck" />@endif</a>
                <a class="filteropt {{ $activeStatus === 'sudah_diterima' ? 'active' : '' }}" href="{{ $chip('sudah_diterima') }}"><x-icon name="check-circle" class="icon-18" />Diterima@if($activeStatus === 'sudah_diterima')<x-icon name="check" class="icon-16 filtercheck" />@endif</a>
                <a class="filteropt {{ $activeStatus === 'belum_diterima' ? 'active' : '' }}" href="{{ $chip('belum_diterima') }}"><x-icon name="box" class="icon-18" />Dikirim@if($activeStatus === 'belum_diterima')<x-icon name="check" class="icon-16 filtercheck" />@endif</a>
                <a class="filteropt {{ $activeStatus === $attentionKeys ? 'active' : '' }}" href="{{ $chip($attentionKeys) }}"><x-icon name="alert" class="icon-18" />Perlu aksi@if($activeStatus === $attentionKeys)<x-icon name="check" class="icon-16 filtercheck" />@endif</a>
            </div>
        </div>
    </div>

    <div class="card tablewrap">
        <div class="tablehead"><span>Resi</span><span>Produk</span><span>Kurir</span><span>Kota</span><span>Tgl. Retur</span><span>Status</span><span></span></div>
        <div id="rows">
            @forelse($returns as $r)
                @php
                    $rowData = [
                        'id' => $r->id,
                        'resi' => $r->tracking_number,
                        'product' => $r->order?->product_name ?: '—',
                        'sku' => $r->order?->order_number ?: '—',
                        'courier' => $r->courier ?: '—',
                        'region' => $r->region ?: '—',
                        'status' => $r->status->value,
                        'statusLabel' => $r->status->label(),
                        'pill' => $pillClass[$r->status->value] ?? 's-lost',
                        'returnDate' => $r->return_date?->translatedFormat('d M Y') ?: '—',
                        'receivedAt' => $r->received_at?->translatedFormat('d M Y, H:i'),
                        'reportedAt' => $r->reported_at?->translatedFormat('d M Y, H:i'),
                        'canReceive' => !$r->received_at && !$r->lost_confirmed_at,
                        'showUrl' => route('returns.show', $r),
                        'actionUrl' => route('returns.manual-action', $r),
                    ];
                @endphp
                <div class="trow" data-row='@json($rowData)'>
                    <button class="resi" type="button" data-copy="{{ $r->tracking_number }}" title="Salin resi">{{ $r->tracking_number }}</button>
                    <div class="product"><strong title="{{ $r->order?->product_name }}">{{ Str::words($r->order?->product_name ?: '—', 6) }}</strong><span>{{ $r->order?->order_number ?: '' }}</span></div>
                    <span class="courier">{{ $r->courier ?: '—' }}</span>
                    <span class="cell">{{ $r->region ?: '—' }}</span>
                    <span class="cell">{{ $r->return_date?->translatedFormat('d M') ?: '—' }}</span>
                    <span>
                        <span class="statuspill {{ $pillClass[$r->status->value] ?? 's-lost' }}">{{ $r->status->label() }}</span>
                        @if(!in_array($r->courier_refund_status, [\App\Enums\CourierRefundStatus::PENDING, \App\Enums\CourierRefundStatus::NOT_APPLICABLE], true))
                            <small style="display:block;margin-top:4px">Dana: {{ $r->courier_refund_status->label() }}</small>
                        @endif
                    </span>
                    <button class="detailbtn" type="button" data-detail>Detail</button>
                </div>
            @empty
                <div style="padding:44px 20px;text-align:center">
                    <p style="font-weight:700;margin:0 0 6px">Tidak ada data retur</p>
                    <p class="sub">Coba ubah kata kunci atau filter status.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div id="returnsPager" @if($returns->hasPages()) style="margin-top:16px" @endif>{{ $returns->links() }}</div>

    {{-- Drawer detail --}}
    <div class="drawerwrap" id="drawerWrap" aria-hidden="true">
        <div class="scrim" id="drawerScrim"></div>
        <aside class="drawer" role="dialog" aria-modal="true" aria-labelledby="drawerTitle">
            <div class="drawerhead">
                <b id="drawerResi">—</b>
                <button class="close" id="drawerClose" type="button" aria-label="Tutup detail"><x-icon name="x" class="icon-18" /></button>
            </div>
            <div class="drawerbody">
                <div class="pkghead">
                    <div>
                        <span class="statuspill s-ship" id="drawerStatus">—</span>
                        <h2 id="drawerTitle">—</h2>
                        <p class="sub" id="drawerMeta">—</p>
                    </div>
                    <span class="brandmark"><x-icon name="box" /></span>
                </div>
                <ol class="timeline" id="drawerTimeline"></ol>
                <div class="draweractions">
                    <form id="drawerReceiveForm" method="POST" style="display:grid">
                        @csrf
                        <input type="hidden" name="action" value="received">
                        <button class="primary" type="submit" onclick="return confirm('Tandai paket ini sudah diterima di gudang?')"><x-icon name="check" class="icon-16" />Tandai diterima</button>
                    </form>
                    <a class="secondary" id="drawerShowLink" href="#" style="text-decoration:none"><x-icon name="eye" class="icon-16" />Buka detail lengkap</a>
                </div>
            </div>
        </aside>
    </div>
</x-layout>
