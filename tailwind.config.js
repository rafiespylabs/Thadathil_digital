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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'primary': '#6b4f1f',
                'accent': '#b88a44',
                'accent-secondary': '#fde08d',
                'secondary': '#fde08d',
                'text-color': '#6b4f1f',
                'divider': '#f5f5f5',
                'dark-divider': '#6b4f1f33',
                'error-color': 'rgb(230, 87, 87)',
            },
        },
    },

    plugins: [forms],
};
