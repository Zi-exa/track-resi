{{-- Allo (SIL OFL 1.1) — self-hosted variable font, roundness fixed at 50 ("Friendly").
     Preloaded + font-display: optional so the primary UI font is in before first paint
     and never swaps late (see FrontendRenderingTest). --}}
<link rel="preload" as="font" type="font/woff2" crossorigin="anonymous" href="{{ asset('fonts/allo/AlloVariableFriendly.woff2') }}">
<style>
    @font-face {
        font-family: 'Allo';
        src: url('{{ asset('fonts/allo/AlloVariableFriendly.woff2') }}') format('woff2');
        font-weight: 100 900;
        font-style: normal;
        font-display: optional;
    }
</style>
