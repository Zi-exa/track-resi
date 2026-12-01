<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk · ReturnTrack — EMZA STORE</title>
    @include('components.allo-fonts')
    @vite(['resources/css/app.css', 'resources/css/rt-redesign.css', 'resources/js/app.js'])
</head>
<body>
    @include('components.rt-icons')
    <div class="rtx">
        <section class="login">
            <div class="login-brand">
                <div class="brand">
                    <span class="brandmark"><x-icon name="brand" /></span>
                    <span>ReturnTrack</span>
                </div>
                <div>
                    <div class="brandcopy">
                        <h1>Retur yang<br>terkendali</h1>
                        <p>Pusat operasi untuk memantau setiap paket retur TikTok Shop — dari kurir hingga kembali aman ke gudang Emza Store.</p>
                    </div>
                    <div class="login-feats" style="margin-top:32px">
                        <div class="login-feat"><x-icon name="scan" /><span><b>Scan resi</b> — konfirmasi paket datang dengan kamera atau nomor resi</span></div>
                        <div class="login-feat"><x-icon name="check" /><span><b>Semua retur terpantau</b> dalam satu layar dashboard</span></div>
                    </div>
                </div>
                <span class="sub">Operasional Emza Store</span>
            </div>
            <div class="login-form-wrap">
                <form class="login-form" id="loginForm" action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <h2>Masuk</h2>
                    <p>Masuk untuk melihat pergerakan retur hari ini.</p>
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                        @error('email')<p style="color:#dc2626;font-size:12px;margin-top:6px">{{ $message }}</p>@enderror
                    </div>
                    <div class="field">
                        <label for="password">Kata sandi</label>
                        <div class="inputwrap">
                            <input id="password" type="password" name="password" required autocomplete="current-password">
                            <button class="eye" type="button" id="togglePass" aria-label="Tampilkan kata sandi"><x-icon name="eye" class="icon-18" /></button>
                        </div>
                    </div>
                    <button class="primary wide" id="loginBtn" type="submit">Masuk ke Dashboard <x-icon name="arrow-right" class="icon-16" /></button>
                    <div class="form-note">Area khusus admin operasional Emza Store</div>
                </form>
            </div>
        </section>
    </div>
</body>
</html>
