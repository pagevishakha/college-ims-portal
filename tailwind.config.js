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
        },
    },

    // Required because status badge classes are built dynamically
    // (e.g. `bg-{{ $color }}-50`) which Tailwind's JIT scanner can't detect statically.
    safelist: [
        'bg-emerald-50', 'text-emerald-700', 'ring-emerald-200',
        'bg-amber-50', 'text-amber-700', 'ring-amber-200',
        'bg-rose-50', 'text-rose-700', 'ring-rose-200',
        'bg-indigo-50', 'text-indigo-700', 'ring-indigo-200',
        'bg-slate-50', 'text-slate-700', 'ring-slate-200',
    ],

    plugins: [forms],
};
