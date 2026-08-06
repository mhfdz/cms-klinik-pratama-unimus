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
                clinic: {
                    50: '#ecfdf5',
                    100: '#d1fae5',
                    500: '#10b981',
                    700: '#047857',
                    800: '#065f46',
                    950: '#022c22',
                },
            },
        },
    },

    plugins: [forms],
};
