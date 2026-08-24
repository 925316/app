import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['IBM Plex Sans', ...defaultTheme.fontFamily.sans],
                mono: ['IBM Plex Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                brand: {
                    DEFAULT: 'rgb(var(--color-brand) / <alpha-value>)',
                    hover: 'rgb(var(--color-brand-hover) / <alpha-value>)',
                    soft: 'rgb(var(--color-brand-soft) / <alpha-value>)',
                    deep: 'rgb(var(--color-brand-deep) / <alpha-value>)',
                },
                'on-brand': 'rgb(var(--color-on-brand) / <alpha-value>)',
                surface: {
                    page: 'rgb(var(--color-surface-page) / <alpha-value>)',
                    'page-alt': 'rgb(var(--color-surface-page-alt) / <alpha-value>)',
                    card: 'rgb(var(--color-surface-card) / <alpha-value>)',
                    muted: 'rgb(var(--color-surface-card-muted) / <alpha-value>)',
                    elevated: 'rgb(var(--color-surface-elevated) / <alpha-value>)',
                },
                ink: {
                    DEFAULT: 'rgb(var(--color-text-primary) / <alpha-value>)',
                    secondary: 'rgb(var(--color-text-secondary) / <alpha-value>)',
                    muted: 'rgb(var(--color-text-muted) / <alpha-value>)',
                },
                line: {
                    DEFAULT: 'rgb(var(--color-border-subtle) / <alpha-value>)',
                    strong: 'rgb(var(--color-border-strong) / <alpha-value>)',
                },
            },
            borderRadius: {
                sm: 'var(--radius-sm)',
                DEFAULT: 'var(--radius-md)',
                md: 'var(--radius-md)',
                lg: 'var(--radius-lg)',
                xl: 'var(--radius-xl)',
            },
            boxShadow: {
                sm: 'var(--shadow-sm)',
                DEFAULT: 'var(--shadow-sm)',
                md: 'var(--shadow-md)',
                lg: 'var(--shadow-lg)',
            },
            maxWidth: {
                content: 'var(--layout-content-max)',
                auth: 'var(--layout-auth-max)',
            },
            transitionTimingFunction: {
                out: 'var(--ease-out)',
            },
            transitionDuration: {
                fast: 'var(--duration-fast)',
                normal: 'var(--duration-normal)',
            },
        },
    },

    // Forms are styled entirely by the CSS modules (resources/css/modules/forms.css);
    // @tailwindcss/forms base defaults (blue focus ring, white fields) are intentionally
    // NOT registered so token styles win the cascade.
};
