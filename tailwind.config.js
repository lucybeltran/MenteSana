import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            // ─── Tipografía MenteSana ───────────────────────────────────────
            fontFamily: {
                serif: ['Fraunces', ...defaultTheme.fontFamily.serif],
                sans:  ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },

            // ─── Paleta MenteSana ───────────────────────────────────────────
            colors: {
                forest: {
                    DEFAULT: '#4B6F44',
                    50:  '#EEF4ED',
                    100: '#D6E5D4',
                    200: '#AECBAA',
                    300: '#86B17F',
                    400: '#5E9755',
                    500: '#4B6F44',
                    600: '#3C5937',
                    700: '#2D432A',
                    800: '#1E2D1C',
                    900: '#0F160E',
                },
                leaf: {
                    DEFAULT: '#8FBF6F',
                    50:  '#F2F8EE',
                    100: '#E0F0D6',
                    200: '#C1E1AC',
                    300: '#A3D283',
                    400: '#8FBF6F',
                    500: '#72A852',
                    600: '#5A8641',
                    700: '#436430',
                    800: '#2C4320',
                    900: '#162110',
                },
                night: {
                    DEFAULT: '#15241A',
                    50:  '#E8EDE9',
                    100: '#C5D1C8',
                    200: '#8EA396',
                    300: '#577563',
                    400: '#2F4A36',
                    500: '#15241A',
                    600: '#111E15',
                    700: '#0D1710',
                    800: '#09110B',
                    900: '#040A05',
                },
                ivory: {
                    DEFAULT: '#F6FAF3',
                    50:  '#FFFFFF',
                    100: '#F6FAF3',
                    200: '#E4EFE0',
                    300: '#C9DFCA',
                    400: '#AECFB5',
                },
                ink:    '#1E2A1B',
                muted:  '#6E7E68',
                cream:  '#F3EBDD',
                gold:   '#D9C27A',
            },

            // ─── Espaciado extra ─────────────────────────────────────────────
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '128': '32rem',
            },

            // ─── Radios consistentes ─────────────────────────────────────────
            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
                '4xl': '2rem',
            },

            // ─── Sombras suaves ──────────────────────────────────────────────
            boxShadow: {
                'soft':    '0 2px 16px 0 rgba(30,42,27,0.07)',
                'card':    '0 4px 24px 0 rgba(30,42,27,0.10)',
                'lifted':  '0 8px 40px 0 rgba(30,42,27,0.14)',
                'inner-soft': 'inset 0 2px 8px 0 rgba(30,42,27,0.06)',
            },

            // ─── Transiciones ────────────────────────────────────────────────
            transitionDuration: {
                '250': '250ms',
                '350': '350ms',
            },

            // ─── Tipografía fluid (clamp) ─────────────────────────────────────
            fontSize: {
                'display-xl': ['clamp(2.5rem, 6vw, 4.5rem)', { lineHeight: '1.1', letterSpacing: '-0.02em' }],
                'display-lg': ['clamp(2rem, 4.5vw, 3.5rem)',  { lineHeight: '1.15', letterSpacing: '-0.02em' }],
                'display-md': ['clamp(1.5rem, 3vw, 2.25rem)', { lineHeight: '1.2',  letterSpacing: '-0.01em' }],
            },

            // ─── Animaciones de marca ─────────────────────────────────────────
            keyframes: {
                'sprout': {
                    '0%':   { transform: 'scaleY(0) translateY(4px)', opacity: '0' },
                    '60%':  { transform: 'scaleY(1.1)',                opacity: '1' },
                    '100%': { transform: 'scaleY(1) translateY(0)',    opacity: '1' },
                },
                'fade-up': {
                    '0%':   { transform: 'translateY(16px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)',    opacity: '1' },
                },
                'pulse-soft': {
                    '0%, 100%': { opacity: '1' },
                    '50%':      { opacity: '0.6' },
                },
            },
            animation: {
                'sprout':     'sprout 0.6s cubic-bezier(0.34,1.56,0.64,1) forwards',
                'fade-up':    'fade-up 0.5s ease-out forwards',
                'pulse-soft': 'pulse-soft 2s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};
