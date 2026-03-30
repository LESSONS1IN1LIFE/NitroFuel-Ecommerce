import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                nitro: {
                    dark: 'var(--color-nitro-dark)',
                    light: 'var(--color-nitro-light)',
                    gray: 'var(--color-nitro-gray)',
                    accent: 'var(--color-nitro-accent)',
                    accentHover: 'var(--color-nitro-accent-hover)',
                    text: 'var(--color-nitro-text)',
                    textMuted: 'var(--color-nitro-text-muted)',
                }
            }
        },
    },

    plugins: [forms],
};
