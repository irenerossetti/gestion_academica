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
                // Paleta "Profesional" que elegiste
                'primary': '#0D3B66', // Azul oscuro (Sidebar)
                'accent': '#00BFA6',  // Verde azulado (Botones, links)
                'action': '#FF6F59',   // Naranja coral (Alertas, notificaciones)
                'neutral': '#E5E5E5',  // Gris (Fondo principal)
                'base-100': '#FFFFFF', // Blanco (Fondo de cards, topbar)
                'base-text': '#1B1B1E', // (Texto principal - de tu paleta 2)
            }
        },
    },

    plugins: [forms],
};
