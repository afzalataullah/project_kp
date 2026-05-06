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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                deep: {
                    900: '#060010', // Darkest background
                    800: '#0E0220', // Sidebar/Navbar
                    700: '#170535', // Cards
                    600: '#230B4A', // Hover states
                },
                neon: {
                    purple: '#B026FF',
                    pink: '#FF26A5',
                    cyan: '#00F0FF',
                }
            }
        },
    },

    plugins: [forms],
};
