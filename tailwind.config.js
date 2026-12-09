/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/views/**/*.blade.php', './resources/js/**/*.js'],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                mono: ['"Roboto Mono"', 'monospace'],
            },
            colors: {
                cream: { 50: '#fef8ee', 100: '#fdf6ea', 200: '#f8efde', 300: '#eadfcb' },
                brand: { orange: '#f99a00', brown: '#9a3f06', green: '#2fb52a', red: '#c0201e' },
            },
            boxShadow: {
                soft: '6px 8px 14px rgba(140,110,60,.18), -4px -4px 10px rgba(255,255,255,.9)',
                card: '10px 12px 18px rgba(120,100,60,.35), -6px -6px 18px rgba(255,255,255,.5)',
                inset: 'inset 3px 4px 6px rgba(0,0,0,.18), inset -2px -2px 4px rgba(255,255,255,.8)',
                btn: '3px 4px 6px rgba(0,0,0,.22)',
            },
        },
    },
    plugins: [],
};
