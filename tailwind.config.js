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
            fontFamily: {
                sans: ['Lato', 'Figtree', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                knoll: {
                    blush: '#F6D0D6',
                    'blush-soft': '#FAE5E8',
                    charcoal: '#2D2D2D',
                    ink: '#474747',
                    blue: '#CBE4F0',
                    'blue-hover': '#B4D6E7',
                    mint: '#D0F0C0',
                    'mint-soft': '#E5F7DC',
                    lavender: '#E6E6FA',
                    paper: '#FDFCFE',
                },
            },
            boxShadow: {
                flat: '0 2px 12px rgba(45, 45, 45, 0.06)',
                lifted: '0 10px 28px rgba(45, 45, 45, 0.10)',
                object: '6px 8px 18px rgba(45, 45, 45, 0.12)',
            },
            borderRadius: {
                knoll: '12px',
            },
        },
    },

    plugins: [forms],
};
