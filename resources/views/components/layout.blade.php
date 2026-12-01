<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' · ' : '' }}ReturnTrack — EMZA STORE</title>
    @include('components.allo-fonts')
    @vite(['resources/css/app.css', 'resources/css/rt-redesign.css', 'resources/js/app.js'])
</head>
<body>
    @include('components.rt-icons')
    <div class="rtx">
        <div class="app">
            <aside class="sidebar" id="sidebar">
                <div class="sidebrand brand">
                    <span class="brandmark"><x-icon name="brand" /></span>
                    <span>ReturnTrack</span>
                </div>
                <nav class="nav" id="nav" aria-label="Navigasi utama">
                    <a class="navbtn {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <x-icon name="grid" /><span>Dashboard</span></a>
                    <a class="navbtn {{ request()->routeIs('imports.*') ? 'active' : '' }}" href="{{ route('imports.index') }}">
                        <x-icon name="file-up" /><span>Import Data</span></a>
                    <a class="navbtn {{ request()->routeIs('returns.*') ? 'active' : '' }}" href="{{ route('returns.index') }}">
                        <x-icon name="return-package" /><span>Data Retur</span>
                        @if(($navReturnCount ?? 0) > 0)<span class="urgency s-ship" style="margin-left:auto">{{ $navReturnCount > 99 ? '99+' : $navReturnCount }}</span>@endif</a>
                    <a class="navbtn {{ request()->routeIs('scan.*') ? 'active' : '' }}" href="{{ route('scan.index') }}">
                        <x-icon name="scan" /><span>Scan Paket</span></a>
                    <a class="navbtn {{ request()->routeIs('inspections.*') ? 'active' : '' }}" href="{{ route('inspections.index') }}">
                        <x-icon name="alert" /><span>Perlu Diperiksa</span>
                        @if(($navAttentionCount ?? 0) > 0)<span class="urgency s-report" style="margin-left:auto">{{ $navAttentionCount > 99 ? '99+' : $navAttentionCount }}</span>@endif</a>
                    <a class="navbtn {{ request()->routeIs('scan-history.*') ? 'active' : '' }}" href="{{ route('scan-history.index') }}">
                        <x-icon name="history" /><span>Riwayat Scan</span></a>
                    <a class="navbtn {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                        <x-icon name="chart" /><span>Laporan</span></a>
                    <a class="navbtn {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                        <x-icon name="settings" /><span>Pengaturan</span></a>
                </nav>
                <div class="sidefoot">
                    <strong>{{ auth()->user()->name ?? 'Emza Store' }}</strong>
                    {{ auth()->user()->email ?? 'Admin Operasional' }}
                    <form action="{{ route('logout') }}" method="POST" style="margin-top:10px">
                        @csrf
                        <button class="detailbtn" type="submit" style="width:100%">Keluar</button>
                    </form>
                </div>
            </aside>
            <div class="main">
                <header class="topbar">
                    <div class="top-left">
                        <button class="menu" id="menuBtn" type="button" aria-label="Buka menu"><x-icon name="menu" class="icon-20" /></button>
                        <span class="crumb">{{ $title ?? 'Dashboard' }}</span>
                    </div>
                    <div class="live"><i class="live-dot"></i><b>LIVE</b><span class="clock" id="clock">--:--:--</span></div>
                </header>
                <main class="content">
                    {{ $slot }}
                </main>
            </div>
        </div>
        <div class="toastbox" id="toastbox"></div>
        <div id="flash-data" class="hidden"
            data-success="{{ session('success') }}"
            data-warning="{{ session('warning') }}"
            data-error="{{ session('error') }}"
            data-info="{{ session('info') }}"></div>
    </div>
    @stack('scripts')
</body>
</html>
