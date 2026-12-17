@php
    $activeThemeKey = $clinicSettings->theme ?? 'sage_ivory';
    $activeTheme = $clinicSettings->themeMeta();
@endphp
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: @json($activeTheme['brand']),
                    ivory: @json($activeTheme['ivory']),
                }
            }
        }
    }
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    @if($activeThemeKey !== 'sage_ivory')
    :root {
        --theme-surface: {{ $activeTheme['ivory'][50] }};
        --theme-bg: {{ $activeTheme['ivory'][100] }};
        --theme-surface-alt: {{ $activeTheme['ivory'][200] }};
        --theme-border: {{ $activeTheme['ivory'][300] }};
        --theme-border-strong: {{ $activeTheme['ivory'][400] }};
        --theme-ink-primary: {{ $activeTheme['ink']['primary'] }};
        --theme-ink-body: {{ $activeTheme['ink']['body'] }};
        --theme-ink-strong: {{ $activeTheme['ink']['strong'] }};
        --theme-ink-secondary: {{ $activeTheme['ink']['secondary'] }};
        --theme-ink-muted: {{ $activeTheme['ink']['muted'] }};
        --theme-ink-subtle: {{ $activeTheme['ink']['subtle'] }};
        --theme-ink-faint: {{ $activeTheme['ink']['faint'] }};
        --theme-ivory-600: {{ $activeTheme['ivory'][600] }};
    }
    html.bg-\[\#FAF7F2\], body.bg-\[\#FAF7F2\], .bg-\[\#FAF7F2\] { background-color: var(--theme-bg) !important; }
    .bg-\[\#FDFCF9\] { background-color: var(--theme-surface) !important; }
    .bg-\[\#F2EDE4\] { background-color: var(--theme-surface-alt) !important; }
    .border-\[\#E6DFD3\] { border-color: var(--theme-border) !important; }
    .border-\[\#D5CBB9\] { border-color: var(--theme-border-strong) !important; }
    .divide-\[\#E6DFD3\] > :not([hidden]) ~ :not([hidden]) { border-color: var(--theme-border) !important; }
    .text-\[\#1F2C1E\] { color: var(--theme-ink-primary) !important; }
    .text-\[\#2B352A\] { color: var(--theme-ink-body) !important; }
    .text-\[\#3C4A3A\] { color: var(--theme-ink-strong) !important; }
    .text-\[\#4A5749\] { color: var(--theme-ink-secondary) !important; }
    .text-\[\#5C6B5A\] { color: var(--theme-ink-muted) !important; }
    .text-\[\#6B7869\] { color: var(--theme-ink-subtle) !important; }
    .text-\[\#7A8778\] { color: var(--theme-ink-faint) !important; }
    .text-\[\#8A7D69\] { color: var(--theme-ivory-600) !important; }
    @endif
</style>
