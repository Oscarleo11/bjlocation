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

    plugins: [
        forms,
        require("daisyui")  // ← AJOUTÉ
    ],

    // Configuration DaisyUI (optionnelle mais recommandée)
    daisyui: {
        themes: [
            {
                bjlocation: {
                    "primary": "#2563eb",       // Bleu pro (boutons, liens)
                    "secondary": "#f59e0b",      // Orange/Ambre (accents)
                    "accent": "#10b981",         // Vert (validation, succès)
                    "neutral": "#1f2937",        // Gris foncé (textes)
                    "base-100": "#ffffff",       // Fond blanc
                    "info": "#3b82f6",
                    "success": "#22c55e",
                    "warning": "#f59e0b",
                    "error": "#ef4444",
                },
            },
        ],
    },
};