import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'Monaco', 'Consolas', 'Liberation Mono', 'Courier New', 'monospace'],
            },
            colors: {
                brand: {
                    DEFAULT: 'rgb(var(--color-brand) / <alpha-value>)',
                    hover: 'rgb(var(--color-brand-hover) / <alpha-value>)',
                    soft: 'rgb(var(--color-brand-soft) / <alpha-value>)',
                },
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
                // Keep existing palette aliases used in Blade for compatibility
                primary: {
                    50: '#eef0ff',
                    100: '#e0e3ff',
                    200: '#c7cbff',
                    300: '#a5a9ff',
                    400: '#828fff',
                    500: '#7170ff',
                    600: '#5e6ad2',
                    700: '#4c56b0',
                    800: '#3f4790',
                    900: '#363d75',
                },
                cool: {
                    50: '#f7f8f8',
                    100: '#f0f1f2',
                    200: '#e2e4e7',
                    300: '#c8ccd2',
                    400: '#8a8f98',
                    500: '#62666d',
                    600: '#3e3e44',
                    700: '#28282c',
                    800: '#191a1b',
                    900: '#0f1011',
                    950: '#08090a',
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

    plugins: [forms],
};
