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
                    'light-primary': '#18181B',
                    'light-on-primary': '#FFFFFF',
                    'light-primary-container': '#27272A',
                    'light-on-primary-container': '#F4F4F5',
                    'light-secondary': '#1D4ED8',
                    'light-on-secondary': '#FFFFFF',
                    'light-secondary-container': '#DBEAFE',
                    'light-on-secondary-container': '#1E3A8A',
                    'light-tertiary': '#B45309',
                    'light-on-tertiary': '#FFFFFF',
                    'light-tertiary-container': '#FEF3C7',
                    'light-on-tertiary-container': '#78350F',
                    'light-error': '#B91C1C',
                    'light-on-error': '#FFFFFF',
                    'light-error-container': '#FEE2E2',
                    'light-on-error-container': '#7F1D1D',
                    'light-background': '#FAFAFA',
                    'light-on-background': '#09090B',
                    'light-surface': '#FAFAFA',
                    'light-surface-dim': '#E4E4E7',
                    'light-surface-bright': '#FFFFFF',
                    'light-surface-container-lowest': '#FFFFFF',
                    'light-surface-container-low': '#F4F4F5',
                    'light-surface-container': '#E4E4E7',
                    'light-surface-container-high': '#E4E4E7',
                    'light-surface-container-highest': '#D4D4D8',
                    'light-on-surface': '#09090B',
                    'light-surface-variant': '#F4F4F5',
                    'light-on-surface-variant': '#52525B',
                    'light-outline': '#71717A',
                    'light-outline-variant': '#E4E4E7',
                    'light-inverse-surface': '#18181B',
                    'light-inverse-on-surface': '#FAFAFA',
                    'light-inverse-primary': '#E4E4E7',
                },
                borderRadius: {
                    'sm': '4px',
                    'DEFAULT': '6px',
                    'md': '8px',
                    'lg': '8px',
                    'xl': '12px',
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
                    'display': ['"Inter"', 'sans-serif'],
                    'headline': ['"Inter"', 'sans-serif'],
                    'title': ['"Inter"', 'sans-serif'],
                    'body': ['"Inter"', 'sans-serif'],
                    'label': ['"Inter"', 'sans-serif'],
                    'mono': ['"JetBrains Mono"', 'monospace'],
                },
                fontSize: {
                    'display-lg': ['40px', { lineHeight: '46px', letterSpacing: '-0.8px', fontWeight: '600' }],
                    'display-lg-mobile': ['30px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '600' }],
                    'headline-lg': ['28px', { lineHeight: '34px', letterSpacing: '-0.5px', fontWeight: '600' }],
                    'headline-md': ['20px', { lineHeight: '28px', letterSpacing: '-0.3px', fontWeight: '600' }],
                    'title-lg': ['18px', { lineHeight: '24px', letterSpacing: '-0.2px', fontWeight: '600' }],
                    'title-md': ['15px', { lineHeight: '21px', letterSpacing: '-0.1px', fontWeight: '600' }],
                    'body-lg': ['15px', { lineHeight: '23px', letterSpacing: '0px', fontWeight: '400' }],
                    'body-md': ['13px', { lineHeight: '19px', letterSpacing: '0px', fontWeight: '400' }],
                    'label-lg': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
                    'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '500' }],
                    'mono-md': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '500' }],
                },
                transitionDuration: {
                    'state-change': '120ms',
                    'surface-enter': '220ms',
                    'surface-exit': '150ms',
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
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/styles.css">
<script defer src="/assets/js/app.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
