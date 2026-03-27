import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Montserrat', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#664B6B',
                'primary-dark': '#533A57',
                gold: {
                    DEFAULT: '#D38B13',
                    light: '#D7B982',
                    dark: '#AD8442',
                },
                beige: '#ECDCBD',
                'light-bg': '#FBF8F8',
                footer: '#2D2D2D',
                'footer-light': '#3D3D3D',
            },
        },
    },
    plugins: [forms],
};
