import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    DEFAULT: '#1E3A5F',
                    light: '#2D5F8A',
                    dark: '#142C49',
                    accent: '#0F766E',
                },
            },
        },
    },
    plugins: [],
};