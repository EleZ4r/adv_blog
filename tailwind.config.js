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
                ink: {
                    900: '#0C1519',
                    800: '#162127',
                    700: '#3A3534',
                },
                coffee: {
                    500: '#724B39',
                    600: '#5F3D31',
                    400: '#A67C52',
                },
                brass: {
                    500: '#CF9D7B',
                    400: '#D8B48D',
                },
                forest: {
                    700: '#162127',
                    800: '#131d20',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
