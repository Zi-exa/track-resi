<x-layout title="Import Data">
    <div class="pagehead">
        <div><h1>Import Data</h1><p class="sub">Tambahkan data retur dari lembar kerja TikTok Shop.</p></div>
    </div>

    <div class="scan-layout import-layout">
        <div class="card import-main">
            <form id="importForm" action="{{ route('imports.preview') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="dropzone" id="dropzone">
                    <div>
                        <div class="dropicon"><x-icon name="file-up" /></div>
                        <h3>Tarik file ke sini atau klik untuk pilih</h3>
                        <p>Bisa 2 file sekaligus (Jalur A + Jalur B) · Format .xlsx / .csv · Maks 10 MB per file</p>
                        <input type="file" id="fileInput" name="files[]" accept=".xlsx,.csv" multiple class="hidden">
                        <span class="secondary" id="fileBtn" style="margin-top:18px;display:inline-flex">Pilih file</span>
                        <p class="sub" id="fileName" style="margin-top:10px"></p>
                    </div>
                </div>
                @error('file')<p style="color:#dc2626;font-size:12px;margin-top:8px">{{ $message }}</p>@enderror
                @error('files')<p style="color:#dc2626;font-size:12px;margin-top:8px">{{ $message }}</p>@enderror
                @error('files.*')<p style="color:#dc2626;font-size:12px;margin-top:8px">{{ $message }}</p>@enderror
                <button class="primary wide import-preview-btn" type="submit" style="margin-top:14px">Tampilkan preview <x-icon name="arrow-right" class="icon-16" /></button>
            </form>
            <div class="card progresspanel" id="progressPanel">
                <b id="progressText">Menyiapkan file…</b>
                <div class="progressbar"><div class="progressfill" id="progressFill"></div></div>
                <div class="progressmeta"><span id="progressFile">—</span><span id="progressPct">0%</span></div>
            </div>
        </div>

        <article class="card panel">
            <div class="panelhead"><h2>Sebelum import</h2><span>Checklist</span></div>
            <div class="timeline-list">
                <div class="activity"><i class="adot" style="background:#6e675c"></i><div><strong>Upload langsung</strong><p>Pilih 1 file atau 2 file A+B sekaligus, deteksi jalur otomatis.</p></div></div>
                <div class="activity"><i class="adot" style="background:#6e675c"></i><div><strong>Periksa preview</strong><p>ID panjang &amp; tanggal DD/MM/YYYY dinormalisasi otomatis.</p></div></div>
                <div class="activity"><i class="adot" style="background:#6e675c"></i><div><strong>Konfirmasi simpan</strong><p>Resi duplikat dilewati otomatis.</p></div></div>
            </div>
            <p class="sub" style="margin-top:16px;font-size:12px">Jalur A = menu <strong>Pesanan Dibatalkan</strong> · Jalur B = menu <strong>Barang/Dana Dikembalikan</strong> di Seller Center.</p>
        </article>
    </div>

    <article class="card preview" style="margin-top:20px">
        <div class="panelhead"><h2>Riwayat import</h2><span>10 terakhir</span></div>
        <table>
            <thead><tr><th>File</th><th>Jalur</th><th>Total</th><th>Berhasil</th><th>Dilewati</th><th>Waktu</th></tr></thead>
            <tbody>
                @forelse($imports as $import)
                    <tr>
                        <td title="{{ $import->filename }}">{{ \Illuminate\Support\Str::limit($import->filename, 32) }}<br><span class="sub">{{ $import->user?->name }}</span></td>
                        <td>@if($import->source === 'gagal_kirim') Gagal Kirim @elseif($import->source === 'refund') Refund @elseif($import->source === 'mixed') Campuran A+B @else {{ ucfirst($import->source) }} @endif</td>
                        <td>{{ $import->total_rows }}</td>
                        <td>{{ $import->success_rows }}</td>
                        <td>{{ $import->failed_rows }}</td>
                        <td>{{ $import->imported_at?->translatedFormat('d M Y, H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;color:var(--muted)">Belum ada riwayat import.</td></tr>
                @endforelse
            </tbody>
        </table>
    </article>
</x-layout>
