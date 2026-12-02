import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            // Semantic RGB tokens: both modes reuse the same Tailwind utilities.
            colors: {
                void: 'rgb(var(--color-void) / <alpha-value>)',
                rail: 'rgb(var(--color-rail) / <alpha-value>)',
                panel: 'rgb(var(--color-panel) / <alpha-value>)',
                raised: 'rgb(var(--color-raised) / <alpha-value>)',
                seam: 'rgb(var(--color-seam) / <alpha-value>)',
                'seam-strong': 'rgb(var(--color-seam-strong) / <alpha-value>)',
                ink: 'rgb(var(--color-ink) / <alpha-value>)',
                dust: 'rgb(var(--color-dust) / <alpha-value>)',
                signal: {
                    DEFAULT: 'rgb(var(--color-signal) / <alpha-value>)',
                    300: 'rgb(var(--color-signal-300) / <alpha-value>)',
                    600: 'rgb(var(--color-signal-600) / <alpha-value>)',
                },
                ion: 'rgb(var(--color-ion) / <alpha-value>)',
                telemetry: 'rgb(var(--color-telemetry) / <alpha-value>)',
                alert: 'rgb(var(--color-alert) / <alpha-value>)',
                caution: 'rgb(var(--color-caution) / <alpha-value>)',
            },

            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Inter', ...defaultTheme.fontFamily.sans],
            },

            keyframes: {
                settle: {
                    '0%': { opacity: '0', transform: 'scale(1.025)' },
                    '100%': { opacity: '1', transform: 'scale(1)' },
                },
                'marker-in': {
                    '0%': { opacity: '0', transform: 'translate(-50%, -10px)' },
                    '100%': { opacity: '1', transform: 'translate(-50%, 0)' },
                },
            },

            animation: {
                settle: 'settle 900ms cubic-bezier(0.2, 0.7, 0.2, 1) both',
                'marker-in': 'marker-in 520ms cubic-bezier(0.2, 0.7, 0.2, 1) both',
            },
        },
    },

    plugins: [forms],
};
