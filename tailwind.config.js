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
            colors: {
                barroc: {
                    black: '#212121',
                    gold: '#ffd700',
                    yellow: '#FFD700',
                    'yellow-dark': '#E6C200',
                    dark: '#212121',
                },
            },
            fontFamily: {
                display: ['Big Shoulders Display', ...defaultTheme.fontFamily.sans],
                sans: ['Roboto', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
