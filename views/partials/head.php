<?php /** @var string $pageTitle */ ?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    'success': '#15803D',
                    'on-success': '#FFFFFF',
                    'success-container': '#DCFCE7',
                    'on-success-container': '#14532D',
                    'warning': '#B45309',
                    'on-warning': '#FFFFFF',
                    'warning-container': '#FEF3C7',
                    'on-warning-container': '#78350F',
                    'light-primary': '#0037B0',
                    'light-on-primary': '#FFFFFF',
                    'light-primary-container': '#1D4ED8',
                    'light-on-primary-container': '#CAD3FF',
                    'light-secondary': '#A73A00',
                    'light-on-secondary': '#FFFFFF',
                    'light-secondary-container': '#FD651E',
                    'light-on-secondary-container': '#571A00',
                    'light-error': '#BA1A1A',
                    'light-on-error': '#FFFFFF',
                    'light-error-container': '#FFDAD6',
                    'light-on-error-container': '#93000A',
                    'light-background': '#FAF8FF',
                    'light-on-background': '#1A1B23',
                    'light-surface': '#FAF8FF',
                    'light-surface-container-lowest': '#FFFFFF',
                    'light-surface-container-low': '#F3F2FE',
                    'light-surface-container': '#EDEDF9',
                    'light-surface-container-high': '#E8E7F3',
                    'light-surface-container-highest': '#E2E1ED',
                    'light-on-surface': '#1A1B23',
                    'light-on-surface-variant': '#434655',
                    'light-outline': '#747686',
                    'light-outline-variant': '#C4C5D7',
                },
                borderRadius: {
                    'sm': '6px',
                    'DEFAULT': '12px',
                    'md': '12px',
                    'lg': '16px',
                    'xl': '24px',
                    'full': '9999px',
                },
                spacing: {
                    'gutter-xs': '4px',
                    'gutter-sm': '8px',
                    'gutter-md': '12px',
                    'gutter-lg': '16px',
                    'gutter-xl': '24px',
                    'section': '32px',
                    'page-margin': '24px',
                },
                fontFamily: {
                    'display': ['"Space Grotesk"', 'sans-serif'],
                    'headline': ['"Space Grotesk"', 'sans-serif'],
                    'title': ['"Geist"', 'sans-serif'],
                    'body': ['"Geist"', 'sans-serif'],
                    'label': ['"Geist"', 'sans-serif'],
                    'mono': ['"Geist Mono"', 'monospace'],
                },
                fontSize: {
                    'display-lg': ['44px', { lineHeight: '50px', letterSpacing: '-0.75px', fontWeight: '700' }],
                    'headline-lg': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '700' }],
                    'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.25px', fontWeight: '600' }],
                    'title-lg': ['20px', { lineHeight: '26px', letterSpacing: '-0.15px', fontWeight: '600' }],
                    'title-md': ['16px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '600' }],
                    'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                    'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                    'label-lg': ['14px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '600' }],
                    'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '500' }],
                    'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0.2px', fontWeight: '500' }],
                },
                transitionDuration: {
                    'state-change': '120ms',
                },
                transitionTimingFunction: {
                    'state-change': 'ease-out',
                },
            },
        },
    };
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Geist+Mono:wght@500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/styles.css">
<script defer src="/assets/js/app.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
