<x-layout title="Scan Paket">
    <div class="pagehead">
        <div><h1>Scan Paket</h1><p class="sub">Konfirmasi kedatangan paket retur ke gudang.</p></div>
    </div>

    <div class="scan-layout">
        <article class="card scan-card">
            <h2>Masukkan nomor resi</h2>
            <p class="sub">Gunakan nomor resi retur yang terdaftar di sistem.</p>
            <form id="scanForm" action="{{ route('scan.lookup') }}" method="POST" style="margin-top:20px">
                @csrf
                <input class="big-input" id="scanInput" name="tracking_number" value="{{ old('tracking_number', session('scan_missing')) }}" placeholder="Contoh: JX0284916732" autocomplete="off" required autofocus>
                @error('tracking_number')<p style="color:#dc2626;font-size:12px;margin-top:6px">{{ $message }}</p>@enderror
                <div class="scan-actions">
                    <button class="primary" id="scanBtn" type="submit"><x-icon name="scan" class="icon-16" />Scan / Cari Paket</button>
                    <button class="secondary" id="cameraBtn" type="button"><x-icon name="camera" class="icon-16" />Scan pakai kamera</button>
                </div>
            </form>

            <div class="camerabox" id="cameraBox" hidden>
                <video id="cameraVideo" playsinline muted autoplay></video>
                <p class="camerahint">Arahkan kamera ke barcode pada label paket — nomor resi terbaca otomatis.</p>
                <button class="secondary" id="cameraClose" type="button" style="width:100%;margin-top:10px"><x-icon name="x" class="icon-16" />Tutup kamera</button>
            </div>
            <p class="sub" id="cameraError" style="color:#dc2626;margin-top:8px" hidden></p>

            @if($found)
                <div class="scanresult" style="position:static;transform:none;opacity:1;width:100%;margin-top:18px;border-color:#a7f3d0">
                    <b>{{ $found->tracking_number }} ditemukan</b>
                    <p class="sub">{{ $found->order?->product_name ?: '—' }} · {{ $found->courier ?: '—' }}</p>
                    <p class="sub" style="margin-top:6px">Status: <strong>{{ $found->status->label() }}</strong></p>
                    <form action="{{ route('scan.confirm', $found) }}" method="POST" style="margin-top:12px">
                        @csrf
                        <button class="primary" type="submit" style="width:100%"><x-icon name="check" class="icon-16" />Konfirmasi terima paket</button>
                    </form>
                </div>
            @elseif(session('scan_missing'))
                <div class="scanresult" style="position:static;transform:none;opacity:1;width:100%;margin-top:18px;border-color:#fecaca;animation:rtx-shake .35s">
                    <b>{{ session('scan_missing') }} tidak ditemukan</b>
                    <p class="sub">Nomor ini belum ada di data retur.</p>
                    <form action="{{ route('scan.unknown') }}" method="POST" style="margin-top:12px">
                        @csrf
                        <input type="hidden" name="tracking_number" value="{{ session('scan_missing') }}">
                        <button class="secondary" type="submit" style="width:100%"><x-icon name="flag" class="icon-16" />Catat sebagai tidak dikenal</button>
                    </form>
                </div>
            @endif
        </article>

        <article class="card panel">
            <div class="panelhead"><h2>Scan hari ini</h2><span>{{ count($todayScans ?? []) }} paket</span></div>
            <div class="today-list">
                @forelse($todayScans ?? [] as $s)
                    <div class="today-item">
                        <i class="today-icon"><x-icon name="check" /></i>
                        <div>
                            <strong>{{ $s->tracking_number }}</strong>
                            <span>{{ $s->returnRecord?->order?->product_name ?: $s->result }} · {{ $s->scan_time?->format('H.i') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="sub">Belum ada paket yang di-scan hari ini.</p>
                @endforelse
            </div>
        </article>
    </div>

    {{-- Overlay animasi pemindaian --}}
    <div class="scanoverlay" id="scanOverlay">
        <div class="scrim"></div>
        <div class="scanmodal">
            <div class="scanhead"><b>Memindai Paket</b></div>
            <div class="scanner">
                <div class="viewfinder" id="viewfinder">
                    <i class="corner c1"></i><i class="corner c2"></i><i class="corner c3"></i><i class="corner c4"></i><i class="laser"></i>
                    <div class="scanstatus"><div class="scantext" id="scanText">Mencari nomor resi…</div></div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
