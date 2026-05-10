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
        sage: '#4a5941',
        'sage-mid': '#6b7c5e',
        'sage-light': '#8fa67f',
        cream: '#f7f3ed',
        'warm-white': '#fdfcf9',
        blush: '#f0d8d8',
        'pink-accent': '#d4727a',
      },
      fontFamily: {
        serif: ['Cormorant Garamond', 'serif'],
        sans: ['DM Sans', 'sans-serif'],
      },
    },
   },

    plugins: [forms],
};
