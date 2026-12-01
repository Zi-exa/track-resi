# Brief Redesign ReturnTrack (untuk iterasi artifact)

## Produk
Prototipe redesign "ReturnTrack" — dashboard tracking retur TikTok Shop untuk "Emza Store" (admin toko, Indonesia). Bahasa UI: Bahasa Indonesia. Satu halaman statis mandiri (vanilla HTML/CSS/JS, tanpa library berat; Google Fonts "Plus Jakarta Sans" boleh). Semua data demo tertanam; semua aksi disimulasikan client-side dengan animasi.

## Design system
- Estetika dark premium "ops command center". Background #070B16 + mesh gradient orbs animasi (violet/emerald, sangat halus, blur, drift lambat).
- Panel #0D1424, border 1px rgba(255,255,255,0.08), radius 16–20px, backdrop blur di overlay.
- Aksen: primer violet #8B5CF6 → #6366F1 gradient; sukses #10B981; warning #F59E0B; danger #F43F5E; info #38BDF8.
- Tipografi: Plus Jakarta Sans; angka KPI besar dengan tabular numerals.
- Status: Sudah Diterima (emerald), Dalam Pengiriman (sky), Terlambat (amber), Perlu Diperiksa (orange), Perlu Dilaporkan (rose), Dalam Investigasi (violet), Hilang (gray/rose), Tidak Dikenali (slate).

## Views (SPA: sidebar kiri + topbar dengan jam live + indikator LIVE)
1. LOGIN — split screen: panel brand kiri (gradient orbs animasi + kartu paket melayang), form kanan (email, password dengan toggle show/hide, tombol "Masuk ke Dashboard" dengan shimmer loading). Kredensial apa pun → dashboard.
2. DASHBOARD — hero sapaan dengan gradient text animasi; 4 kartu KPI dengan count-up + sparkline SVG mini (Total Retur, Sudah Diterima, Dalam Pengiriman, Perlu Penanganan); donut SVG animasi "Komposisi Status" + legenda animasi; bar chart animasi "Paket diterima 7 hari terakhir"; list "Perlu perhatian" dengan badge urgensi berdenyut; timeline "Aktivitas terbaru" dengan dot pulse.
3. DATA RETUR — toolbar: search live, chip filter status (animasi), tombol export; tabel (resi mono + click-to-copy, produk+SKU, tag kurir, kota, estimasi, pill status, tombol Detail); hover highlight; klik baris → drawer kanan berisi info paket + timeline vertikal animasi (dibuat → dikirim kurir → tiba di gudang → diperiksa → selesai) + tombol aksi (Tandai diterima, Laporkan ke kurir, Tandai hilang) yang update status + toast.
4. SCAN PAKET — input resi besar; tombol "Simulasi Scan" → overlay viewfinder dengan garis laser animasi + step progress; sukses → checkmark SVG stroke-draw + confetti canvas + kartu hasil paket slide-in dan masuk ke list "Scan hari ini"; tombol "Coba resi tidak dikenal" → state error (shake + glow merah) + opsi "Catat sebagai tidak dikenal".
5. IMPORT DATA — dropzone drag-and-drop (glow saat dragover); "Pilih file contoh" simulasi upload "tiktok_returns_sep2026.xlsx" dengan pesan bertahap (Membaca file → Memetakan kolom → Validasi 1.240 baris → Menyimpan) + progress bar animasi; panel hasil dengan counter animasi (baru, duplikat, gagal) + donut + tabel preview.

## Animasi (wajib ada)
Transisi view fade+slide dengan stagger; count-up; reveal-on-scroll (IntersectionObserver); indikator aktif sidebar yang bergeser; donut stroke-dashoffset; bar tumbuh dari nol; shine sweep di tombol hover; card hover lift + border glow; laser scan; checkmark draw; confetti; toast slide-in kanan bawah; dot LIVE + badge urgensi pulse; skeleton shimmer saat loading simulasi. Hormati prefers-reduced-motion.

## Data demo (~12 baris)
Kurir: J&T Express (JX…), JNE, SiCepat, SPX Express, AnterAja, Ninja Xpress, Lion Parcel, ID Express. Produk: Celana Jogger Hitam, Hijab Segi Empat Voal, Serum Niacinamide 10%, Kemeja Flanel, Sneakers Putih, Tas Selempang Kulit, Kaos Oversize, Lipstik Matte Set, Jam Tangan, Dompet Mini. Kota: Jakarta, Surabaya, Bandung, Medan, Makassar, Semarang, Yogyakarta, Bekasi, Tangerang, Depok.

## Quality bar
Whitespace lega, skala spacing 8px konsisten, micro-copy Indonesia yang rapi, responsif (sidebar collapsible di mobile), tanpa lorem ipsum.
